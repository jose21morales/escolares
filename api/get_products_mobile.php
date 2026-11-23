<?php
// Set headers to allow requests from React Native and specify JSON format
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

// Database configuration
require_once('conexion.php');
$conn = Conectar::conexion();

try {
    // SQL query to fetch products
    $query = "SELECT product_id, productname,price,img,quantity,offer FROM products";
    $stmt = $conn->prepare($query);
    $stmt->execute();

    // Fetch products as associative array
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Return 200 OK with data JSON
    http_response_code(200);
    echo json_encode($products);

} catch (PDOException $exception) {
    // Return 500 Server Error if connection/query fails
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Database connection failed: " . $exception->getMessage()
    ]);
}
?>