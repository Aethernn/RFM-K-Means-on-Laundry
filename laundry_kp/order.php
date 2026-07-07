<?php
include_once('config/constants.php');

// 🔐 CEK LOGIN CUSTOMER
if(!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header('location:'.SITEURL.'login.php');
    exit;
}

// ambil id customer dari session (INI PENTING UNTUK RFM)
$id_customer = $_SESSION['user_id'];

// VALIDASI food_id
if(!isset($_GET['food_id']) || !is_numeric($_GET['food_id'])) {
    header('location:'.SITEURL);
    exit;
}

$food_id = (int) $_GET['food_id'];

// AMBIL DATA PRODUK
$sql = "SELECT * FROM tbl_layanan WHERE id=$food_id AND active='Yes'";
$res = mysqli_query($conn, $sql);

if(mysqli_num_rows($res) !== 1) {
    header('location:'.SITEURL);
    exit;
}

$row = mysqli_fetch_assoc($res);
$title = $row['title'];
$price = $row['price'];
$image_name = $row['image_name'];

include('partials-front/menu.php');
?>

<section class="food-search">
    <div class="container">

        <h2 class="text-center text-white">Isi Formulir Untuk Konfirmasi Order</h2>

        <!-- ❗ FORM TIDAK DIUBAH -->
        <form method="POST" class="order">

            <fieldset>
                <legend>Pilih Produk</legend>

                <div class="food-menu-img">
                    <?php if($image_name!=""){ ?>
                        <img src="<?php echo SITEURL; ?>images/food/<?php echo $image_name; ?>" class="img-responsive img-curve">
                    <?php } ?>
                </div>

                <div class="food-menu-desc">
                    <h3><?php echo $title; ?></h3>
                    <input type="hidden" name="food" value="<?php echo $title; ?>">
                    <p class="food-price">Rp <?php echo number_format($price,0,',','.'); ?></p>
                    <input type="hidden" name="price" value="<?php echo $price; ?>">

                    <div class="order-label">Quantity</div>
                    <input type="number" name="qty" value="1" required>
                </div>
            </fieldset>

            <fieldset>
                <legend>Detail Pesanan</legend>
                <input type="text" name="full-name" placeholder="Nama lengkap" required>
                <input type="tel" name="contact" placeholder="No HP" required>
                <input type="email" name="email" placeholder="Email" required>
                <textarea name="address" placeholder="Alamat" required></textarea>

                <input type="submit" name="submit" value="Konfirmasi Pesanan" class="btn btn-primary">
            </fieldset>

        </form>

        <?php
        // =======================
        // PROSES SIMPAN ORDER
        // =======================
        if(isset($_POST['submit'])) {

            // data produk
            $title = mysqli_real_escape_string($conn, $_POST['food']);
            $price = (float) $_POST['price'];
            $qty   = (int) $_POST['qty'];
            $total = $price * $qty;

            // data customer
            $nama   = mysqli_real_escape_string($conn, $_POST['full-name']);
            $kontak = mysqli_real_escape_string($conn, $_POST['contact']);
            $email  = mysqli_real_escape_string($conn, $_POST['email']);
            $alamat = mysqli_real_escape_string($conn, $_POST['address']);

            // INSERT ORDER (INI SUDAH BENAR & RFM READY)
            $sql2 = "INSERT INTO tbl_order 
            (id_customer, title, price, qty, total, order_date, status,
             customer_name, customer_contact, customer_email, customer_address)
            VALUES
            ('$id_customer', '$title', '$price', '$qty', '$total', NOW(), 'Delivered',
             '$nama', '$kontak', '$email', '$alamat')";

            if(mysqli_query($conn, $sql2)) {
                $order_id = mysqli_insert_id($conn);
                header('location:'.SITEURL.'nota.php?order_id='.$order_id);
                exit;
            }
        }
        ?>

    </div>
</section>

<?php include('partials-front/footer.php'); ?>