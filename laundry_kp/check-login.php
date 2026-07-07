<?php
include_once('config/constants.php');


if(!isset($_GET['food_id'])) {
    header('location:'.SITEURL);
    exit;
}

$food_id = $_GET['food_id'];

// JIKA SUDAH LOGIN
if(isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true) {

    header('location:'.SITEURL.'order.php?food_id='.$food_id);
    exit;

// JIKA BELUM LOGIN
} else {

    $_SESSION['redirect_after_login'] = 'order.php?food_id='.$food_id;
    header('location:'.SITEURL.'login.php');
    exit;
}
