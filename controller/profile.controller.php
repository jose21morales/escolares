<?php
session_start();
#ini_set('display_errors', 1);
#error_reporting(E_ALL);

require_once('model/conexion.php');
require('model/profile.model.php');

$conn = Conectar::conexion();
$sessionUser = $_SESSION['user'] ?? [];

$userDetails = getUserDetailsFromDB($conn, $sessionUser);

require('view/navigation.php');
require('view/profile.view.php');
require('view/footer.php');

?>