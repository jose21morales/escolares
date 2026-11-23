<?php
require("model/logup.model.php");

$registro = new Registro();
$errors = $registro->insertRegistro();

require("view/navigation.php");
require("view/logup.view.php");
require("view/footer.php");

?>