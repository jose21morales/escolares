    <!-- El resto del contenido de tu página iría aquí -->

    <?php if ($mensaje != "") { ?>

    <?php echo "<script>alert('". $mensaje ."');</script>"; ?>

    <?php } ?>

    <?php if (isset($_POST['btnSearch'])) { ?>
        <div class="container__products">
            <h3 class="container__products-title"><b>Resultados de la busqueda:</b></h3>
            <p class="container__products-txt">Elementos encontrados: <?php echo count($searchArray); ?></p>

            <div class="content__products">
                <?php foreach($searchArray as $search): ?>
                    <div class="content__products-cards">
                        <div class="content__products-card">
                            <a href="?id=<?php echo $search['product_id']; ?>&product='true'">
                                <img class="content__products-card-img" src="img/<?php echo $search['img']; ?>" alt="<?php echo $search['img']; ?>" width='300'>
                            </a>
                            <div class="content__products-card-body">
                                <a href="?id=<?php echo $search['product_id']; ?>&product='true'">
                                    <p class="content__products-card-title"><b><?php echo ucwords($search['productname']); ?></b></p>
                                </a>
                                <p class="content__products-card-txt">$<?php echo $search['price']; ?>.00</p>
            
                                <form class="content__products-card-body" action="" method="POST">
                                    <input type="hidden" name="id" id="id" value="<?php echo openssl_encrypt($search['product_id'],COD,KEY); ?>">
            
                                    <input type="hidden" name="name" id="name" value="<?php echo openssl_encrypt($search['productname'],COD,KEY); ?>">
                                    
                                    <input type="hidden" name="img" id="img" value="<?php echo openssl_encrypt($search['img'],COD,KEY); ?>">
                                    <!-- quantity is in the other file. Shopping_cart.model.php -->
                                    <input type="hidden" name="quantity" id="quantity" value="">
                                    
                                    <input type="hidden" name="price" id="price" value="<?php echo openssl_encrypt($search['price'],COD,KEY); ?>">
                                    
                                    <input type="hidden" name="total" id="total" value="<?php echo openssl_encrypt($search['total'],COD,KEY); ?>">
            
                                    <button class="content__products-card-btn" name="btnAdd" value="Agregar" type="submit">Agregar al carrito</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

    <?php } else { ?>

    <div class="container__products">

        <h1 class="content-products-title"><b>Los productos más vendidos</b></h1>

        <div class="content__products">
            <?php foreach($homeArray as $home): ?>
                <div class="content__products-cards">
                    <div class="content__products-card">
                        <a href="?id=<?php echo $home['product_id']; ?>&product='true'">
                            <img class="content__products-card-img" src="img/<?php echo $home['img']; ?>" alt="<?php echo $home['img']; ?>" width='300'>
                        </a>
                        <div class="content__products-card-body">
                            <a href="?id=<?php echo $home['product_id']; ?>&product='true'">
                                <p class="content__products-card-title"><b><?php echo ucwords($home['productname']); ?></b></p>
                            </a>
                            <p class="content__products-card-txt">$<?php echo $home['price']; ?>.00</p>
                
                            <form class="content__products-card-body" action="" method="POST">
                                <input type="hidden" name="id" id="id" value="<?php echo openssl_encrypt($home['product_id'],COD,KEY); ?>">
                
                                <input type="hidden" name="name" id="name" value="<?php echo openssl_encrypt($home['productname'],COD,KEY); ?>">
                                    
                                <input type="hidden" name="img" id="img" value="<?php echo openssl_encrypt($home['img'],COD,KEY); ?>">
                                    
                                <input type="hidden" name="quantity" id="quantity" value="<?php echo openssl_encrypt($home['quantity'],COD,KEY); ?>">
                                    
                                <input type="hidden" name="price" id="price" value="<?php echo openssl_encrypt($home['price'],COD,KEY); ?>">
                                    
                                <input type="hidden" name="total" id="total" value="<?php echo openssl_encrypt($home['total'],COD,KEY); ?>">
                
                                <button class="content__products-card-btn" name="btnAdd" value="Agregar" type="submit">Agregar al carrito</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <?php } ?>

</body>
</html>
