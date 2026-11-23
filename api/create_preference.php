<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

// Handle CORS preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Replace with your LIVE / Production Access Token from Mercado Pago Dashboard
$access_token = "APP_USR-2196602279822006-081823-5e14aa3b4a7dda04f2bfe125750c36c5-256211803";

// Receive input data from React Native
$json = file_get_contents('php://input');
$data = json_decode($json, true);

// Get dynamic deep link or fallback to default scheme
$back_url = $data['back_url'] ?? "escolares://";

if (!isset($data['items']) || empty($data['items'])) {
    echo json_encode([
        "success" => false, 
        "message" => "El carrito está vacío."
    ]);
    exit();
}

// Build the items array according to Mercado Pago API requirements
$mp_items = [];
foreach ($data['items'] as $item) {
    $mp_items[] = [
        "title" => $item['productname'] ?? $item['title'] ?? "Producto Escolar",
        "quantity" => (int)($item['quantity'] ?? 1),
        "currency_id" => "MXN", // Adjust currency if needed (e.g., ARS, CLP, COP, BRL)
        "unit_price" => (float)($item['price'] ?? 0)
    ];
}

// Production Preference Payload
$payload = [
    "items" => $mp_items,
    "payer" => [
        "email" => $data['payer_email']
    ],
    "back_urls" => [
        "success" => $back_url,
        "failure" => $back_url,
        "pending" => $back_url
    ],
    "auto_return" => "approved",
    "statement_descriptor" => "ESCOLARES" // Name displayed on customer bank statements
];

// Execute cURL request to Mercado Pago Preferences API
$ch = curl_init("https://api.mercadopago.com/checkout/preferences");
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer " . $access_token,
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$result = json_decode($response, true);

if ($http_code === 201 || $http_code === 200) {
    echo json_encode([
        "success" => true,
        // init_point is the live production URL for Mercado Pago Checkout Pro
        "init_point" => $result['init_point'] 
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Error al generar la preferencia de pago.",
        "error" => $result
    ]);
}
?>