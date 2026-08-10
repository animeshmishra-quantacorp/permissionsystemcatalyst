<?php
/**
 * Store Registration View
 */
ob_start();
?>

<div class="form-container">
    <div class="form-header">
        <h1>➕ Register New Store</h1>
        <p>Add a new restaurant/food truck to TribeTruck platform</p>
    </div>
    
    <?php if (!empty($error)): ?>
    <div class="alert alert-error">
        <?= $error ?>
    </div>
    <?php endif; ?>
    
    <?php if (!empty($success)): ?>
    <div class="alert alert-success">
        <?= $success ?>
    </div>
    <?php endif; ?>
    
    <form method="POST" action="<?= APP_URL ?>/admin/stores/create" class="data-form" enctype="multipart/form-data">
        <div class="form-section">
            <h3>📋 Store Information</h3>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="store_name">Store Name *</label>
                    <input type="text" id="store_name" name="store_name" required 
                           value="<?= $data['store_name'] ?? '' ?>"
                           placeholder="e.g., Joe's Food Truck">
                </div>
                
                <div class="form-group">
                    <label for="business_name">Business Name (Legal)</label>
                    <input type="text" id="business_name" name="business_name" 
                           value="<?= $data['business_name'] ?? '' ?>"
                           placeholder="e.g., Joe's LLC">
                </div>
            </div>
            
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="3" 
                          placeholder="Brief description of the store"><?= $data['description'] ?? '' ?></textarea>
            </div>
        </div>
        
        <div class="form-section">
            <h3>📍 Address</h3>
            
            <div class="form-group">
                <label for="address_line1">Address Line 1 *</label>
                <input type="text" id="address_line1" name="address_line1" required 
                       value="<?= $data['address_line1'] ?? '' ?>"
                       placeholder="Street address">
            </div>
            
            <div class="form-group">
                <label for="address_line2">Address Line 2</label>
                <input type="text" id="address_line2" name="address_line2" 
                       value="<?= $data['address_line2'] ?? '' ?>"
                       placeholder="Apartment, suite, etc.">
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="city">City *</label>
                    <input type="text" id="city" name="city" required 
                           value="<?= $data['city'] ?? '' ?>">
                </div>
                
                <div class="form-group">
                    <label for="state">State/Province</label>
                    <input type="text" id="state" name="state" 
                           value="<?= $data['state'] ?? '' ?>">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="postal_code">Postal Code</label>
                    <input type="text" id="postal_code" name="postal_code" 
                           value="<?= $data['postal_code'] ?? '' ?>">
                </div>
                
                <div class="form-group">
                    <label for="country">Country *</label>
                    <input type="text" id="country" name="country" required 
                           value="<?= $data['country'] ?? '' ?>">
                </div>
            </div>
        </div>
        
        <div class="form-section">
            <h3>📞 Contact Information</h3>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" 
                           value="<?= $data['phone'] ?? '' ?>"
                           placeholder="+1 234 567 8900">
                </div>
                
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" 
                           value="<?= $data['email'] ?? '' ?>">
                </div>
            </div>
            
            <div class="form-group">
                <label for="owner_email">Owner Email (for login credentials)</label>
                <input type="email" id="owner_email" name="owner_email" 
                       value="<?= $data['owner_email'] ?? '' ?>"
                       placeholder="owner@example.com">
                <small>This email will receive the store login credentials</small>
            </div>
        </div>
        
        <div class="form-section">
            <h3>💰 Financial Settings</h3>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="currency_id">Currency *</label>
                    <select id="currency_id" name="currency_id" required>
                        <option value="">Select Currency</option>
                        <?php foreach ($currencies as $currency): ?>
                        <option value="<?= $currency['id'] ?>" 
                                <?= (isset($data['currency_id']) && $data['currency_id'] == $currency['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($currency['code']) ?> - <?= htmlspecialchars($currency['name']) ?> (<?= $currency['symbol'] ?>)
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="tax_rate">Tax Rate (%)</label>
                    <input type="number" id="tax_rate" name="tax_rate" step="0.01" min="0" max="100"
                           value="<?= $data['tax_rate'] ?? '' ?>"
                           placeholder="e.g., 8.5">
                    <small>Leave empty to use global default</small>
                </div>
            </div>
            
            <div class="form-group">
                <label for="service_charge_rate">Service Charge Rate (%)</label>
                <input type="number" id="service_charge_rate" name="service_charge_rate" step="0.01" min="0" max="100"
                       value="<?= $data['service_charge_rate'] ?? '0' ?>">
            </div>
        </div>
        
        <div class="form-actions">
            <a href="<?= APP_URL ?>/admin/stores" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">Register Store</button>
        </div>
    </form>
</div>

<?php
$content = ob_get_clean();
$currentPage = 'register';
require_once APP_PATH . '/views/layouts/admin.php';
?>
