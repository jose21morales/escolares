<?php
$search = "";
if (isset($_POST['search'])) {
    $search = $_POST['search'];
}

// Link active
if (isset($_GET['login'])) {
    $active = 'login';
} elseif (isset($_GET['cart'])) {
    $active = 'cart';
} else {
    $active = 'home';
}

?>

<!DOCTYPE html>
<html lang="es"> 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />  
    
    <?php if ($_GET['login']) { ?>
        <title>Inicio de sesión | ESCOLARES</title>
    <?php } elseif ($_GET['cart']) { ?>
        <title>Carrito | ESCOLARES</title>
    <?php } elseif ($_GET['logup']) { ?>
        <title>Registro | ESCOLARES</title>
    <?php } else { ?>
        <title>Home | ESCOLARES</title>
    <?php } ?>
    
    <link rel="shortcut icon" type="image/png" href="img/logo.png" />
    <link rel="stylesheet" href="css/nav-banner.css">
    <link rel="stylesheet" href="css/products.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/login.css">
    <link rel="stylesheet" href="css/logup.css">
    <link rel="stylesheet" href="css/cart.css">
    <script src="https://sdk.mercadopago.com/js/v2"></script>
</head>
<body>
    <nav class="navbar">
        <div class="navbar_container">

            <a class="navbar_container-logo" href="#">
                <img class="navbar_container-logo-img" src="img/logo.png" alt="" width="100">
            </a>
            <button class="navbar_container-toggler" type="button">
                <span class="navbar_container-toggler-icon"></span>
            </button>

            <div class="navbar_navigation">
                <ul class="navbar_navigation-menu">
                    <li class="navbar_navigation-item"><a class="navbar_navigation-link <?php echo ($active === 'home') ? 'active' : ''; ?>" href="index.php">Inicio</a></li>
                    
                    <?php if (isset($_SESSION['user'])) { ?>
                    
                        <li class="navbar_navigation-item"><a class="navbar_navigation-link <?php echo ($active === 'login') ? 'active' : ''; ?>" href="model/close_session.php">Cerrar session</a></li>
                    
                    <?php } else { ?>

                        <li class="navbar_navigation-item"><a class="navbar_navigation-link <?php echo ($active === 'login') ? 'active' : ''; ?>" href="index.php?login='true'">Login</a></li>

                    <?php } ?>

                    <li class="navbar_navigation-item">
                    <?php if (!isset($_SESSION['user'])) { ?>
                        <a class="navbar_navigation-link <?php echo ($active === 'cart') ? 'active' : ''; ?>" href="?login='true'">Carrito (
                            <?php echo (empty($_SESSION['CART'])) ? 0 : count($_SESSION['CART']);
                            ?>
                        )
                        </a>
                    <?php } else { ?>
                        <a class="navbar_navigation-link <?php echo ($active === 'cart') ? 'active' : ''; ?>" href="?cart='true'">Carrito(
                            <?php echo (empty($_SESSION['CART'])) ? 0 : count($_SESSION['CART']);
                            ?>
                        )
                        </a>
                    <?php } ?>

                    </li>
                </ul>
                <form class="navbar_form" action="index.php" method="POST">
                    <input class="navbar_form-input" type="text" name="search" placeholder="Buscar..." value="<?php echo $search; ?>">
                    <button class="navbar_form-button" name="btnSearch" type="submit">Buscar</button>
                </form>
            </div>
        </div>
    </nav>