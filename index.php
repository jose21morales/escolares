<?php
// session_start();
$product = isset($_GET['product']);
$cart = isset($_GET['cart']);
$pay = isset($_GET['pay']);
$login = isset($_GET['login']);
$logup = isset($_GET['logup']);
$profile = isset($_GET['profile']);
$purchased = isset($_GET['purchased']);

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
} elseif ($profile == 'true') {
    require('controller/profile.controller.php');
} elseif ($purchased == 'true') {
    require('controller/purchased.controller.php');
} else {
    require('controller/home.controller.php');
}

?>