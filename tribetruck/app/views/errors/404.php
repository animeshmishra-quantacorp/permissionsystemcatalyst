<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found | TribeTruck</title>
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/errors.css">
</head>
<body>
    <div class="error-container">
        <div class="error-card">
            <div class="error-code">404</div>
            <h1 class="error-title">Page Not Found</h1>
            <p class="error-message">
                Oops! The page you're looking for doesn't exist or has been moved.
            </p>
            <div class="error-actions">
                <a href="<?= APP_URL ?>" class="btn btn-primary">Go Home</a>
                <a href="javascript:history.back()" class="btn">Go Back</a>
            </div>
        </div>
    </div>
</body>
</html>
