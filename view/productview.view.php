<h1>Agrega tu producto al carrito</h1>
<br>
    <div>
        <?php foreach($productArray as $product): ?>
            <div class="col">
                <div class="card" style="width: 18rem;">
                    <img class="card-img-top" src="img/<?php echo $product['img']; ?>" alt="<?php echo $product['img']; ?>" width='300'>

                    <div class="card-body">
                        <p><b><?php echo $product['productname']; ?></b></p>
                        <p>$<?php echo $product['price']; ?>.00</p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <br><br>
