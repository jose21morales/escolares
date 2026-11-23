<?php
class Product {
    public function getProduct($id) {
        require_once('model/conexion.php');
        $conexion = Conectar::conexion();
        $products = [];

        $sql = "SELECT product_id, productname,price,img,offer FROM PRODUCTS WHERE product_id = :id";
        $statements = $conexion->prepare($sql);
        $statements->bindValue(':id',$id);
        $statements->execute();

        while ($row = $statements->fetch(PDO::FETCH_ASSOC)) {
            $products[] = $row;
        }

        return $products;
    }
}

?>