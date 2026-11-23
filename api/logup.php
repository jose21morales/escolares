<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once('conexion.php');
$conn = Conectar::conexion();

$json = file_get_contents('php://input');
$data = json_decode($json, true);

$firstName = trim($data['first_name'] ?? '');
$lastName  = trim($data['last_name'] ?? ''); // Optional
$phone     = trim($data['phone'] ?? '');
$email     = trim($data['email'] ?? '');
$pass      = $data['password'] ?? '';
$confirm   = $data['confirm_password'] ?? '';

// Check MANDATORY fields only (Last Name excluded)
if (empty($firstName) || empty($phone) || empty($email) || empty($pass) || empty($confirm)) {
    echo json_encode(["success" => false, "message" => "Por favor completa todos los campos obligatorios."]);
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["success" => false, "message" => "El correo electrónico no es válido."]);
    exit();
}

if ($pass !== $confirm) {
    echo json_encode(["success" => false, "message" => "Las contraseñas no coinciden."]);
    exit();
}

if (strlen($pass) < 6) {
    echo json_encode(["success" => false, "message" => "La contraseña debe tener al menos 6 caracteres."]);
    exit();
}

try {
    $checkStmt = $conn->prepare("SELECT client_id FROM clients WHERE email = ?");
    $checkStmt->execute([$email]);
    if ($checkStmt->rowCount() > 0) {
        echo json_encode(["success" => false, "message" => "El correo electrónico ya está registrado."]);
        exit();
    }

    $hashedPassword = password_hash($pass, PASSWORD_BCRYPT);
    $insertStmt = $conn->prepare("INSERT INTO clients (name, lastname, phone, email, password) VALUES (?, ?, ?, ?, ?)");
    
    // Pass $lastName directly (will insert empty string or text)
    if ($insertStmt->execute([$firstName, $lastName, $phone, $email, $hashedPassword])) {
        echo json_encode(["success" => true, "message" => "¡Registro exitoso!"]);
    } else {
        echo json_encode(["success" => false, "message" => "No se pudo completar el registro."]);
    }
} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => "Error en el servidor: " . $e->getMessage()]);
}
?>