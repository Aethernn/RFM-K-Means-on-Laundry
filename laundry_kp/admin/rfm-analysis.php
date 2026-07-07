<?php include('partials/menu.php'); ?>

<h1>Analisis RFM Pelanggan</h1>

<?php
if(isset($_SESSION['rfm_success'])) {
    echo $_SESSION['rfm_success'];
    unset($_SESSION['rfm_success']);
}

$sql = "
SELECT 
    c.full_name,
    r.recency,
    r.frequency,
    r.monetary,
    r.r_score,
    r.f_score,
    r.m_score,
    r.rfm_score,
    r.calculated_at
FROM tbl_rfm r
JOIN tbl_customer c ON r.id_customer = c.id_customer
ORDER BY r.rfm_score DESC
";

$res = mysqli_query($conn, $sql);
?>

<table class="tbl-full">
    <tr>
        <th>Nama</th>
        <th>Recency (hari)</th>
        <th>Frequency</th>
        <th>Monetary</th>
        <th>R</th>
        <th>F</th>
        <th>M</th>
        <th>RFM</th>
        <th>Tanggal Hitung</th>
    </tr>

<?php while($row = mysqli_fetch_assoc($res)) { ?>
<tr>
    <td><?php echo $row['full_name']; ?></td>
    <td><?php echo $row['recency']; ?></td>
    <td><?php echo $row['frequency']; ?></td>
    <td>Rp <?php echo number_format($row['monetary']); ?></td>
    <td><?php echo $row['r_score']; ?></td>
    <td><?php echo $row['f_score']; ?></td>
    <td><?php echo $row['m_score']; ?></td>
    <td><?php echo $row['rfm_score']; ?></td>
    <td><?php echo date('d-m-Y H:i', strtotime($row['calculated_at'])); ?></td>
</tr>
<?php } ?>
</table>

<?php include('partials/footer.php'); ?>