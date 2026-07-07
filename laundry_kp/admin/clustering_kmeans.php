<?php
include('partials/menu.php');

error_reporting(E_ALL);
ini_set('display_errors', 1);


$sql = "
SELECT
    id_rfm,
    id_customer,
    recency,
    frequency,
    monetary
FROM tbl_rfm
ORDER BY id_customer ASC
";

$res = mysqli_query($conn, $sql);

if(!$res){
    die("QUERY ERROR : " . mysqli_error($conn));
}


$rawData = [];

while($row = mysqli_fetch_assoc($res)){
    $rawData[] = $row;
}

if(count($rawData) < 3){
    die("Data RFM belum cukup untuk clustering.");
}


$recencies   = array_column($rawData, 'recency');
$frequencies = array_column($rawData, 'frequency');
$monetaries  = array_column($rawData, 'monetary');

$maxRecency = max($recencies);
$minRecency = min($recencies);

$maxFrequency = max($frequencies);
$minFrequency = min($frequencies);

$maxMonetary = max($monetaries);
$minMonetary = min($monetaries);


$data = [];

foreach($rawData as $row){

    $data[] = [

        'id_rfm'      => $row['id_rfm'],
        'id_customer' => $row['id_customer'],

        'r' => ($maxRecency != $minRecency)
            ? (($maxRecency - $row['recency']) /
               ($maxRecency - $minRecency))
            : 1,

        'f' => ($maxFrequency != $minFrequency)
            ? (($row['frequency'] - $minFrequency) /
               ($maxFrequency - $minFrequency))
            : 1,

        'm' => ($maxMonetary != $minMonetary)
            ? (($row['monetary'] - $minMonetary) /
               ($maxMonetary - $minMonetary))
            : 1
    ];
}


function euclidean($a, $b)
{
    return sqrt(
        pow($a['r'] - $b['r'], 2) +
        pow($a['f'] - $b['f'], 2) +
        pow($a['m'] - $b['m'], 2)
    );
}

$k = 3;

foreach($data as $i => $row){

    $data[$i]['score_total'] =
        $row['r'] +
        $row['f'] +
        $row['m'];
}

usort($data, function($a, $b){

    return $a['score_total'] <=> $b['score_total'];
});

$totalData = count($data);

$centroids = [

    $data[0],                        
    $data[floor($totalData / 2)],   
    $data[$totalData - 1]            
];

$maxIterasi = 100;
$jumlahIterasi = 0;

for($iter = 0; $iter < $maxIterasi; $iter++){

    $jumlahIterasi++;

    $oldCentroids = $centroids;

    foreach($data as $i => $row){

        $minDistance = PHP_FLOAT_MAX;
        $selectedCluster = 0;

        foreach($centroids as $c => $centroid){

            $distance = euclidean($row, $centroid);

            if($distance < $minDistance){

                $minDistance = $distance;
                $selectedCluster = $c;
            }
        }

        $data[$i]['cluster'] = $selectedCluster;
    }


    for($c = 0; $c < $k; $c++){

        $sumR = 0;
        $sumF = 0;
        $sumM = 0;
        $count = 0;

        foreach($data as $row){

            if($row['cluster'] == $c){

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
    $converged = true;

for($i = 0; $i < $k; $i++){

    if(
        round($oldCentroids[$i]['r'],6) != round($centroids[$i]['r'],6)
        ||
        round($oldCentroids[$i]['f'],6) != round($centroids[$i]['f'],6)
        ||
        round($oldCentroids[$i]['m'],6) != round($centroids[$i]['m'],6)
    ){

        $converged = false;
        break;
    }
}

if($converged){
    break;
}
}


$clusterScore = [];

for($c = 0; $c < $k; $c++){

    $totalR = 0;
    $totalF = 0;
    $totalM = 0;
    $count = 0;

    foreach($data as $row){

        if($row['cluster'] == $c){

            $totalR += $row['r'];
            $totalF += $row['f'];
            $totalM += $row['m'];

            $count++;
        }
    }

    if($count > 0){

        $clusterScore[$c] =
            (($totalR / $count) +
             ($totalF / $count) +
             ($totalM / $count)) / 3;

    } else {

        $clusterScore[$c] = 0;
    }
}


arsort($clusterScore);
$sse = 0;

foreach($data as $row){

    $cluster = $row['cluster'];

    $distance = euclidean(
        $row,
        $centroids[$cluster]
    );

    $sse += pow($distance, 2);
}
$clusterRank = array_keys($clusterScore);

$clusterMap = [];

$clusterMap[$clusterRank[0]] = [
    'Pelanggan Loyal',
    'High Value Customer'
];

$clusterMap[$clusterRank[1]] = [
    'Pelanggan Potensial',
    'Medium Value Customer'
];

$clusterMap[$clusterRank[2]] = [
    'Pelanggan Kurang Aktif',
    'Low Value Customer'
];


mysqli_query($conn, "TRUNCATE TABLE tbl_cluster");

foreach($data as $row){

    [$clusterName, $clusterLabel] =
        $clusterMap[$row['cluster']];

    $insert = "
    INSERT INTO tbl_cluster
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
    )
    ";

    $run = mysqli_query($conn, $insert);

    if(!$run){
        die("INSERT ERROR : " . mysqli_error($conn));
    }
}


echo "<h2>Clustering Berhasil Diproses</h2>";

echo "<b>Jumlah Iterasi :</b> ".$jumlahIterasi."<br>";
echo "<b>SSE :</b> ".round($sse,6)."<br><br>";
echo "<table border='1' cellpadding='8'>";
echo "
<tr>
    <th>ID Customer</th>
    <th>R</th>
    <th>F</th>
    <th>M</th>
    <th>Cluster</th>
    <th>Label</th>
</tr>
";

foreach($data as $row){

    [$clusterName, $clusterLabel] =
        $clusterMap[$row['cluster']];

    echo "
    <tr>
        <td>{$row['id_customer']}</td>
        <td>".round($row['r'],4)."</td>
        <td>".round($row['f'],4)."</td>
        <td>".round($row['m'],4)."</td>
        <td>{$clusterName}</td>
        <td>{$clusterLabel}</td>
    </tr>
    ";
}

echo "</table>";

echo "<br><br>";
echo "<a href='index.php'>← Kembali ke Dashboard</a>";

include('partials/footer.php');
?>