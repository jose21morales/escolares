<?php

class Conectar {
    private $conexion;

    public static function conexion() {
        require_once('model/config.php');
        try {
            $conexion = new PDO('mysql:host='.SERVER.';dbname='.DB,USER,PASS);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $conexion->exec('SET CHARACTER SET UTF8');

            return $conexion;
        } catch (PDOException $e) {
            die('Error:' . $e->getMessage());
            echo "Linea: " . $e->getLine();
        }
    }
}

?> 