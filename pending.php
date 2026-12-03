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
    <title>Pago pendiente | ESCOLARES</title>
    <link rel="stylesheet" href="css/pending.css">
</head>
<body>
    <main class="status-card">
        <div class="badge">
            <span class="badge-icon" aria-hidden="true">!</span>
            <span>En proceso</span>
        </div>

        <h1>Pago pendiente</h1>
        <p class="subtitle">Tu pago está en proceso de acreditación. Te notificaremos cuando se confirme.</p>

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
            Si pagaste en efectivo o transferencia, la confirmación puede tardar según el medio de pago elegido.
        </div>

        <div class="actions">
            <a class="btn-primary" href="index.php">Volver al inicio</a>
        </div>
    </main>
</body>
</html>