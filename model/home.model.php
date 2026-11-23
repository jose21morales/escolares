<?php
class Home {
    public function getHomeProducts() {
        require_once('model/conexion.php');
        $conexion = Conectar::conexion();
        $products = [];

        $sql = "SELECT product_id, productname,price,img,quantity,offer FROM products";
        $statements = $conexion->prepare($sql);
        $statements->execute();

        while ($row = $statements->fetch(PDO::FETCH_ASSOC)) {
            $products[] = $row;
        }

        return $products;
    }

    public function getSearch() {
        if (isset($_POST['btnSearch'])) {
            
            require_once('model/conexion.php');
            $conexion = Conectar::conexion();
            
            $article = htmlspecialchars(htmlentities($_POST['search']), ENT_QUOTES);
            $search = [];
            
            $sql = "SELECT * FROM products WHERE productname LIKE '%$article%'";
            $statements = $conexion->prepare($sql);
            $statements->execute();
            
            while ($row = $statements->fetch(PDO::FETCH_ASSOC)) {
                   $search[] = $row;
            }
            
            return $search;

        }
    }
}

?>