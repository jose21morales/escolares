<?php
require('model/home.model.php');
require('model/shopping_cart.model.php');

$home = new Home();
$homeArray = $home->getHomeProducts();
$searchArray = $home->getSearch();

// Show number of products in the cart (Used in navigation)

if (isset($_SESSION['user'])) {
    $user = $_SESSION['user'];
    $clientId = $_SESSION['client_id'];
    
    $stmt = $conexion->prepare("
        SELECT p.product_id AS ID, p.productname AS NAME, p.img AS IMG, c.quantity AS QUANTITY, p.price AS PRICE 
        FROM cart c 
        JOIN products p ON c.product_id = p.product_id 
        WHERE c.client_id = ?
    ");
    $stmt->execute([$clientId]);
    $dbCart = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Sync database cart items into session cart array
    $_SESSION['CART'] = [];
    foreach ($dbCart as $item) {
        $_SESSION['CART'][] = [
            'ID' => $item['ID'],
            'NAME' => $item['NAME'],
            'IMG' => $item['IMG'],
            'QUANTITY' => $item['QUANTITY'],
            'PRICE' => $item['PRICE'],
            'TOTAL' => ''
        ];
    }
}

require 'view/navigation.php';
require('view/banner.php');
require('view/home.view.php');
require('view/footer.php');

// error_reporting(0);
?>