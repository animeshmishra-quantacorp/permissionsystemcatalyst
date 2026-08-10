<?php
/**
 * Helper Functions
 */

/**
 * Generate a random token
 * @param int $length
 * @return string
 */
function generateToken($length = TOKEN_LENGTH) {
    $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $token = '';
    $max = strlen($characters) - 1;
    
    for ($i = 0; $i < $length; $i++) {
        $token .= $characters[random_int(0, $max)];
    }
    
    return $token;
}

/**
 * Generate a secure random string
 * @param int $length
 * @return string
 */
function generateSecureToken($length = SESSION_TOKEN_LENGTH) {
    return bin2hex(random_bytes($length / 2));
}

/**
 * Hash a password
 * @param string $password
 * @return string
 */
function hashPassword($password) {
    return password_hash($password, HASH_ALGO, ['cost' => HASH_COST]);
}

/**
 * Verify a password
 * @param string $password
 * @param string $hash
 * @return bool
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Sanitize input data
 * @param string $data
 * @return string
 */
function sanitize($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Redirect to a URL
 * @param string $url
 */
function redirect($url) {
    header("Location: {$url}");
    exit;
}

/**
 * Get the current URL
 * @return string
 */
function currentUrl() {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || 
                 (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443)) 
                 ? "https://" : "http://";
    return $protocol . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
}

/**
 * Format currency
 * @param float $amount
 * @param string $currency
 * @return string
 */
function formatCurrency($amount, $currency = 'USD') {
    $currencies = [
        'USD' => ['$ ', 2],
        'EUR' => ['€ ', 2],
        'GBP' => ['£ ', 2],
        'INR' => ['₹', 2],
        'AUD' => ['A$ ', 2],
        'CAD' => ['C$ ', 2],
        'JPY' => ['¥', 0],
    ];
    
    $symbol = $currencies[$currency][0] ?? '$ ';
    $decimals = $currencies[$currency][1] ?? 2;
    
    return $symbol . number_format($amount, $decimals);
}

/**
 * Format date
 * @param string $date
 * @param string $format
 * @return string
 */
function formatDate($date, $format = 'M d, Y') {
    return date($format, strtotime($date));
}

/**
 * Format datetime
 * @param string $datetime
 * @param string $format
 * @return string
 */
function formatDatetime($datetime, $format = 'M d, Y h:i A') {
    return date($format, strtotime($datetime));
}

/**
 * Get time ago
 * @param string $datetime
 * @return string
 */
function timeAgo($datetime) {
    $timestamp = strtotime($datetime);
    $diff = time() - $timestamp;
    
    if ($diff < 60) {
        return $diff . ' seconds ago';
    } elseif ($diff < 3600) {
        return floor($diff / 60) . ' minutes ago';
    } elseif ($diff < 86400) {
        return floor($diff / 3600) . ' hours ago';
    } elseif ($diff < 604800) {
        return floor($diff / 86400) . ' days ago';
    } else {
        return formatDate($datetime);
    }
}

/**
 * Generate QR code URL for a store
 * @param int $storeId
 * @param string|null $tableNumber
 * @return string
 */
function generateQRUrl($storeId, $tableNumber = null) {
    $url = APP_URL . '/customer/order/' . $storeId;
    if ($tableNumber) {
        $url .= '?table=' . urlencode($tableNumber);
    }
    return $url;
}

/**
 * Calculate order totals
 * @param array $items
 * @param float $taxRate
 * @param float $serviceChargeRate
 * @param float $tipAmount
 * @return array
 */
function calculateOrderTotals($items, $taxRate, $serviceChargeRate = 0, $tipAmount = 0) {
    $subtotal = 0;
    
    foreach ($items as $item) {
        $itemTotal = $item['price'] * $item['quantity'];
        if (!empty($item['complementary_discount'])) {
            $itemTotal -= ($itemTotal * $item['complementary_discount'] / 100);
        }
        $subtotal += $itemTotal;
    }
    
    $tax = ($subtotal * $taxRate) / 100;
    $serviceCharge = ($subtotal * $serviceChargeRate) / 100;
    $total = $subtotal + $tax + $serviceCharge + $tipAmount;
    
    return [
        'subtotal' => $subtotal,
        'tax' => $tax,
        'service_charge' => $serviceCharge,
        'tip' => $tipAmount,
        'total' => $total
    ];
}

/**
 * Get dietary icons for a food item
 * @param array $foodItem
 * @return array
 */
function getDietaryIcons($foodItem) {
    $icons = [];
    
    if (!empty($foodItem['is_veg'])) {
        $icons[] = ['type' => 'veg', 'label' => 'Vegetarian', 'icon' => '🌱'];
    }
    if (!empty($foodItem['is_non_veg'])) {
        $icons[] = ['type' => 'non_veg', 'label' => 'Non-Vegetarian', 'icon' => '🍖'];
    }
    if (!empty($foodItem['has_chicken'])) {
        $icons[] = ['type' => 'chicken', 'label' => 'Contains Chicken', 'icon' => '🍗'];
    }
    if (!empty($foodItem['has_beef'])) {
        $icons[] = ['type' => 'beef', 'label' => 'Contains Beef', 'icon' => '🥩'];
    }
    if (!empty($foodItem['has_egg'])) {
        $icons[] = ['type' => 'egg', 'label' => 'Contains Egg', 'icon' => '🥚'];
    }
    
    $spicyLevels = [
        'none' => ['label' => 'Not Spicy', 'icon' => '🌶️'],
        'mild' => ['label' => 'Mild', 'icon' => '🌶️'],
        'medium' => ['label' => 'Medium', 'icon' => '🌶️🌶️'],
        'hot' => ['label' => 'Hot', 'icon' => '🌶️🌶️🌶️'],
        'extra_hot' => ['label' => 'Extra Hot', 'icon' => '🌶️🌶️🌶️🌶️']
    ];
    
    if (!empty($foodItem['spicy_level']) && $foodItem['spicy_level'] !== 'none') {
        $spicy = $spicyLevels[$foodItem['spicy_level']];
        $icons[] = ['type' => 'spicy', 'label' => $spicy['label'], 'icon' => $spicy['icon']];
    }
    
    return $icons;
}

/**
 * Log activity
 * @param string $userType
 * @param int|null $userId
 * @param string $action
 * @param string|null $description
 */
function logActivity($userType, $userId, $action, $description = null) {
    global $db;
    
    try {
        $sql = "INSERT INTO activity_logs (user_type, user_id, action, description, ip_address, user_agent) 
                VALUES (:user_type, :user_id, :action, :description, :ip_address, :user_agent)";
        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':user_type' => $userType,
            ':user_id' => $userId,
            ':action' => $action,
            ':description' => $description,
            ':ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            ':user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null
        ]);
    } catch (Exception $e) {
        error_log("Activity logging failed: " . $e->getMessage());
    }
}

/**
 * Check if food item is currently available based on time
 * @param string $availableFrom
 * @param string $availableUntil
 * @return bool
 */
function isFoodAvailableNow($availableFrom, $availableUntil) {
    $now = date('H:i:s');
    return ($now >= $availableFrom && $now <= $availableUntil);
}

/**
 * Slugify a string
 * @param string $string
 * @return string
 */
function slugify($string) {
    $string = strtolower(trim($string));
    $string = preg_replace('/[^a-z0-9-]/', '-', $string);
    $string = preg_replace('/-+/', '-', $string);
    return trim($string, '-');
}

/**
 * Get file extension from mime type
 * @param string $mimeType
 * @return string|null
 */
function getExtensionFromMimeType($mimeType) {
    $map = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp'
    ];
    return $map[$mimeType] ?? null;
}

/**
 * Upload a file
 * @param array $file $_FILES['file']
 * @param string $destination Destination directory
 * @return array ['success' => bool, 'path' => string|null, 'error' => string|null]
 */
function uploadFile($file, $destination) {
    if (!isset($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'path' => null, 'error' => 'File upload failed'];
    }
    
    if ($file['size'] > MAX_UPLOAD_SIZE) {
        return ['success' => false, 'path' => null, 'error' => 'File size exceeds limit'];
    }
    
    if (!in_array($file['type'], ALLOWED_IMAGE_TYPES)) {
        return ['success' => false, 'path' => null, 'error' => 'Invalid file type'];
    }
    
    $extension = getExtensionFromMimeType($file['type']);
    $filename = uniqid() . '.' . $extension;
    $fullPath = $destination . '/' . $filename;
    
    if (!move_uploaded_file($file['tmp_name'], $fullPath)) {
        return ['success' => false, 'path' => null, 'error' => 'Failed to move uploaded file'];
    }
    
    return ['success' => true, 'path' => $fullPath, 'error' => null];
}
