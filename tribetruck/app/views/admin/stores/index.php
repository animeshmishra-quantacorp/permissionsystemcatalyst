<?php
/**
 * Stores List View
 */
ob_start();
?>

<div class="stores-container">
    <div class="page-header">
        <h1>🏪 Manage Stores</h1>
        <a href="<?= APP_URL ?>/admin/stores/register" class="btn btn-primary">+ Add New Store</a>
    </div>
    
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Store Name</th>
                    <th>Location</th>
                    <th>Currency</th>
                    <th>Tax Rate</th>
                    <th>Status</th>
                    <th>Registered</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($stores)): ?>
                <tr>
                    <td colspan="8" style="text-align: center; padding: 40px;">
                        <p>No stores found.</p>
                        <a href="<?= APP_URL ?>/admin/stores/register" class="btn btn-primary" style="margin-top: 10px;">
                            Register First Store
                        </a>
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($stores as $store): ?>
                <tr>
                    <td>#<?= $store['id'] ?></td>
                    <td>
                        <strong><?= htmlspecialchars($store['store_name']) ?></strong>
                        <?php if (!empty($store['business_name'])): ?>
                        <br><small><?= htmlspecialchars($store['business_name']) ?></small>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?= htmlspecialchars($store['city']) ?>, 
                        <?= htmlspecialchars($store['country']) ?>
                    </td>
                    <td>
                        <span class="badge"><?= htmlspecialchars($store['currency_code'] ?? 'USD') ?></span>
                    </td>
                    <td>
                        <?= !empty($store['tax_rate']) ? $store['tax_rate'] . '%' : 'Default' ?>
                    </td>
                    <td>
                        <?php
                        $statusClass = '';
                        $statusText = '';
                        switch ($store['approval_status']) {
                            case 'approved':
                                $statusClass = $store['is_active'] ? 'status-active' : 'status-inactive';
                                $statusText = $store['is_active'] ? '✅ Active' : '⏸️ Inactive';
                                break;
                            case 'pending':
                                $statusClass = 'status-pending';
                                $statusText = '⏳ Pending';
                                break;
                            case 'rejected':
                                $statusClass = 'status-rejected';
                                $statusText = '❌ Rejected';
                                break;
                        }
                        ?>
                        <span class="status-badge <?= $statusClass ?>"><?= $statusText ?></span>
                    </td>
                    <td><?= formatDate($store['created_at']) ?></td>
                    <td class="actions">
                        <?php if ($store['approval_status'] == 'pending'): ?>
                        <a href="<?= APP_URL ?>/admin/approve-store/<?= $store['id'] ?>" 
                           class="btn btn-sm btn-success"
                           onclick="return confirm('Approve this store?')">✓</a>
                        <a href="<?= APP_URL ?>/admin/reject-store/<?= $store['id'] ?>" 
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Reject this store?')">✗</a>
                        <?php else: ?>
                        <a href="<?= APP_URL ?>/store/view/<?= $store['id'] ?>" 
                           class="btn btn-sm" target="_blank">👁️ View</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
}

.page-header h1 {
    font-size: 24px;
}

.status-badge {
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 600;
}

.status-active {
    background: #d1fae5;
    color: #065f46;
}

.status-inactive {
    background: #fef3c7;
    color: #92400e;
}

.status-pending {
    background: #dbeafe;
    color: #1e40af;
}

.status-rejected {
    background: #fee2e2;
    color: #991b1b;
}

.badge {
    padding: 2px 8px;
    background: var(--gray-100);
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
}
</style>

<?php
$content = ob_get_clean();
$currentPage = 'stores';
require_once APP_PATH . '/views/layouts/admin.php';
?>
