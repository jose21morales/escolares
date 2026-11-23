<?php
// session_start();
$product = isset($_GET['product']);
$cart = isset($_GET['cart']);
$pay = isset($_GET['pay']);
$login = isset($_GET['login']);
$logup = isset($_GET['logup']);

if ($product == 'true') {
    require('controller/productview.controller.php');
} elseif ($cart == 'true') {
    require('controller/cart.controller.php');
} elseif ($pay == 'true') {
    require('controller/pay.controller.php');
} elseif ($login == 'true') {
    require('controller/login.controller.php');
} elseif ($logup == 'true') {
    require('controller/logup.controller.php');
} else {
    require('controller/home.controller.php');
}

?>