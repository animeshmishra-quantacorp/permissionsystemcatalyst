<?php
/**
 * Admin Dashboard View
 */
ob_start();
?>

<div class="dashboard-container">
    <div class="dashboard-header">
        <h1>📊 Admin Dashboard</h1>
        <p>Welcome back, <?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin') ?>!</p>
    </div>
    
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">🏪</div>
            <div class="stat-info">
                <h3><?= $totalStores ?></h3>
                <p>Total Stores</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">✅</div>
            <div class="stat-info">
                <h3><?= $activeStores ?></h3>
                <p>Active Stores</p>
            </div>
        </div>
        
        <div class="stat-card stat-warning">
            <div class="stat-icon">⏳</div>
            <div class="stat-info">
                <h3><?= count($pendingStores) ?></h3>
                <p>Pending Approval</p>
            </div>
        </div>
    </div>
    
    <?php if (!empty($pendingStores)): ?>
    <div class="dashboard-section">
        <h2>⏳ Stores Pending Approval</h2>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Store Name</th>
                        <th>Location</th>
                        <th>Currency</th>
                        <th>Registered</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pendingStores as $store): ?>
                    <tr>
                        <td>
                            <strong><?= htmlspecialchars($store['store_name']) ?></strong><br>
                            <small><?= htmlspecialchars($store['business_name'] ?? '') ?></small>
                        </td>
                        <td>
                            <?= htmlspecialchars($store['city']) ?>, 
                            <?= htmlspecialchars($store['country']) ?>
                        </td>
                        <td><?= htmlspecialchars($store['currency_code'] ?? 'USD') ?></td>
                        <td><?= formatDate($store['created_at']) ?></td>
                        <td class="actions">
                            <a href="<?= APP_URL ?>/admin/approve-store/<?= $store['id'] ?>" 
                               class="btn btn-sm btn-success"
                               onclick="return confirm('Approve this store?')">✓ Approve</a>
                            <a href="<?= APP_URL ?>/admin/reject-store/<?= $store['id'] ?>" 
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Reject this store?')">✗ Reject</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>
    
    <div class="dashboard-section">
        <h2>🚀 Quick Actions</h2>
        <div class="quick-actions">
            <a href="<?= APP_URL ?>/admin/stores/register" class="action-card">
                <span class="action-icon">➕</span>
                <span>Add New Store</span>
            </a>
            <a href="<?= APP_URL ?>/admin/stores" class="action-card">
                <span class="action-icon">📋</span>
                <span>Manage Stores</span>
            </a>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
$currentPage = 'dashboard';
require_once APP_PATH . '/views/layouts/admin.php';
?>
