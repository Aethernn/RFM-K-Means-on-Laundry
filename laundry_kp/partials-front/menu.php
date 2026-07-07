<?php include_once('config/constants.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shafa Laundry</title>

    <link rel="stylesheet" href="<?php echo SITEURL; ?>css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body><script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<script>
function downloadPDF() {
    const element = document.getElementById('receipt');
    html2pdf()
        .from(element)
        .set({
            margin: 5,
            filename: 'nota-<?php echo $row['id']; ?>.pdf',
            html2canvas: { scale: 2 },
            jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
        })
        .save();
}
</script>
</body>

<!-- NAVBAR -->
<section class="navbar">
    <div class="container navbar-wrapper">

        <div class="logo">
            <a href="<?php echo SITEURL; ?>">
                <img src="images/logokp.jpg" alt="Shaffa Laundry">
            </a>
        </div>

        <nav class="menu">
            <ul>
                <li><a href="<?php echo SITEURL; ?>" class="active">Home</a></li>
                <li><a href="<?php echo SITEURL; ?>categories.php">Kategori</a></li>
                <li><a href="<?php echo SITEURL; ?>foods.php">Produk</a></li>
            </ul>
        </nav>

    </div>
</section>