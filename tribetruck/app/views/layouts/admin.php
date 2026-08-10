<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'TribeTruck' ?></title>
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/admin.css">
    <meta name="theme-color" content="#2563eb">
</head>
<body class="admin-body">
    <?php if ($this->isAdminLoggedIn()): ?>
    <nav class="admin-navbar">
        <div class="navbar-brand">
            <a href="<?= APP_URL ?>/admin/dashboard">🚚 TribeTruck Admin</a>
        </div>
        <div class="navbar-menu">
            <a href="<?= APP_URL ?>/admin/dashboard" class="<?= isset($currentPage) && $currentPage == 'dashboard' ? 'active' : '' ?>">Dashboard</a>
            <a href="<?= APP_URL ?>/admin/stores" class="<?= isset($currentPage) && $currentPage == 'stores' ? 'active' : '' ?>">Stores</a>
            <a href="<?= APP_URL ?>/admin/stores/register" class="<?= isset($currentPage) && $currentPage == 'register' ? 'active' : '' ?>">Register Store</a>
        </div>
        <div class="navbar-end">
            <span class="user-info">👤 <?= $_SESSION['admin_username'] ?? 'Admin' ?></span>
            <a href="<?= APP_URL ?>/admin/logout" class="btn-logout">Logout</a>
        </div>
    </nav>
    <?php endif; ?>
    
    <main class="admin-main">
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
    
    <script src="<?= APP_URL ?>/assets/js/admin.js"></script>
</body>
</html>
