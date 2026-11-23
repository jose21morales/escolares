<?php
$conexion = Conectar::conexion();
if ($_POST) {
    $total = 0;
    $ID = session_id(); #Evitar confusion con otro pedido
    $email = $_POST['email'];

    foreach ($_SESSION['CART'] as $index=>$product) {
        $total = $total+($product['PRICE'] * $product['QUANTITY']);
    }
    $statements = $conexion->prepare("INSERT INTO `sales` (`sales_id`, `transaction_key`, `data_paypal`, `date_sale`, `email`, `total`, `status`) VALUES (NULL, :transaction_key, '', NOW(), :email, :total, 'pendiente'); ");
    $statements->bindParam(":transaction_key",$ID);
    $statements->bindParam(":email",$email);
    $statements->bindParam(":total",$total);
    $statements->execute();
    $idSale = $conexion->lastInsertId();

    foreach ($_SESSION['CART'] as $index=>$product){

        $statements = $conexion->prepare("INSERT INTO
        `sale_details` (`saledetails_id`, `sale_id`, `product_id`, `precio_unitario`, `quantity`, `downloaded`)
        VALUES (NULL, :sale_id, :product_id, :precio_unitario, :quantity, '0');");

        $statements->bindParam(":sale_id",$idSale);
        $statements->bindParam(":product_id",$product['ID']);
        $statements->bindParam(":precio_unitario",$product['PRICE']);
        $statements->bindParam(":quantity",$product['QUANTITY']);
        $statements->execute();

    }

    // echo "<h3>" . $total . "</h3>";
}
?>
