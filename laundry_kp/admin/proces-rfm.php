<?php
include('partials/menu.php');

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
ORDER BY monetary DESC
";

$res = mysqli_query($conn, $sql);

if(!$res){
    die("QUERY ERROR : ".mysqli_error($conn));
}

echo "<h3>Total Customer Diproses : ".mysqli_num_rows($res)."</h3>";

$delete_rfm = mysqli_query($conn, "DELETE FROM tbl_rfm");

if(!$delete_rfm){
    die("DELETE tbl_rfm ERROR : ".mysqli_error($conn));
}

$delete_cluster = mysqli_query($conn, "DELETE FROM tbl_cluster");

if(!$delete_cluster){
    die("DELETE tbl_cluster ERROR : ".mysqli_error($conn));
}

// SIMPAN SEMUA DATA DULU
$data = [];

while($row = mysqli_fetch_assoc($res)){
    $data[] = $row;
}


$recencies  = array_column($data, 'recency');
$frequencies = array_column($data, 'frequency');
$monetaries  = array_column($data, 'monetary');

sort($recencies);
sort($frequencies);
sort($monetaries);

$total = count($data);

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

foreach($data as $row) {
    

    $id_customer = $row['id_customer'];
    $recency     = (int)$row['recency'];
    $frequency   = (int)$row['frequency'];
    $monetary    = (float)$row['monetary'];


    $r_score = getQuintileScore(
        $recency,
        $recencies,
        true
    );


    $f_score = getQuintileScore(
        $frequency,
        $frequencies,
        false
    );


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

    echo "
    Customer ID : <b>$id_customer</b> |
    R : $recency ($r_score) |
    F : $frequency ($f_score) |
    M : $monetary ($m_score) |
    Score : <b>$rfm_score</b>
    <br>
    ";
}

    $rfm_score = sprintf(
    "%d%d%d",
    $r_score,
    $f_score,
    $m_score
);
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
        die("INSERT ERROR : ".mysqli_error($conn));
    }

    echo "
    Customer ID : <b>$id_customer</b> |
    R : $recency |
    F : $frequency |
    M : $monetary |
    Score : <b>$rfm_score</b>
    <br>
    ";

echo "<h2>RFM berhasil diproses</h2>";
?>