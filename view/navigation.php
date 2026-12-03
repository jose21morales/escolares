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
} elseif (isset($_GET['profile'])) {
    $active = 'profile';
} elseif (isset($_GET['purchased'])) {
    $active = 'purchased';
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
    
    <?php if ($_GET['login'] ?? '') { ?>
        <title>Inicio de sesión | ESCOLARES</title>
    <?php } elseif ($_GET['cart'] ?? '') { ?>
        <title>Carrito | ESCOLARES</title>
    <?php } elseif ($_GET['logup'] ?? '') { ?>
        <title>Registro | ESCOLARES</title>
    <?php } elseif ($_GET['profile'] ?? '') { ?>
        <title>Perfil | ESCOLARES</title>
    <?php } elseif ($_GET['purchased'] ?? '') { ?>
        <title>Productos comprados | ESCOLARES</title>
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
    <link rel="stylesheet" href="css/profile.css">
    <link rel="stylesheet" href="css/purchased.css">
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
                    
                        <li class="navbar_navigation-item navbar_dropdown">
                            <button type="button" class="navbar_navigation-link navbar_dropdown-toggle <?php echo ($active === 'profile') ? 'active' : ''; ?>" aria-expanded="false">
                                Perfil ▾
                            </button>
                            <ul class="navbar_dropdown-menu">
                                <li><a class="navbar_dropdown-link <?php echo ($active === 'profile') ? 'active' : ''; ?>" href="index.php?profile='true'">Detalles</a></li>
                                <li><a class="navbar_dropdown-link" href="model/close_session.php">Cerrar sesión</a></li>
                            </ul>
                        </li>                    
                    <?php } else { ?>

                        <li class="navbar_navigation-item"><a class="navbar_navigation-link <?php echo ($active === 'login') ? 'active' : ''; ?>" href="index.php?login='true'">Login</a></li>

                    <?php } ?>

                    <?php if (!isset($_SESSION['user'])) { ?>
                    <li class="navbar_navigation-item">
                        <a class="navbar_navigation-link <?php echo ($active === 'cart') ? 'active' : ''; ?>" href="?login='true'">Carrito (
                            <?php echo (empty($_SESSION['CART'])) ? 0 : count($_SESSION['CART']);
                            ?>
                        )
                        </a>
                    </li>

                    <?php } else { ?>
                    <li class="navbar_navigation-item">
                        <a class="navbar_navigation-link <?php echo ($active === 'cart') ? 'active' : ''; ?>" href="?cart='true'">Carrito (
                            <?php echo (empty($_SESSION['CART'])) ? 0 : count($_SESSION['CART']);
                            ?>
                        )
                        </a>
                    </li>

                    <?php } ?>

                </ul>
                <form class="navbar_form" action="index.php" method="POST">
                    <input class="navbar_form-input" type="text" name="search" placeholder="Buscar..." value="<?php echo $search; ?>">
                    <button class="navbar_form-button" name="btnSearch" type="submit">Buscar</button>
                </form>
            </div>
        </div>
    </nav>