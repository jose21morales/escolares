<?php

$profile = is_array($userDetails ?? null) ? $userDetails : (is_array($sessionUser) ? $sessionUser : []);

$userId        = $profile['client_id'] ?? $profile['ID'] ?? '—';
$userName      = ucwords($profile['name']) ?? 'No hay nombre';
$userLastName      = ucwords($profile['lastname']) ?? 'No hay apellido';
$userPhone      = ucwords($profile['phone']) ?? 'No hay télefono';
$userEmail     = $profile['email'] ?? $profile['correo'] ?? 'No disponible';
$userCreatedAt = $profile['date'] ?? null;

$formattedDate = 'No disponible';
if (!empty($userCreatedAt)) {
    $timestamp = strtotime((string)$userCreatedAt);
    $formattedDate = $timestamp !== false ? date('d/m/Y', $timestamp) : (string)$userCreatedAt;
}

$initial = strtoupper(mb_substr(trim((string)$userName), 0, 1, 'UTF-8') ?: 'U');
$cartCount = !empty($_SESSION['CART']) ? count($_SESSION['CART']) : 0;

?>
<section class="profile-wrapper">
    <div class="profile-card">
        <div class="profile-banner">
            <div class="profile-avatar" aria-hidden="true">
                <?php echo htmlspecialchars($initial, ENT_QUOTES, 'UTF-8'); ?>
            </div>
            <div class="profile-header-info">
                <h2><?php echo htmlspecialchars((string)$userName, ENT_QUOTES, 'UTF-8'); ?></h2>
                <span class="profile-role">Cliente</span>
            </div>
        </div>

        <div class="profile-body">
            <h3 class="profile-section-title">Información de la cuenta</h3>

            <div class="profile-details">
                <div class="profile-row">
                    <span class="profile-label">ID de usuario</span>
                    <span class="profile-value"><?php echo htmlspecialchars((string)$userId, ENT_QUOTES, 'UTF-8'); ?></span>
                </div>
                <div class="profile-row">
                    <span class="profile-label">Nombre</span>
                    <span class="profile-value"><?php echo htmlspecialchars((string)$userName, ENT_QUOTES, 'UTF-8'); ?></span>
                </div>
                <div class="profile-row">
                    <span class="profile-label">Apellido</span>
                    <span class="profile-value"><?php echo htmlspecialchars((string)$userLastName, ENT_QUOTES, 'UTF-8'); ?></span>
                </div>
                <div class="profile-row">
                    <span class="profile-label">Télefono</span>
                    <span class="profile-value"><?php echo htmlspecialchars((string)$userPhone, ENT_QUOTES, 'UTF-8'); ?></span>
                </div>
                <div class="profile-row">
                    <span class="profile-label">Correo electrónico</span>
                    <span class="profile-value"><?php echo htmlspecialchars((string)$userEmail, ENT_QUOTES, 'UTF-8'); ?></span>
                </div>
                <div class="profile-row">
                    <span class="profile-label">Miembro desde</span>
                    <span class="profile-value"><?php echo htmlspecialchars((string)$formattedDate, ENT_QUOTES, 'UTF-8'); ?></span>
                </div>
                <div class="profile-row">
                    <span class="profile-label">Productos en carrito</span>
                    <span class="profile-value"><?php echo (int)$cartCount; ?></span>
                </div>
            </div>

            <div class="profile-actions">
                <a class="profile-btn-primary" href="index.php">Explorar productos</a>
                <a class="profile-btn-secondary" href="index.php?cart='true'">Ver carrito (<?php echo (int)$cartCount; ?>)</a>
                <a class="profile-btn-primary" href="index.php?purchased='true'">Productos comprados</a>
                <a class="profile-btn-danger" href="model/close_session.php">Cerrar sesión</a>
            </div>
        </div>
    </div>
</section>