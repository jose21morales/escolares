<?php
session_start();
require_once('model/conexion.php');
require('model/purchased.model.php');

$pdo = Conectar::conexion();
$userSession = $_SESSION['user'];

$purchasedProducts = getPurchasedProductsFromDB($pdo,$userSession);

require('view/navigation.php');
require('view/purchased.view.php');
require('view/footer.php');

?>