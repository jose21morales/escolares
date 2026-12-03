<?php
session_start();

$paymentId = htmlspecialchars($_GET['payment_id'] ?? $_GET['collection_id'] ?? 'N/A');
$reference = htmlspecialchars($_GET['external_reference'] ?? 'N/A');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pago no completado | ESCOLARES</title>
    <link rel="stylesheet" href="css/failure.css">
</head>
<body>
    <main class="status-card">
        <div class="badge">
            <span class="badge-icon" aria-hidden="true">&#10005;</span>
            <span>Pago no procesado</span>
        </div>

        <h1>Pago no completado</h1>
        <p class="subtitle">El pago fue rechazado o cancelado antes de finalizar.</p>

        <div class="summary-box">
            <div class="summary-row">
                <span class="summary-label">ID de pago</span>
                <span class="summary-value"><?php echo $paymentId; ?></span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Referencia</span>
                <span class="summary-value"><?php echo $reference; ?></span>
            </div>
        </div>

        <div class="notice">
            Tus productos siguen guardados en el carrito. Puedes intentar realizar el pago nuevamente.
        </div>

        <div class="actions">
            <a class="btn-primary" href="cart.controller.php">Volver al carrito</a>
            <a class="btn-secondary" href="index.php">Volver al inicio</a>
        </div>
    </main>
</body>
</html>