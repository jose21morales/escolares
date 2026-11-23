<?php
session_start();
require("model/login.model.php");

$login = new Login();
$errors = $login->getLogin();

require 'view/navigation.php';
require 'view/login.view.php';
require 'view/footer.php';

?>