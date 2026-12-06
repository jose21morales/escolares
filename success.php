<?php
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once 'vendor/autoload.php';

$paymentId = htmlspecialchars($_GET['payment_id'] ?? $_GET['collection_id'] ?? 'N/A');
$reference = htmlspecialchars($_GET['external_reference'] ?? 'N/A');

$customerEmail = $_SESSION['user'] ?? '';
$customerName = ucwords($_SESSION['name']) ?? '';

$cartItems = $_SESSION['CART'] ?? [];
$grandTotal = 0;

foreach ($cartItems as $item) {
    $grandTotal += ((float)$item['PRICE'] * (int)$item['QUANTITY']);
}

$mailSent = false;
$mailError = '';
$orderGuardKey = 'receipt_sent_' . $paymentId;

if (!empty($cartItems) && empty($_SESSION[$orderGuardKey])) {
    $rowsHtml = '';
    foreach ($cartItems as $item) {
        $name = htmlspecialchars($item['NAME']);
        $qty = (int)$item['QUANTITY'];
        $price = (float)$item['PRICE'];
        $subtotal = $qty * $price;

        $rowsHtml .= "
            <tr>
                <td style='padding:8px;border:1px solid #ddd;'>{$name}</td>
                <td style='padding:8px;border:1px solid #ddd;text-align:center;'>{$qty}</td>
                <td style='padding:8px;border:1px solid #ddd;text-align:right;'>$" . number_format($price, 2) . "</td>
                <td style='padding:8px;border:1px solid #ddd;text-align:right;'>$" . number_format($subtotal, 2) . "</td>
            </tr>";
    }

    $ticketHtml = "
        <div style='font-family:Arial,sans-serif;max-width:600px;margin:0 auto;'>
            <h2 style='color:#8e0c94;'>Comprobante de compra - ESCOLARES</h2>
            <p>Hola <strong>{$customerName}</strong>, gracias por tu compra.</p>
            <p><strong>ID de pago:</strong> {$paymentId}<br>
            <strong>Referencia:</strong> {$reference}</p>
            <table style='width:100%;border-collapse:collapse;margin-top:12px;'>
                <thead>
                    <tr style='background:#f7d1ff;'>
                        <th style='padding:8px;border:1px solid #ddd;text-align:left;'>Producto</th>
                        <th style='padding:8px;border:1px solid #ddd;'>Cant.</th>
                        <th style='padding:8px;border:1px solid #ddd;text-align:right;'>Precio</th>
                        <th style='padding:8px;border:1px solid #ddd;text-align:right;'>Subtotal</th>
                    </tr>
                </thead>
                <tbody>{$rowsHtml}</tbody>
                <tfoot>
                    <tr>
                        <td colspan='3' style='padding:8px;border:1px solid #ddd;text-align:right;'><strong>Total pagado:</strong></td>
                        <td style='padding:8px;border:1px solid #ddd;text-align:right;'><strong>$" . number_format($grandTotal, 2) . "</strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>";

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'jose20.jmmorales@gmail.com';
        $mail->Password   = 'lllw gdkb duts pgsi';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom('jose20.jmmorales@gmail.com', 'ESCOLARES');
        $mail->addAddress($customerEmail, $customerName);

        $mail->isHTML(true);
        $mail->Subject = "Ticket de compra #{$paymentId} - ESCOLARES";
        $mail->Body    = $ticketHtml;

        $mail->send();
        $_SESSION[$orderGuardKey] = true;
        $mailSent = true;
    } catch (Exception $e) {
        $mailError = $mail->ErrorInfo;
    }
}

# ---------- INSERT PURCHASED PRODUCTS IN THE DB ----------

require_once('model/conexion.php');
require('model/order.model.php');
$conn = Conectar::conexion();

$rawPaymentId = (string)($_GET['payment_id'] ?? $_GET['collection_id'] ?? '');
$rawReference = (string)($_GET['external_reference'] ?? '');

saveOrderToDB($conn,$customerEmail,$cartItems,$rawPaymentId,$rawReference);
# ---------------------------------------------------------



# DELETE ELEMENTS FROM THE CART. AVOID THE USER BUYED TWICE
unset($_SESSION['CART']);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pago completado | ESCOLARES</title>
    <link rel="stylesheet" href="css/success.css">
</head>
<body>
    <main class="receipt-card">
        <div class="badge">
            <span class="checkmark" aria-hidden="true">&#10003;</span>
            <span>Confirmación de compra</span>
        </div>

        <h1>¡Pago completado con éxito!</h1>
        <p class="subtitle">Gracias por tu compra en ESCOLARES. Aquí tienes los detalles de tu transacción.</p>

        <div class="summary-box">
            <div class="summary-row">
                <span class="summary-label">ID de pago</span>
                <span class="summary-value"><?php echo $paymentId; ?></span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Referencia</span>
                <span class="summary-value"><?php echo $reference; ?></span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Total pagado</span>
                <span class="summary-value summary-total">$<?php echo number_format($grandTotal, 2); ?></span>
            </div>
        </div>

        <?php if ($mailSent): ?>
            <div class="notice notice--success">
                Te enviamos el comprobante de compra a <strong><?php echo htmlspecialchars($customerEmail); ?></strong>.
            </div>
        <?php elseif (!empty($mailError)): ?>
            <div class="notice notice--error">
                El pago fue aprobado, pero hubo un problema al enviar el correo: <?php echo htmlspecialchars($mailError); ?>
            </div>
        <?php endif; ?>

        <div class="actions">
            <a class="btn-primary" href="index.php">Volver al inicio</a>
        </div>
    </main>
</body>
</html>