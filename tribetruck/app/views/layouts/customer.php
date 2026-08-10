<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?= $title ?? 'TribeTruck' ?></title>
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/customer.css">
    <meta name="theme-color" content="#dc2626">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
</head>
<body class="customer-body">
    <header class="customer-header">
        <?php if (isset($store)): ?>
        <div class="store-branding">
            <?php if (!empty($store['logo_path'])): ?>
            <img src="<?= APP_URL ?>/<?= $store['logo_path'] ?>" alt="<?= htmlspecialchars($store['store_name']) ?>" class="store-logo">
            <?php else: ?>
            <div class="store-logo-placeholder">🚚</div>
            <?php endif; ?>
            <div class="store-info">
                <h1><?= htmlspecialchars($store['store_name']) ?></h1>
                <?php if (!empty($store['description'])): ?>
                <p class="store-description"><?= htmlspecialchars($store['description']) ?></p>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </header>
    
    <main class="customer-main">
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
    
    <footer class="customer-footer">
        <p>Powered by <strong>TribeTruck</strong></p>
    </footer>
    
    <script src="<?= APP_URL ?>/assets/js/customer.js"></script>
</body>
</html>
