<h3 class="cart-title">Lista del carrito</h3>
<?php if (!empty($_SESSION['CART'])) { ?>

<table class="cart-table">
    <tbody>
        <tr>
            <th scope="col" width="10%">Id</th>
            <th scope="col" width="15%">Nombre</th>
            <th scope="col" width="20%">Imagen</th>
            <th scope="col" width="10%">Cantidad</th>
            <th scope="col" width="10%">Precio</th>
            <th scope="col" width="30%">Total</th>
            <th scope="col" width="5%">--</th>
        </tr>
        <?php $total = 0; ?>
        <?php foreach ($_SESSION['CART'] as $index=>$product) { ?>
        <tr>
            <th scope="row" width="15%"><?php echo $product['ID']; ?></th scope="row">
            <td width="15%"><?php echo ucwords($product['NAME']); ?></td>
            <td width="20%"><img src="img/<?php echo $product['IMG']; ?>" /></td>
            <td width="15%">
                <form action="" method="POST" style="display: flex; align-items: center; gap: 6px;">
                    <input type="hidden" name="id" value="<?php echo openssl_encrypt($product['ID'], COD, KEY); ?>">
                    
                    <button type="submit" 
                            name="btnAdd" 
                            value="Disminuir" 
                            <?php echo ($product['QUANTITY'] <= 1) ? 'disabled' : ''; ?>
                            style="<?php echo ($product['QUANTITY'] <= 1) ? 'opacity: 0.5; cursor: not-allowed;' : ''; ?>">
                        -
                    </button>
                    
                    <span><?php echo $product['QUANTITY']; ?></span>
                    
                    <button type="submit" name="btnAdd" value="Aumentar">+</button>
                </form>
            </td>
            <td width="10%">$<?php echo $product['PRICE']; ?></td>
            <td width="20%">$<?php echo number_format($product['PRICE']*$product['QUANTITY'],2); ?></td>
            <td width="5%">
                <form action="" method="POST">
                    <input type="hidden" name="id" id="id" value="<?php echo openssl_encrypt($product['ID'],COD,KEY); ?>">
                    
                    <button class="btn-row"
                    type="submit"
                    name="btnAdd"
                    value="Eliminar"
                    >Eliminar</button>
                </form>
            </td>
        </tr>
        <?php $total = $total+($product['PRICE']*$product['QUANTITY']); ?>
        <?php } ?>
        <tr>
            <td colspan="6"><h3>Total</h3></td>
            <td><h3>$<?php echo number_format($total,2); ?></h3></td>
        </tr>
    </tbody>
</table>
<br>
<br>
<br>


<div id="wallet_container"></div>
<script>
   const mp = new MercadoPago('APP_USR-db2c47c7-6e73-4fe3-af0f-3d9caefb096d', {
       locale: 'es-MX'
   });

   mp.bricks().create("wallet","wallet_container", {
       initialization: {
           preferenceId: '<?php echo $preference->id; ?>',
           redirectMode: 'modal'
       },
       customization: {
        texts: {
            action: 'buy',
            valueProp: 'security_details'
        }
       }
   })
</script>

<?php } else { ?>
    <div>
        No hay productos en el carrito...
    </div>
<?php } ?>
