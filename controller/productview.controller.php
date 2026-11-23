<?php
require('model/productview.model.php');
$product = new Product();
$productArray = $product->getProduct($_GET['id']);

require('view/banner.php');
require('view/productview.view.php');
require('view/footer.php');

?>