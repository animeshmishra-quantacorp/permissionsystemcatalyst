<?php
/**
 * StoreUser Model
 */

class StoreUser extends Model {
    protected $table = 'store_users';
    
    /**
     * Find store user by username or email
     * @param string $identifier
     * @return array|null
     */
    public function findByIdentifier($identifier) {
        $sql = "SELECT su.*, s.store_name, s.store_slug, s.currency_id, c.code as currency_code, c.symbol as currency_symbol
                FROM {$this->table} su
                JOIN stores s ON su.store_id = s.id
                LEFT JOIN currencies c ON s.currency_id = c.id
                WHERE (su.username = :identifier OR su.email = :identifier) AND su.is_active = 1
                LIMIT 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':identifier' => $identifier]);
        return $stmt->fetch() ?: null;
    }
    
    /**
     * Validate store user credentials
     * @param string $username
     * @param string $password
     * @return array|null
     */
    public function validateCredentials($username, $password) {
        $user = $this->findByIdentifier($username);
        
        if ($user && verifyPassword($password, $user['password_hash'])) {
            // Update last login
            $this->update(
                ['last_login' => date('Y-m-d H:i:s')],
                'id = :id',
                [':id' => $user['id']]
            );
            
            return $user;
        }
        
        return null;
    }
    
    /**
     * Create new store user
     * @param array $data
     * @return int
     */
    public function create($data) {
        $data['password_hash'] = hashPassword($data['password']);
        unset($data['password']);
        
        return $this->insert($data);
    }
    
    /**
     * Get all users for a store
     * @param int $storeId
     * @return array
     */
    public function getByStore($storeId) {
        return $this->all('store_id = :store_id', [':store_id' => $storeId]);
    }
    
    /**
     * Get user by ID with store info
     * @param int $id
     * @return array|null
     */
    public function getWithStore($id) {
        $sql = "SELECT su.*, s.store_name, s.store_slug
                FROM {$this->table} su
                JOIN stores s ON su.store_id = s.id
                WHERE su.id = :id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }
    
    /**
     * Check if user has permission
     * @param array $user
     * @param string $permission
     * @return bool
     */
    public function hasPermission($user, $permission) {
        // Owner and manager have all permissions by default
        if (in_array($user['role'], ['owner', 'manager'])) {
            return true;
        }
        
        // Check specific permissions
        if (!empty($user['permissions'])) {
            $permissions = json_decode($user['permissions'], true);
            return is_array($permissions) && in_array($permission, $permissions);
        }
        
        return false;
    }
    
    /**
     * Get users by role
     * @param int $storeId
     * @param string $role
     * @return array
     */
    public function getByRole($storeId, $role) {
        return $this->all('store_id = :store_id AND role = :role', [
            ':store_id' => $storeId,
            ':role' => $role
        ]);
    }
}
