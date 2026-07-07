<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include('../config/constants.php');

header('Content-Type: application/json');
try {
 
    $sql = "
    SELECT
        o.id_customer,
        DATEDIFF(CURDATE(), MAX(o.order_date)) AS recency,
        COUNT(o.id) AS frequency,
        COALESCE(SUM(o.total),0) AS monetary
    FROM tbl_order o
    WHERE o.status = 'Delivered'
    AND o.id_customer IS NOT NULL
    GROUP BY o.id_customer
    ";

    $res = mysqli_query($conn, $sql);

    if(!$res){
        throw new Exception("Query RFM Error: " . mysqli_error($conn));
    }

    $delete_rfm = mysqli_query($conn, "DELETE FROM tbl_rfm");
    $delete_cluster = mysqli_query($conn, "DELETE FROM tbl_cluster");

    $rfmData = [];
    
    // SIMPAN SEMUA DATA DULU
$rawData = [];

while($row = mysqli_fetch_assoc($res)){
    $rawData[] = $row;
}

// AMBIL NILAI UNTUK PERHITUNGAN QUINTILE
$recencies  = array_column($rawData, 'recency');
$frequencies = array_column($rawData, 'frequency');
$monetaries  = array_column($rawData, 'monetary');

sort($recencies);
sort($frequencies);
sort($monetaries);

$total = count($rawData);

function getQuintileScore($value, $sortedValues, $reverse = false)
{
    $n = count($sortedValues);

    $q1 = $sortedValues[floor(($n - 1) * 0.20)];
    $q2 = $sortedValues[floor(($n - 1) * 0.40)];
    $q3 = $sortedValues[floor(($n - 1) * 0.60)];
    $q4 = $sortedValues[floor(($n - 1) * 0.80)];

    if(!$reverse){

        if($value <= $q1) return 1;
        if($value <= $q2) return 2;
        if($value <= $q3) return 3;
        if($value <= $q4) return 4;
        return 5;

    }else{

        if($value <= $q1) return 5;
        if($value <= $q2) return 4;
        if($value <= $q3) return 3;
        if($value <= $q4) return 2;
        return 1;
    }
}

foreach($rawData as $row){

    $id_customer = $row['id_customer'];
    $recency     = (int)$row['recency'];
    $frequency   = (int)$row['frequency'];
    $monetary    = (float)$row['monetary'];

    // RECENCY: semakin kecil semakin baik
    $r_score = getQuintileScore(
        $recency,
        $recencies,
        true
    );

    // FREQUENCY: semakin besar semakin baik
    $f_score = getQuintileScore(
        $frequency,
        $frequencies,
        false
    );

    // MONETARY: semakin besar semakin baik
    $m_score = getQuintileScore(
        $monetary,
        $monetaries,
        false
    );

    $rfm_score = $r_score.$f_score.$m_score;

    $insert = "
    INSERT INTO tbl_rfm
    (
        id_customer,
        recency,
        frequency,
        monetary,
        r_score,
        f_score,
        m_score,
        rfm_score,
        calculated_at
    )
    VALUES
    (
        '$id_customer',
        '$recency',
        '$frequency',
        '$monetary',
        '$r_score',
        '$f_score',
        '$m_score',
        '$rfm_score',
        NOW()
    )
    ";

    $run_insert = mysqli_query($conn, $insert);

    if(!$run_insert){
        die('INSERT ERROR : '.mysqli_error($conn));
    }


}
/* ===================================================
   AMBIL DATA RFM UNTUK K-MEANS
=================================================== */

$sql_rfm = "
SELECT
    id_rfm,
    id_customer,
    recency,
    frequency,
    monetary,
    r_score,
    f_score,
    m_score
FROM tbl_rfm
";

$res_rfm = mysqli_query($conn, $sql_rfm);

if(!$res_rfm){
    throw new Exception(mysqli_error($conn));
}

$data = [];

while($row = mysqli_fetch_assoc($res_rfm)){

    $data[] = [
        'id_rfm'      => $row['id_rfm'],
        'id_customer' => $row['id_customer'],

        // gunakan score RFM untuk clustering
        'r' => (float)$row['r_score'],
        'f' => (float)$row['f_score'],
        'm' => (float)$row['m_score']
    ];
}

function euclidean($a, $b){
    return sqrt(
        pow($a['r'] - $b['r'], 2) +
        pow($a['f'] - $b['f'], 2) +
        pow($a['m'] - $b['m'], 2)
    );
}

$k = 3;

shuffle($data);
$centroids = array_values(array_slice($data, 0, $k));

for($iter = 0; $iter < 10; $iter++){

    foreach($data as $i => $row){

        $minDistance = PHP_FLOAT_MAX;

        foreach($centroids as $c => $centroid){

            $distance = euclidean($row, $centroid);

            if($distance < $minDistance){

                $minDistance = $distance;
                $data[$i]['cluster'] = $c;
            }
        }
    }

    for($c = 0; $c < $k; $c++){

        $sumR = 0;
        $sumF = 0;
        $sumM = 0;
        $count = 0;

        foreach($data as $row){

            if(isset($row['cluster']) && $row['cluster'] == $c){

                $sumR += $row['r'];
                $sumF += $row['f'];
                $sumM += $row['m'];
                $count++;
            }
        }

        if($count > 0){

            $centroids[$c] = [
                'r' => $sumR / $count,
                'f' => $sumF / $count,
                'm' => $sumM / $count
            ];
        }
    }
}


$clusterScore = [];

for($c = 0; $c < $k; $c++){

    $totalR = 0;
    $totalF = 0;
    $totalM = 0;
    $count = 0;

    foreach($data as $row){

        if(isset($row['cluster']) && $row['cluster'] == $c){

            $totalR += $row['r'];
            $totalF += $row['f'];
            $totalM += $row['m'];
            $count++;
        }
    }

    if($count > 0){

        $clusterScore[$c] = (
            ($totalR / $count) +
            ($totalF / $count) +
            ($totalM / $count)
        ) / 3;

    } else {

        $clusterScore[$c] = 0;
    }
}

arsort($clusterScore);

$clusterIds = array_keys($clusterScore);

$clusterLabelMap = [];

$clusterLabelMap[$clusterIds[0]] = [
    'C3',
    'High Value Customer'
];

$clusterLabelMap[$clusterIds[1]] = [
    'C2',
    'Medium Value Customer'
];

$clusterLabelMap[$clusterIds[2]] = [
    'C1',
    'Low Value Customer'
];
    mysqli_query($conn, "TRUNCATE TABLE tbl_cluster");
    
    foreach($data as $row){

    if(isset($row['cluster'])){

        [$clusterName, $clusterLabel] =
            $clusterLabelMap[$row['cluster']];

        $insert = "INSERT INTO tbl_cluster
        (
            id_customer,
            id_rfm,
            cluster_name,
            cluster_label,
            created_at
        )
        VALUES
        (
            '".$row['id_customer']."',
            '".$row['id_rfm']."',
            '$clusterName',
            '$clusterLabel',
            NOW()
        )";

        mysqli_query($conn, $insert);
    }
}

    $response['message'] = "Berhasil! RFM dan K-Means Clustering telah diproses.";
    

} catch (Exception $e) {
    $response['status'] = 'error';
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
exit();
?>