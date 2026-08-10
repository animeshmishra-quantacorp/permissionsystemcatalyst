<?php
/**
 * Admin Model
 */

class Admin extends Model {
    protected $table = 'admins';
    
    /**
     * Find admin by username or email
     * @param string $identifier
     * @return array|null
     */
    public function findByIdentifier($identifier) {
        $sql = "SELECT * FROM {$this->table} WHERE (username = :identifier OR email = :identifier) LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':identifier' => $identifier]);
        return $stmt->fetch() ?: null;
    }
    
    /**
     * Validate admin credentials
     * @param string $username
     * @param string $password
     * @return array|null
     */
    public function validateCredentials($username, $password) {
        $admin = $this->findByIdentifier($username);
        
        if ($admin && verifyPassword($password, $admin['password_hash'])) {
            // Update last login
            $this->update(
                ['last_login' => date('Y-m-d H:i:s')],
                'id = :id',
                [':id' => $admin['id']]
            );
            
            return $admin;
        }
        
        return null;
    }
    
    /**
     * Create new admin
     * @param array $data
     * @return int
     */
    public function create($data) {
        $data['password_hash'] = hashPassword($data['password']);
        unset($data['password']);
        
        return $this->insert($data);
    }
    
    /**
     * Get all stores for an admin
     * @param int $adminId
     * @return array
     */
    public function getStores($adminId) {
        $sql = "SELECT s.*, c.code as currency_code, c.symbol as currency_symbol
                FROM stores s
                LEFT JOIN currencies c ON s.currency_id = c.id
                WHERE s.admin_id = :admin_id
                ORDER BY s.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':admin_id' => $adminId]);
        return $stmt->fetchAll();
    }
}
