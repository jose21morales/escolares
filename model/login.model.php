<?php

class Login {
	private $errors;

	public function __construct() {
		$this->errors = [];
	}

	public function getLogin() {
		require_once("model/conexion.php");
        $conexion = Conectar::conexion();

		if (isset($_POST['btn-login'])) {
			$login = htmlentities(addslashes($_POST['email']), ENT_QUOTES);
			$password = htmlentities(addslashes($_POST['password']), ENT_QUOTES);
			$counter = 0;

			if (empty($login) || empty($password)) {
				$this->errors['empty_login'] = 'Rellene todos los campos';
			} else {
				$sql = "SELECT client_id, name, email, password, verify_mail FROM clients WHERE email = :login";
				$statements = $conexion->prepare($sql);
				$statements->bindValue(":login",$login);
				$statements->execute();

				if ($row_login = $statements->fetch(PDO::FETCH_ASSOC)) {
					if (password_verify($password, $row_login['password'])) {
					    $counter++;
					}
				}

				if ($counter == 1) {
					if ($row_login['verify_mail'] == 1) {
						session_start();
						$_SESSION['user'] = $login;
						$_SESSION['name'] = $row_login['name'];
						$_SESSION['client_id'] = $row_login['client_id'];
						
						header('Location: index.php');
					} else {
                    	header("Location: model/confirmMail.php");
					}
				}

				if ($counter == 0) {
					$this->errors['error_login'] = 'Error. Usuario o contraseña incorrectos';
				}
			}
		} else {
			$login = '';
		}

		return $this->errors;
	}
}

?>