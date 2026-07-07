<?php include('partials/menu.php'); 
?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

body{
    background:#f4f7fb;
    font-family:'Poppins',sans-serif;
}

.dashboard-grid{
    display:grid;
    grid-template-columns: repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
    margin-bottom:30px;
}

.dashboard-card{
    background:#fff;
    padding:25px;
    border-radius:18px;
    box-shadow:0 6px 18px rgba(0,0,0,0.06);
    transition:0.3s;
}

.dashboard-card:hover{
    transform:translateY(-5px);
}

.dashboard-card h1{
    margin:0;
    color:#2c3e50;
    font-size:30px;
}

.dashboard-card p{
    margin-top:10px;
    color:#7f8c8d;
}

.rfm-box{
    background:#fff;
    padding:25px;
    margin-top:30px;
    border-radius:18px;
    box-shadow:0 6px 18px rgba(0,0,0,0.06);
}

.rfm-box h2{
    margin-bottom:20px;
    color:#2c3e50;
}

.rfm-table{
    width:100%;
    border-collapse:collapse;
    overflow:hidden;
    border-radius:12px;
}

.rfm-table th{
    background:#1e293b;
    color:#fff;
    padding:14px;
    font-size:14px;
}

.rfm-table td{
    padding:12px;
    border-bottom:1px solid #eee;
    text-align:center;
    font-size:14px;
}

.rfm-table tr:hover{
    background:#f8fafc;
}

.chart-container{
    background:#fff;
    border-radius:20px;
    padding:30px;
    box-shadow:0 6px 20px rgba(0,0,0,0.06);
    margin-top:35px;
}

.chart-title{
    margin-bottom:25px;
}

.chart-title h2{
    margin:0;
    font-size:28px;
    color:#1e293b;
}

.chart-subtitle{
    color:#64748b;
    margin-top:5px;
    font-size:14px;
}

.stats-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:18px;
    margin-bottom:30px;
}

.stats-card{
    background:linear-gradient(135deg,#ffffff,#f8fafc);
    border-radius:18px;
    padding:25px;
    box-shadow:0 4px 15px rgba(0,0,0,0.05);
    border-left:5px solid #1abc9c;
}

.stats-card h3{
    margin:0;
    font-size:32px;
    color:#1e293b;
}

.stats-card p{
    margin-top:8px;
    color:#64748b;
    font-size:14px;
}

.legend-box{
    display:flex;
    gap:20px;
    margin-bottom:20px;
}

.legend-item{
    display:flex;
    align-items:center;
    gap:10px;
    font-size:14px;
    color:#475569;
}

.legend-color{
    width:15px;
    height:15px;
    border-radius:50%;
}

.chart-wrapper{
    position:relative;
    height:650px;
}
.rfm-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.action-btn{
    background:#10b981;
    color:white;
    border:none;
    padding:12px 20px;
    border-radius:10px;
    cursor:pointer;
    font-size:14px;
    font-weight:600;
    display:flex;
    align-items:center;
    gap:8px;
    transition:0.3s;
}

.action-btn:hover{
    background:#059669;
}

.action-btn:disabled{
    background:#94a3b8;
    cursor:not-allowed;
}
.cluster-card{
    cursor:pointer;
    transition:.3s;
}

.cluster-card:hover{
    transform:translateY(-5px);
    box-shadow:0 10px 25px rgba(0,0,0,.12);
}
.summary-box{
    margin-top:30px;
    padding:30px;
    border-radius:20px;
    background:linear-gradient(135deg,#ffffff,#f8fbff);
    box-shadow:0 10px 30px rgba(0,0,0,.08);
    border:1px solid #e2e8f0;
}

.summary-title{
    display:flex;
    align-items:center;
    gap:12px;
    margin-bottom:25px;
}

.summary-icon{
    width:55px;
    height:55px;
    border-radius:15px;
    background:linear-gradient(135deg,#3b82f6,#2563eb);
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
    font-size:24px;
    box-shadow:0 8px 20px rgba(59,130,246,.3);
}

.summary-title h3{
    margin:0;
    color:#1e293b;
    font-size:24px;
}

.summary-title span{
    color:#64748b;
    font-size:14px;
}

.summary-intro{
    background:#f8fafc;
    padding:18px;
    border-radius:15px;
    margin-bottom:25px;
    line-height:1.8;
    color:#475569;
}

.cluster-summary-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
    margin-top:20px;
}

.cluster-summary-card{
    padding:25px;
    border-radius:18px;
    color:white;
    position:relative;
    overflow:hidden;
    transition:.3s;
}

.cluster-summary-card:hover{
    transform:translateY(-5px);
}

.cluster-summary-card h2{
    margin:0;
    font-size:34px;
    font-weight:700;
}

.cluster-summary-card h4{
    margin-top:10px;
    margin-bottom:15px;
}

.cluster-summary-card p{
    line-height:1.7;
    font-size:14px;
}

.cluster-summary-card::before{
    content:'';
    position:absolute;
    width:120px;
    height:120px;
    border-radius:50%;
    background:rgba(255,255,255,.12);
    right:-30px;
    top:-30px;
}

.low-card{
    background:linear-gradient(135deg,#ef4444,#dc2626);
}

.medium-card{
    background:linear-gradient(135deg,#f59e0b,#d97706);
}

.high-card{
    background:linear-gradient(135deg,#10b981,#059669);
}

.final-conclusion{
    margin-top:30px;
    background:#eff6ff;
    border-left:6px solid #2563eb;
    padding:25px;
    border-radius:15px;
}

.final-conclusion h4{
    margin-top:0;
    color:#1e3a8a;
}

.final-conclusion p{
    line-height:1.8;
    color:#334155;
}

.highlight{
    font-weight:700;
    color:#2563eb;
}
</style>

<div class="main-content">
<div class="wrapper">

<h1>Dashboard CRM Analytical</h1>

<?php

$count_category = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM tbl_category")
);

$count_layanan = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM tbl_layanan")
);

$count_order = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM tbl_order")
);

$count_customer = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM tbl_customer")
);

$total_income_query = mysqli_query(
    $conn,
    "SELECT SUM(total) AS total_income 
     FROM tbl_order 
     WHERE status='Delivered'"
);

$total_income = mysqli_fetch_assoc($total_income_query);

?>

<div class="dashboard-grid">

    <div class="dashboard-card">
        <h1><?= $count_category; ?></h1>
        <p>Kategori</p>
    </div>

    <div class="dashboard-card">
        <h1><?= $count_layanan; ?></h1>
        <p>Layanan</p>
    </div>

    <div class="dashboard-card">
        <h1><?= $count_order; ?></h1>
        <p>Total Order</p>
    </div>

    <div class="dashboard-card">
        <h1>
            Rp <?= number_format($total_income['total_income'] ?? 0,0,',','.'); ?>
        </h1>
        <p>Total Penghasilan</p>
    </div>

</div>

<div class="rfm-box">
    <div class="rfm-header">
        <h2>Proses Analisis Data</h2>
        <button class="action-btn" id="processBtn" onclick="processRFMandKMeans()">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                <path d="M9 12l2 2 4-4"/>
            </svg>
            Hitung RFM & K-Means
        </button>
    </div>
<h2>Tabel Analisis RFM</h2>

<?php

$sql_rfm = "
SELECT 
    c.full_name,
    r.recency,
    r.frequency,
    r.monetary,
    r.r_score,
    r.f_score,
    r.m_score,
    r.rfm_score
FROM tbl_rfm r
JOIN tbl_customer c
ON r.id_customer = c.id_customer
ORDER BY r.rfm_score DESC
";

$res_rfm = mysqli_query($conn,$sql_rfm);

?>

<table class="rfm-table">

<tr>
    <th>Nama</th>
    <th>Recency</th>
    <th>Frequency</th>
    <th>Monetary</th>
    <th>R</th>
    <th>F</th>
    <th>M</th>
    <th>RFM Score</th>
</tr>

<?php while($row = mysqli_fetch_assoc($res_rfm)): ?>

<tr>

    <td><?= $row['full_name']; ?></td>

    <td><?= $row['recency']; ?></td>

    <td><?= $row['frequency']; ?></td>

    <td>
        Rp <?= number_format($row['monetary'],0,',','.'); ?>
    </td>

    <td><?= $row['r_score']; ?></td>

    <td><?= $row['f_score']; ?></td>

    <td><?= $row['m_score']; ?></td>

    <td>
        <strong><?= $row['rfm_score']; ?></strong>
    </td>

</tr>

<?php endwhile; ?>

</table>

</div>

<?php

$sql_visual = "
SELECT
    c.full_name,
    r.recency,
    r.frequency,
    r.monetary,
    cl.cluster_label
FROM tbl_cluster cl

JOIN tbl_customer c
ON cl.id_customer = c.id_customer

JOIN tbl_rfm r
ON cl.id_rfm = r.id_rfm
";

$res_visual = mysqli_query($conn,$sql_visual);

$lowCluster    = [];
$mediumCluster = [];
$highCluster   = [];

$clusterData = [
    'low'    => [],
    'medium' => [],
    'high'   => [],
    'all'    => []
];

$totalLow = 0;
$totalMedium = 0;
$totalHigh = 0;

while($row = mysqli_fetch_assoc($res_visual)){

    $bubbleSize = max(6, min(18, $row['frequency'] * 2));

    $point = [

        'x' => (int)$row['frequency'],

        'y' => (int)($row['monetary'] / 1000),

        'r' => $bubbleSize,

        'customer'  => $row['full_name'],
        'recency'   => $row['recency'],
        'frequency' => $row['frequency'],
        'monetary'  => $row['monetary'],
        'cluster'   => $row['cluster_label']

    ];
$customerInfo = [
    'customer'  => $row['full_name'],
    'frequency' => $row['frequency'],
    'monetary'  => $row['monetary'],
    'recency'   => $row['recency'],
    'cluster'   => $row['cluster_label']
];
$clusterData['all'][] = $customerInfo;

    if($row['cluster_label'] == 'Low Value Customer'){

    $lowCluster[] = $point;
    $clusterData['low'][] = $customerInfo;
    $totalLow++;

}elseif($row['cluster_label'] == 'Medium Value Customer'){

    $mediumCluster[] = $point;
    $clusterData['medium'][] = $customerInfo;
    $totalMedium++;

}else{

    $highCluster[] = $point;
    $clusterData['high'][] = $customerInfo;
    $totalHigh++;
}
}
$totalCustomerCluster = $totalLow + $totalMedium + $totalHigh;

$persenLow = $totalCustomerCluster > 0
    ? round(($totalLow / $totalCustomerCluster) * 100,2)
    : 0;

$persenMedium = $totalCustomerCluster > 0
    ? round(($totalMedium / $totalCustomerCluster) * 100,2)
    : 0;

$persenHigh = $totalCustomerCluster > 0
    ? round(($totalHigh / $totalCustomerCluster) * 100,2)
    : 0;

if($totalHigh >= $totalMedium && $totalHigh >= $totalLow){

    $clusterTerbesar = 'High Value Customer';

}elseif($totalMedium >= $totalHigh && $totalMedium >= $totalLow){

    $clusterTerbesar = 'Medium Value Customer';

}else{

    $clusterTerbesar = 'Low Value Customer';

}
?>

<div class="chart-container">

    <div class="chart-title">

        <h2>K-Means Customer Segmentation</h2>

        <div class="chart-subtitle">
            Visualisasi Segmentasi Pelanggan Berdasarkan Analisis RFM dan Clustering K-Means
        </div>

    </div>

    <!-- SUMMARY -->

    <div class="stats-grid">

        <div class="stats-card cluster-card"
     onclick="showCluster('low')">
    <h3><?= $totalLow; ?></h3>
    <p>Low Value Customer</p>
        </div>

        <div class="stats-card cluster-card"onclick="showCluster('medium')">
            <h3><?= $totalMedium; ?></h3>
            <p>Medium Value Customer</p>
        </div>

        <div class="stats-card cluster-card"onclick="showCluster('high')">
             <h3><?= $totalHigh; ?></h3>
             <p>High Value Customer</p>
        </div>

        <div class="stats-card cluster-card"
     onclick="showCluster('all')">
    <h3><?= $totalLow + $totalMedium + $totalHigh; ?></h3>
    <p>Total Clustered Customer</p>
</div>

    </div>
<div class="summary-box">

    <div class="summary-title">

        <div class="summary-icon">
            📊
        </div>

        <div>
            <h3>Ringkasan Hasil Segmentasi</h3>
            <span>Analisis Customer Menggunakan RFM dan K-Means Clustering</span>
        </div>

    </div>

    <div class="summary-intro">

        Berdasarkan proses segmentasi pelanggan menggunakan metode
        <strong>RFM (Recency, Frequency, Monetary)</strong>
        dan
        <strong>K-Means Clustering</strong>,
        diperoleh sebanyak

        <span class="highlight">
            <?= $totalCustomerCluster; ?> pelanggan
        </span>

        yang berhasil dikelompokkan ke dalam tiga segmen pelanggan.

    </div>

    <div class="cluster-summary-grid">

        <div class="cluster-summary-card high-card">

            <h2><?= $totalHigh; ?></h2>

            <h4>High Value Customer</h4>

            <p>
                <?= $persenHigh; ?>% dari total pelanggan.
                Merupakan pelanggan paling loyal dengan nilai transaksi
                dan frekuensi transaksi yang tinggi.
            </p>

        </div>

        <div class="cluster-summary-card medium-card">

            <h2><?= $totalMedium; ?></h2>

            <h4>Medium Value Customer</h4>

            <p>
                <?= $persenMedium; ?>% dari total pelanggan.
                Memiliki potensi besar untuk ditingkatkan menjadi
                pelanggan bernilai tinggi.
            </p>

        </div>

        <div class="cluster-summary-card low-card">

            <h2><?= $totalLow; ?></h2>

            <h4>Low Value Customer</h4>

            <p>
                <?= $persenLow; ?>% dari total pelanggan.
                Membutuhkan strategi reaktivasi dan promosi khusus.
            </p>

        </div>

    </div>

    <div class="final-conclusion">

        <h4>📌 Kesimpulan Analisis</h4>

        <p>

            Segmentasi menunjukkan bahwa kelompok pelanggan yang
            mendominasi adalah

            <strong><?= $clusterTerbesar; ?></strong>.

            Informasi ini dapat digunakan sebagai dasar penerapan strategi
            CRM untuk mempertahankan pelanggan loyal, meningkatkan
            pelanggan potensial, serta mengaktifkan kembali pelanggan yang
            sudah jarang melakukan transaksi.

        </p>

    </div>

</div>

    <div class="legend-box">

        <div class="legend-item">
            <div class="legend-color" style="background:#ef4444;"></div>
            Low Value
        </div>

        <div class="legend-item">
            <div class="legend-color" style="background:#f59e0b;"></div>
            Medium Value
        </div>

        <div class="legend-item">
            <div class="legend-color" style="background:#10b981;"></div>
            High Value
        </div>
        <div class="legend-item">
            <div class="legend-color" style="background:#10b981;"></div>
            All
        </div>
    </div>


    <div class="chart-wrapper">
        <canvas id="crmClusterChart"></canvas>
    </div>

</div>
</div>
</div>

<div id="clusterDetail"
     class="rfm-box"
     style="display:none;">

    <h2 id="clusterTitle"></h2>

    <table class="rfm-table">

        <thead>
            <tr>
                <th>Nama Customer</th>
                <th>Cluster</th>
                <th>Frequency</th>
                <th>Monetary</th>
                <th>Recency</th>
            </tr>
        </thead>

        <tbody id="clusterBody"></tbody>

    </table>

</div>
<script>

const crmCtx = document.getElementById('crmClusterChart');

const customerLabelPlugin = {

    id: 'customerLabelPlugin',

    afterDatasetsDraw(chart){

        const {ctx} = chart;

        chart.data.datasets.forEach((dataset, i) => {

            const meta = chart.getDatasetMeta(i);

            meta.data.forEach((element, index) => {

                const data = dataset.data[index];

                ctx.fillStyle = '#1e293b';

                ctx.font = '11px Arial';

                ctx.textAlign = 'center';

                ctx.fillText(
                    data.customer,
                    element.x,
                    element.y - 15
                );
            });
        });
    }
};

new Chart(crmCtx, {

    type: 'bubble',

    data: {

        datasets: [

            {
                label: 'Low Value Customer',

                data: <?= json_encode($lowCluster); ?>,

                backgroundColor: 'rgba(239,68,68,0.55)',

                borderColor: '#ef4444',

                borderWidth: 2
            },

            {
                label: 'Medium Value Customer',

                data: <?= json_encode($mediumCluster); ?>,

                backgroundColor: 'rgba(245,158,11,0.55)',

                borderColor: '#f59e0b',

                borderWidth: 2
            },

            {
                label: 'High Value Customer',

                data: <?= json_encode($highCluster); ?>,

                backgroundColor: 'rgba(16,185,129,0.55)',

                borderColor: '#10b981',

                borderWidth: 2
            }
        ]
    },

    options: {

        responsive:true,

        maintainAspectRatio:false,

        animation:{
            duration:2000
        },

        plugins:{

            legend:{

                position:'top',

                labels:{
                    usePointStyle:true,
                    padding:20
                }
            },

            tooltip:{

                backgroundColor:'#1e293b',

                padding:14,

                callbacks:{

                    label:function(context){

                        const data = context.raw;

                        return [

                            'Nama : ' + data.customer,

                            'Cluster : ' + data.cluster,

                            'Recency : ' + data.recency + ' hari',

                            'Frequency : ' + data.frequency,

                            'Monetary : Rp ' +
                            new Intl.NumberFormat('id-ID')
                            .format(data.monetary)
                        ];
                    }
                }
            }
        },

        scales:{

            x:{

                title:{
                    display:true,
                    text:'Frequency (Jumlah Transaksi)',
                    font:{
                        size:14,
                        weight:'bold'
                    }
                },

                grid:{
                    color:'rgba(0,0,0,0.05)'
                },

                ticks:{
                    stepSize:1
                },

                beginAtZero:true
            },

            y:{

                title:{
                    display:true,
                    text:'Monetary (Ribuan Rupiah)',
                    font:{
                        size:14,
                        weight:'bold'
                    }
                },

                grid:{
                    color:'rgba(0,0,0,0.05)'
                },

                ticks:{

                    callback:function(value){

                        return 'Rp ' +
                        new Intl.NumberFormat('id-ID')
                        .format(value) + 'K';
                    }
                },

                beginAtZero:true
            }
        }
    },

    plugins:[]
});
const clusterData =
<?= json_encode($clusterData); ?>;

function showCluster(type){

    let title = '';

    if(type === 'low'){
        title = 'Low Value Customer';
    }

    if(type === 'medium'){
        title = 'Medium Value Customer';
    }

    if(type === 'high'){
        title = 'High Value Customer';
    }
    if(type === 'all'){
        title = 'Semua Customer Hasil Clustering';
    }
    document.getElementById('clusterTitle').innerHTML = title;

    let html = '';

    clusterData[type].forEach(row => {

        html += `
        <tr>
            <td>${row.customer}</td>
            <td>${row.cluster}</td>
            <td>${row.frequency}</td>
            <td>Rp ${new Intl.NumberFormat('id-ID').format(row.monetary)}</td>
            <td>${row.recency} Hari</td>
    </tr>
        `;
    });

    document.getElementById('clusterBody').innerHTML = html;

    document.getElementById('clusterDetail').style.display = 'block';

    document.getElementById('clusterDetail')
        .scrollIntoView({
            behavior:'smooth'
        });
}

</script>
<script>

async function processRFMandKMeans(){

    const btn = document.getElementById('processBtn');

    try{

        const response = await fetch('process-rfm-kmeans.php',{
            method:'POST'
        });

        const text = await response.text();

        console.log("Response:");
        console.log(text);

        alert(text);

        const result = JSON.parse(text);

        if(result.status == 'success'){

            alert(result.message);
            location.reload();

        }else{

            alert(result.message);
        }

    }catch(error){

        console.error(error);

        alert('ERROR:\n' + error);

    }
}

</script>
<?php include('partials/footer.php'); ?>