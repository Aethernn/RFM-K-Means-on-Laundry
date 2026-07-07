<?php
include('config/constants.php');

if(isset($_POST['register'])) {

    $full_name = mysqli_real_escape_string($conn, $_POST['name']);
    $email     = mysqli_real_escape_string($conn, $_POST['email']);
    $phone     = mysqli_real_escape_string($conn, $_POST['phone']);
    $password  = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $cek = "SELECT id_customer FROM tbl_customer WHERE email='$email'";
    $res = mysqli_query($conn, $cek);

    if(mysqli_num_rows($res) > 0) {
        $_SESSION['register_error'] = 'Email sudah terdaftar';
        header('location:'.SITEURL.'register.php');
        exit;
    }

    $sql = "INSERT INTO tbl_customer 
            (full_name, email, password, phone_number, created_at)
            VALUES
            ('$full_name', '$email', '$password', '$phone', NOW())";

    if(mysqli_query($conn, $sql)) {

        $_SESSION['user_logged_in'] = true;
        $_SESSION['user_id']   = mysqli_insert_id($conn);
        $_SESSION['user_name'] = $full_name;

        header('location:'.SITEURL.'order.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register Customer</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<section class="login">
    <form method="POST" class="login-box">
        <h2>Daftar Akun</h2>

        <?php
        if(isset($_SESSION['register_error'])) {
            echo "<p class='error'>".$_SESSION['register_error']."</p>";
            unset($_SESSION['register_error']);
        }
        ?>

        <input type="text" name="name" placeholder="Nama Lengkap" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="phone" placeholder="No. HP" required>
        <input type="password" name="password" placeholder="Password" required>

        <button type="submit" name="register" class="btn btn-primary">Daftar</button>

        <p>Sudah punya akun? <a href="login.php">Login</a></p>
    </form>
</section>

</body>
</html>