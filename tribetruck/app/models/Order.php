<?php
/**
 * Order Model
 */

class Order extends Model {
    protected $table = 'customer_orders';
    
    /**
     * Create new order with token
     * @param array $data
     * @return int
     */
    public function create($data) {
        // Generate unique token
        $token = generateToken(TOKEN_LENGTH);
        while ($this->findBy('order_token', $token)) {
            $token = generateToken(TOKEN_LENGTH);
        }
        
        $data['order_token'] = $token;
        
        return $this->insert($data);
    }
    
    /**
     * Get order by token
     * @param string $token
     * @return array|null
     */
    public function findByToken($token) {
        return $this->findBy('order_token', $token);
    }
    
    /**
     * Get order with items and store info
     * @param int $id
     * @return array|null
     */
    public function getWithDetails($id) {
        $sql = "SELECT o.*, s.store_name, s.currency_id, c.code as currency_code, c.symbol as currency_symbol,
                       su.full_name as staff_name
                FROM {$this->table} o
                JOIN stores s ON o.store_id = s.id
                LEFT JOIN currencies c ON s.currency_id = c.id
                LEFT JOIN store_users su ON o.staff_user_id = su.id
                WHERE o.id = :id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }
    
    /**
     * Get order items
     * @param int $orderId
     * @return array
     */
    public function getOrderItems($orderId) {
        $sql = "SELECT oi.*, fi.item_name, fi.image_path, fi.is_veg, fi.is_non_veg,
                       fi.has_chicken, fi.has_beef, fi.has_egg, fi.spicy_level
                FROM order_items oi
                JOIN food_items fi ON oi.food_item_id = fi.id
                WHERE oi.order_id = :order_id
                ORDER BY oi.id ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':order_id' => $orderId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get orders by store
     * @param int $storeId
     * @param string|null $status
     * @return array
     */
    public function getByStore($storeId, $status = null) {
        $where = 'store_id = :store_id';
        $params = [':store_id' => $storeId];
        
        if ($status) {
            $where .= ' AND order_status = :status';
            $params[':status'] = $status;
        }
        
        $sql = "SELECT * FROM {$this->table} WHERE {$where} ORDER BY created_at DESC";
        return $this->query($sql, $params);
    }
    
    /**
     * Get today's orders for a store
     * @param int $storeId
     * @return array
     */
    public function getTodayOrders($storeId) {
        $today = date('Y-m-d');
        $sql = "SELECT * FROM {$this->table}
                WHERE store_id = :store_id
                AND DATE(created_at) = :today
                ORDER BY created_at DESC";
        
        return $this->query($sql, [
            ':store_id' => $storeId,
            ':today' => $today
        ]);
    }
    
    /**
     * Update order status
     * @param int $orderId
     * @param string $status
     * @return int
     */
    public function updateStatus($orderId, $status) {
        $data = ['order_status' => $status];
        
        // Set timestamp based on status
        switch ($status) {
            case 'confirmed':
                $data['confirmed_at'] = date('Y-m-d H:i:s');
                break;
            case 'preparing':
                $data['prepared_at'] = date('Y-m-d H:i:s');
                break;
            case 'ready':
            case 'completed':
                $data['completed_at'] = date('Y-m-d H:i:s');
                break;
            case 'cancelled':
                $data['cancelled_at'] = date('Y-m-d H:i:s');
                break;
        }
        
        return $this->update($data, 'id = :id', [':id' => $orderId]);
    }
    
    /**
     * Add order item
     * @param array $data
     * @return int
     */
    public function addItem($data) {
        $sql = "INSERT INTO order_items (order_id, food_item_id, quantity, unit_price, 
                    special_instructions, is_complementary, complementary_discount, item_total)
                VALUES (:order_id, :food_item_id, :quantity, :unit_price,
                        :special_instructions, :is_complementary, :complementary_discount, :item_total)";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($data);
        
        return (int)$this->db->lastInsertId();
    }
    
    /**
     * Get pending orders count for a store
     * @param int $storeId
     * @return int
     */
    public function getPendingCount($storeId) {
        return $this->count("store_id = :store_id AND order_status IN ('pending', 'confirmed', 'preparing')", [
            ':store_id' => $storeId
        ]);
    }
    
    /**
     * Get orders by status
     * @param int $storeId
     * @param array $statuses
     * @return array
     */
    public function getByStatuses($storeId, $statuses) {
        $placeholders = implode(',', array_fill(0, count($statuses), '?'));
        $sql = "SELECT * FROM {$this->table}
                WHERE store_id = ? AND order_status IN ($placeholders)
                ORDER BY created_at DESC";
        
        $params = array_merge([$storeId], $statuses);
        return $this->query($sql, $params);
    }
}
