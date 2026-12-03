<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/autoload.php';
require_once 'conn.php';

class Verify_mail {

    private $msg = [];
    private $conexion;

    public function __construct() {
        $this->conexion = Conectar::conexion();
    }

    public function getVerify() {
    require 'api.php';

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn-confirm'])) {

            $code = trim($_POST['code'] ?? '');

            // Validar campo vacío
            if (empty($code)) {
                $this->msg['code_empty'] = 'Ingresa el código de verificación.';
                return $this->msg;
            }

            try {

                // Buscar usuario
                $sql = "SELECT client_id, name, email, verify_mail, verification_code 
                        FROM clients 
                        WHERE verification_code = :code 
                        LIMIT 1";

                $stmt = $this->conexion->prepare($sql);
                $stmt->bindParam(':code', $code, PDO::PARAM_STR);
                $stmt->execute();

                $user = $stmt->fetch(PDO::FETCH_ASSOC);

                // Código incorrecto
                if (!$user) {
                    $this->msg['code_error'] = 'El código es incorrecto.';
                    return $this->msg;
                }

                // Ya verificado
                if ($user['verify_mail'] == 1) {
                    $this->msg['already_verified'] = 'Este correo ya fue verificado.';
                    return $this->msg;
                }

                // Actualizar verificación
                $update = "UPDATE clients 
                           SET verify_mail = 1, verification_code = ''
                           WHERE client_id = :id";

                $stmtUpdate = $this->conexion->prepare($update);
                $stmtUpdate->bindParam(':id', $user['client_id']);
                $stmtUpdate->execute();

                // Enviar correo de confirmación
                $this->sendSuccessMail($user['email'], $user['name']);

                $this->msg['code_correct'] = '¡Tu correo fue confirmado correctamente!';

                // Redirigir
                header("Refresh: 2; url=../index.php?login=true");
                //exit(); # Kills the script before the HTML renders

            } catch (PDOException $e) {

                error_log($e->getMessage());
                $this->msg['db_error'] = 'Error interno del servidor.' . $e->getMessage();

            } catch (Exception $e) {

                error_log($e->getMessage());
                $this->msg['mail_error'] = 'Error al enviar el correo.';
            }
        }

        return $this->msg;
    }

    // ------------------------
    // ENVIAR CORREO
    // ------------------------

    private function sendSuccessMail($email, $name) {
    require 'api.php';

        $mail = new PHPMailer(true);

        // CONFIG SMTP
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'jose20.jmmorales@gmail.com';
        $mail->Password   = 'lllw gdkb duts pgsi';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // REMITENTE
        $mail->setFrom('jose20.jmmorales@gmail.com', 'ESCOLARES');

        // DESTINO
        $mail->addAddress($email);

        // CONTENIDO
        $mail->isHTML(true);
        $mail->CharSet = 'UTF-8';

        $mail->Subject = 'Correo confirmado | ESCOLARES';

        $mail->Body = "
        <div style='font-family:Arial;padding:30px;background:#f4f4f4'>
            <div style='max-width:600px;margin:auto;background:white;padding:30px;border-radius:10px'>

                <h1 style='color:#2563eb'>
                    ¡Correo confirmado!
                </h1>

                <p>
                    Hola <b>" . htmlspecialchars(ucwords($name)) . "</b>
                </p>

                <p>
                    Tu correo electrónico fue confirmado exitosamente.
                </p>

                <p>
                    Ahora puedes iniciar sesión y disfrutar de todos los servicios de ESCOLARES.
                </p>

                <a href='" . $API_BASE_URL . "/index.php?login=true'
                   style='display:inline-block;
                          padding:12px 20px;
                          background:#2563eb;
                          color:white;
                          text-decoration:none;
                          border-radius:6px;
                          margin-top:20px'>
                    Iniciar sesión
                </a>

            </div>
        </div>
        ";

        $mail->send();
    }
}

// ---------------- CONTROLADOR ----------------

$mail_verify = new Verify_mail();
$msg = $mail_verify->getVerify();

?>

<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Confirmar correo | ESCOLARES
    </title>

    <link rel="stylesheet" href="../css/confirmMail.css">

</head>
<body>

    <h2 class="form-confirm-title">
        Confirma tu correo electrónico
    </h2>

    <?php if (!empty($msg['code_correct'])) : ?>
        <p class="msg"><?= $msg['code_correct']; ?></p>
    <?php endif; ?>

    <?php if (!empty($msg['already_verified'])) : ?>
        <p class="msg"><?= $msg['already_verified']; ?></p>
    <?php endif; ?>

    <?php if (!empty($msg['db_error'])) : ?>
        <p class="error"><?= $msg['db_error']; ?></p>
    <?php endif; ?>

    <?php if (!empty($msg['mail_error'])) : ?>
        <p class="error"><?= $msg['mail_error']; ?></p>
    <?php endif; ?>

    <form class="form-confirm" method="POST">

        <label for="code">
            Código
        </label>

        <input
            type="text"
            name="code"
            id="code"
            placeholder="Escribe el código..."
            autocomplete="off"
        >

        <?php if (!empty($msg['code_error'])) : ?>
            <p class="error"><?= $msg['code_error']; ?></p>
        <?php endif; ?>

        <?php if (!empty($msg['code_empty'])) : ?>
            <p class="error"><?= $msg['code_empty']; ?></p>
        <?php endif; ?>

        <input
            type="submit"
            name="btn-confirm"
            value="Confirmar correo"
        >

    </form>

</body>
</html>