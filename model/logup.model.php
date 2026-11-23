<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php';

class Registro {
	private $errors;

	public function __construct() {
	    $this->errors = [];
	}

	public function insertRegistro() {
		require_once("model/conexion.php");
        $conexion = Conectar::conexion();

		if (isset($_POST['btn-registro']) && $_SERVER['REQUEST_METHOD'] == 'POST') {

			$name = htmlentities(addslashes(trim($_POST['name'])), ENT_QUOTES);
			$lastname = htmlentities(addslashes(trim($_POST['last_name'])), ENT_QUOTES);
			$phone = htmlentities(addslashes(trim($_POST['phone'])), ENT_QUOTES);
			$mail_register = htmlentities(addslashes(trim($_POST['mail'])), ENT_QUOTES);
			$password = htmlentities(addslashes($_POST['password']), ENT_QUOTES);
			$password2 = htmlentities(addslashes($_POST['password2']), ENT_QUOTES);
			$pass_cifrado = password_hash($password, PASSWORD_DEFAULT, ['cost'=>15]);
			// Código seguro
			$random = random_int(100000, 999999);

			if (empty($name)) {
				$this->errors['name'] = 'Por favor escribe tu nombre';
			}
			if (empty($phone)) {
				$this->errors['phone'] = 'Por favor escribe tu telefono';
			}
			if (empty($mail_register)) {
				$this->errors['mail'] = 'Por favor escribe tu dirección de correo eléctronico';
			} elseif (!filter_var($mail_register, FILTER_VALIDATE_EMAIL)) {
            	$this->errors['mail_invalid'] = "Correo inválido.";
        	} else {

				$sql = "SELECT email FROM clients WHERE email = :email";
				$statements = $conexion->prepare($sql);
				$statements->bindValue(":email", $mail_register);
				$statements->execute();

				$row_count = $statements->rowCount();

				if ($row_count != 0) {
					$this->errors['mail_exist'] = 'El correo ya existe en nuestra base de datos';
				}
			}
			if (empty($password)) {
				$this->errors['password'] = 'Por favor escribe una contraseña';
			}
			if (empty($password2)) {
				$this->errors['password2'] = 'Por favor confirma tu contraseña';
			}
			if (strlen($password) > 0 && strlen($password) < 8) {
				$this->errors['password_characters'] = 'La contraseña debe tener un minimo de 8 caracteres.';
			} elseif ($password != $password2) {
				$this->errors['password_confirm'] = 'Las contraseñas no coinciden';
			} elseif (!preg_match('/[A-Z]/', $password)) {
				$this->errors['password_uppercase'] = 'La contraseña debe incluir al menos una letra mayúscula.';
			} elseif (!preg_match('/[a-z]/', $password)) {
				$this->errors['password_lowercase'] = 'La contraseña debe incluir al menos una letra minúscula.';
			} elseif (!preg_match('/[0-9]/', $password)) {
				$this->errors['password_number'] = 'La contraseña debe incluir al menos un número.';
			}
			if (empty($this->errors)) {

				$sql = "INSERT INTO clients (name, lastname, phone, email, password, verify_mail, verification_code) VALUES (:name, :lastname, :phone, :email, :password, :verify_mail, :verification_code)";
				$statements = $conexion->prepare($sql);
				$statements->bindValue(":name", $name);
				$statements->bindValue(":lastname", $lastname);
				$statements->bindValue(":phone", $phone);
				$statements->bindValue(":email", $mail_register);
				$statements->bindValue(":password", $pass_cifrado);
				$statements->bindValue(":verify_mail", 0);
				$statements->bindValue(":verification_code", $random);
				$statements->execute();	
				
				// 📧 ENVIAR EMAIL
				$mailer = new PHPMailer(true);

				try {
					$mailer->isSMTP();
					$mailer->Host = 'smtp.gmail.com';
					$mailer->SMTPAuth = true;
					$mailer->Username = 'jose20.jmmorales@gmail.com';
					$mailer->Password = 'lllw gdkb duts pgsi';
					$mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
					$mailer->Port = 587;

					$mailer->setFrom('jose20.jmmorales@gmail.com', 'ESCOLARES');
					$mailer->addAddress($mail_register);

					$mailer->isHTML(true);
					$mailer->CharSet = 'UTF-8';
					$mailer->Subject = 'Confirma tu correo | ESCOLARES';

					$mailer->Body = "
						<h2>Hola ".htmlspecialchars(ucwords($name))."</h2>
						<p>Gracias por registrarte en Escolares.</p>
						<p>Tu código de verificación es:</p>
						<h1 style='color:blue;'>$random</h1>
					";

					$mailer->send();

					// Redirección correcta
					header('Refresh:2; model/confirmMail.php');

					$this->errors['msg'] = "<span class='pass_msg'>Usuario registrado correctamente.</span>";

					#exit(); # Kills the script before the HTML renders

				} catch (Exception $e) {
					#error_log($mailer->ErrorInfo);
					echo "Error PHPMailer: " . $mailer->ErrorInfo;
					echo "Error al enviar el correo.";
				}

			}
		}
		return $this->errors;
	}
}

?>