<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?= $title ?? 'TribeTruck' ?></title>
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/store.css">
    <meta name="theme-color" content="#059669">
    <link rel="manifest" href="<?= APP_URL ?>/assets/manifest.json">
</head>
<body class="store-body">
    <?php if ($this->isStoreUserLoggedIn()): ?>
    <nav class="store-navbar">
        <div class="navbar-brand">
            <a href="<?= APP_URL ?>/store/dashboard">🚚 <?= $_SESSION['store_name'] ?? 'TribeTruck' ?></a>
        </div>
        <div class="navbar-menu">
            <a href="<?= APP_URL ?>/store/dashboard" class="<?= isset($currentPage) && $currentPage == 'dashboard' ? 'active' : '' ?>">📊 Dashboard</a>
            <a href="<?= APP_URL ?>/store/menu" class="<?= isset($currentPage) && $currentPage == 'menu' ? 'active' : '' ?>">🍔 Menu</a>
            <a href="<?= APP_URL ?>/store/orders" class="<?= isset($currentPage) && $currentPage == 'orders' ? 'active' : '' ?>">📋 Orders</a>
        </div>
        <div class="navbar-end">
            <span class="user-info">👤 <?= $_SESSION['store_user_name'] ?? 'User' ?></span>
            <a href="<?= APP_URL ?>/store/logout" class="btn-logout">Logout</a>
        </div>
    </nav>
    <?php endif; ?>
    
    <main class="store-main">
        <?php
        $flash = $this->getFlash();
        if ($flash):
        ?>
        <div class="alert alert-<?= $flash['type'] ?>">
            <?= $flash['message'] ?>
        </div>
        <?php endif; ?>
        
        <?= $content ?? '' ?>
    </main>
    
    <script src="<?= APP_URL ?>/assets/js/store.js"></script>
</body>
</html>
