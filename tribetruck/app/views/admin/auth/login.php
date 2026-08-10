<?php
/**
 * Admin Login View
 */
ob_start();
?>

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h1>🚚 TribeTruck Admin</h1>
            <p>Sign in to your admin account</p>
        </div>
        
        <?php if (!empty($error)): ?>
        <div class="alert alert-error">
            <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>
        
        <form method="POST" action="<?= APP_URL ?>/admin/authenticate" class="auth-form">
            <div class="form-group">
                <label for="username">Username or Email</label>
                <input type="text" id="username" name="username" required autofocus 
                       placeholder="Enter username or email"
                       value="<?= $_POST['username'] ?? '' ?>">
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required 
                       placeholder="Enter password">
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">
                Sign In
            </button>
        </form>
        
        <div class="auth-footer">
            <p><small>Default credentials: admin / admin123</small></p>
            <p><small><a href="<?= APP_URL ?>/">← Back to Home</a></small></p>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once APP_PATH . '/views/layouts/admin.php';
?>
