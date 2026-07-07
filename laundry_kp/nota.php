<?php 
include('partials-front/menu.php'); 
include_once('config/constants.php');

// Ambil data order_id dulu sebelum output HTML
if(isset($_GET['order_id']))
{
    $order_id = $_GET['order_id'];

    $sql = "SELECT * FROM tbl_order WHERE id=$order_id";
    $res = mysqli_query($conn, $sql);

    if(mysqli_num_rows($res) == 1)
    {
        $row = mysqli_fetch_assoc($res);
    }
    else
    {
        // Redirect jika order tidak ditemukan
        header('location:'.SITEURL);
        exit;
    }
}
else
{
    // Redirect jika tidak ada order_id
    header('location:'.SITEURL);
    exit;
}
?>

<!-- CSS untuk nota -->

<style>
/* PAKSA NOTA KE TENGAH */
.receipt {
    width: 360px;
    margin: 30px auto;   /* INI KUNCI UTAMA */
    display: block;
    background: #fff;
    padding: 20px;
}

/* Header */
.receipt-header {
    text-align: center;
}

.receipt-header img {
    display: block;
    margin: 0 auto 10px;
    width: 90px;
}

.receipt-header h3 {
    margin: 6px 0;
    font-size: 22px;
    font-weight: bold;
    color: #2d7ff9;
}

.receipt-header p {
    font-size: 13px;
    color: #555;
    line-height: 1.5;
}

.receipt-header hr {
    width: 70%;
    margin: 15px auto;
    border: none;
    border-top: 1px dashed #bbb;
}

/* Body */
.receipt-body p {
    display: flex;
    justify-content: space-between;
    margin: 8px 0;
    font-size: 15px;
}

.receipt-body .total {
    font-weight: bold;
    font-size: 18px;
    border-top: 1px solid #ccc;
    padding-top: 10px;
}

.receipt-body .center {
    text-align: center;
    margin-top: 15px;
    font-style: italic;
}
.receipt-action {
    text-align: center;
    margin-top: 20px;
}

.receipt-action button {
    margin: 5px;
    padding: 10px 20px;
    border: none;
    background: #2d7ff9;
    color: white;
    cursor: pointer;
    border-radius: 5px;
    font-size: 14px;
}
</style>


<section class="food-search">
    <div class="container">
        
       <h2 class="text-center text-white">Nota Pesanan</h2>
        <div class="receipt-wrapper">
            <div class="receipt" id="receipt">
            <div class="receipt-header">
            <img src="<?php echo SITEURL; ?>images/logokp.jpg">
              <h3>Shafa Laundry</h3>
              <p>Jl. Jend. Sudirman No.85, Kuningan, Kec. Kuningan,<br>
                  Kabupaten Kuningan, Jawa Barat 45511
                  <br>Telp: 085189106105</p>
              <hr>
          </div>

          <div class="receipt-body">
              <p><span>Invoice</span><span>#<?php echo htmlspecialchars($row['id']); ?></span></p>
              <p><span>Tanggal</span><span><?php echo htmlspecialchars($row['order_date']); ?></span></p>

              <hr>

              <p><span><?php echo htmlspecialchars($row['title']); ?></span><span>x<?php echo (int)$row['qty']; ?></span></p>
              <p><span>Harga</span><span>Rp <?php echo number_format($row['price'], 0, ',', '.'); ?></span></p>

              <hr>

              <p class="total"><span>TOTAL</span><span>Rp <?php echo number_format($row['total'], 0, ',', '.'); ?></span></p>

              <hr>

              <p><strong>Nama:</strong> <?php echo htmlspecialchars($row['customer_name']); ?></p>
              <p><strong>HP:</strong> <?php echo htmlspecialchars($row['customer_contact']); ?></p>
              <p><strong>Alamat:</strong><br><?php echo nl2br(htmlspecialchars($row['customer_address'])); ?></p>

              <hr>

              <p class="center">Terima Kasih 🙏</p>
              <p class="center">Simpan nota ini</p>
         </div>
</div>
</div>

      <div class="receipt-action">
          <button onclick="window.print()">🖨️ Print</button>
          <button onclick="downloadPDF()">⬇️ Download PDF</button>
      </div>
    </div>
</section>

<script>
function downloadPDF() {
    const element = document.getElementById('receipt');

    const opt = {
        margin: 0.5,
        filename: 'nota-shafa-laundry.pdf',
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2 },
        jsPDF: { unit: 'in', format: 'a4', orientation: 'portrait' }
    };

    html2pdf().set(opt).from(element).save();
}
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<?php include('partials-front/footer.php'); ?>