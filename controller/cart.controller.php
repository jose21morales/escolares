<?php
session_start();
#error_reporting(0);

require_once('model/conexion.php');
$conexion = Conectar::conexion();

$total = 0;

// 1. If user is logged in, load their cart from the database into the session
// (Make sure $pdo is available, or include your connection file here)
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
            'TOTAL' => $item['QUANTITY'] * $item['PRICE']
        ];
    }
}

// 2. Include shopping cart model to handle POST actions (Agregar, Eliminar, etc.)
require('model/shopping_cart.model.php');

if (!empty($_SESSION['CART'])) {
    foreach($_SESSION['CART'] as $product) {
        $total += ($product['PRICE'] * $product['QUANTITY']);
    }
}

require('model/cart.model.php');
require('view/navigation.php');
require('view/cart.view.php');
require('view/footer.php');
?>