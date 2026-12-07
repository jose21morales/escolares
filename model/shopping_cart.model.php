<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include('model/key.php');
$mensaje="";

require_once('model/conexion.php');
$conexion = Conectar::conexion();

// Helper function to sync session changes to database if user is logged in
function syncDatabaseCart($conexion) {
    if (isset($_SESSION['user'])) {
        $user = $_SESSION['user'];
        $clientId = $_SESSION['client_id'];

        try {
            // Clear old DB cart records for this user and rewrite current session state
            $delStmt = $conexion->prepare("DELETE FROM cart WHERE client_id = ?");
            $delStmt->execute([$clientId]);
    
            if (!empty($_SESSION['CART'])) {
                $insStmt = $conexion->prepare("INSERT INTO cart (client_id, product_id, productname, img, quantity, price, total) VALUES (?, ?, ?, ?, ?, ?, ?)");
                foreach ($_SESSION['CART'] as $product) {
                    $insStmt->execute([$clientId, $product['ID'], $product['NAME'], $product['IMG'], $product['QUANTITY'], $product['PRICE'], $product['TOTAL']]);
                }
            }

        }catch (PDOException $e) {
        // Prints the exact SQL or connection error on screen
        die("SQL Error in syncDatabaseCart: " . $e->getMessage());
        }
    }
}

if (isset($_POST['btnAdd'])) {

    switch($_POST['btnAdd']) {
        case 'Agregar':
            $ID = openssl_decrypt($_POST['id'], COD, KEY);
            $NAME = openssl_decrypt($_POST['name'], COD, KEY);
            $IMG = openssl_decrypt($_POST['img'], COD, KEY);
            $QUANTITY = 1;
            $PRICE = openssl_decrypt($_POST['price'], COD, KEY);
            $TOTAL = openssl_decrypt($_POST['total'], COD, KEY);

            if (is_numeric(openssl_decrypt($_POST['id'], COD, KEY))) {
                $mensaje .= 'Ok ID '.$ID.'<br>';
            } else {
                $mensaje .= 'Upss... algo pasa con el nombre '.$ID.'<br>';
            }
            if (is_string(openssl_decrypt($_POST['name'], COD, KEY))) {
                $mensaje .= 'Ok NAME '.$NAME.'<br>';
            } else {
                $mensaje .= 'Upss... algo pasa con el nombre '.$NAME.'<br>';
            }
            if (is_string(openssl_decrypt($_POST['img'], COD, KEY))) {
                $mensaje .= 'Ok IMG Correcto '.$IMG.'<br>';
            } else {
                $mensaje .= 'Upss... IMG incorrecto '.$IMG.'<br>';
            }
            if (is_numeric(openssl_decrypt($_POST['quantity'], COD, KEY))) {
                $mensaje .= 'Ok QUANTITY Correcto '.$QUANTITY.'<br>';
            } else {
                $mensaje .= 'Upss... QUANTITY incorrecto '.$QUANTITY.'<br>';
            }
            if (is_numeric(openssl_decrypt($_POST['price'], COD, KEY))) {
                $mensaje .= 'Ok PRICE '.$PRICE.'<br>';
            } else {
                $mensaje .= 'Upss... algo pasa con el precio '.$PRICE.'<br>';
            }
            if (is_numeric(openssl_decrypt($_POST['total'], COD, KEY))) {
                $mensaje .= 'Ok TOTAL Correcto '.$TOTAL.'<br>';
            } else {
                $mensaje .= 'Upss... TOTAL incorrecto '.$TOTAL.'<br>';
            }
        if (!isset($_SESSION['CART'])) {
            if (!$_SESSION['user']) {
                header('Location: index.php?login=true');
                return;
            }
            $product = [
                'ID'=>$ID,
                'NAME'=>$NAME,
                'IMG'=>$IMG,
                'QUANTITY'=>$QUANTITY,
                'PRICE'=>$PRICE,
                'TOTAL'=>$TOTAL
            ];
            $_SESSION['CART'][0] = $product;
            $mensaje = "Producto agregado al carrito";
        } else {
                if (!$_SESSION['user']) {
                    header('Location: index.php?login=true');
                    return;
                }
            $idProductos = array_column($_SESSION['CART'],"ID");
            if (in_array($ID,$idProductos)) {
                // 1. Find the exact position (index) of the existing product in the cart
                $index = array_search($ID, $idProductos);
                
                // 2. Add the new quantity to the existing quantity (e.g., 1 + 1 = 2)
                $_SESSION['CART'][$index]['QUANTITY'] += $QUANTITY;
                
                // 3. Recalculate the item's total price (Quantity * Price)
                $_SESSION['CART'][$index]['TOTAL'] = $_SESSION['CART'][$index]['QUANTITY'] * $_SESSION['CART'][$index]['PRICE'];
                
                $mensaje = "Cantidad actualizada en el carrito";
            } else {
                if (!$_SESSION['user']) {
                    header('Location: index.php?login=true');
                    return;
                }

                $numberProduct = count($_SESSION['CART']);
                $product = [
                    'ID'=>$ID,
                    'NAME'=>$NAME,
                    'IMG'=>$IMG,
                    'QUANTITY'=>$QUANTITY,
                    'PRICE'=>$PRICE,
                    'TOTAL'=>$TOTAL
                ];
                $_SESSION['CART'][$numberProduct] = $product;
                $mensaje = "Producto agregado al carrito";
            }
        }
            syncDatabaseCart($conexion);
            break;

        case 'Eliminar':
            $ID = openssl_decrypt($_POST['id'], COD, KEY);
            if (is_numeric($ID) && isset($_SESSION['CART'])) {
                foreach ($_SESSION['CART'] as $index => $product) {
                    if ($product['ID'] == $ID) {
                        unset($_SESSION['CART'][$index]);
                        $_SESSION['CART'] = array_values($_SESSION['CART']); // Re-index array
                    }
                }
                syncDatabaseCart($conexion);
            }
            break;

        case 'Aumentar':
            $ID = openssl_decrypt($_POST['id'], COD, KEY);
            if (is_numeric($ID) && isset($_SESSION['CART'])) {
                foreach ($_SESSION['CART'] as $index => $product) {
                    if ($product['ID'] == $ID) {
                        $_SESSION['CART'][$index]['QUANTITY'] += 1;
                        $_SESSION['CART'][$index]['TOTAL'] = $_SESSION['CART'][$index]['QUANTITY'] * $_SESSION['CART'][$index]['PRICE'];
                        break;
                    }
                }
                syncDatabaseCart($conexion);
            }
            break;

        case 'Disminuir':
            $ID = openssl_decrypt($_POST['id'], COD, KEY);
            if (is_numeric($ID) && isset($_SESSION['CART'])) {
                foreach ($_SESSION['CART'] as $index => $product) {
                    if ($product['ID'] == $ID) {
                        if ($_SESSION['CART'][$index]['QUANTITY'] > 1) {
                            $_SESSION['CART'][$index]['QUANTITY'] -= 1;
                            $_SESSION['CART'][$index]['TOTAL'] = $_SESSION['CART'][$index]['QUANTITY'] * $_SESSION['CART'][$index]['PRICE'];
                        }
                        break;
                    }
                }
                syncDatabaseCart($conexion);
            }
            break;
    }
}
?>