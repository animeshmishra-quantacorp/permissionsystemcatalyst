<?php
/**
 * Store Model
 */

class Store extends Model {
    protected $table = 'stores';
    
    /**
     * Find store by slug
     * @param string $slug
     * @return array|null
     */
    public function findBySlug($slug) {
        return $this->findBy('store_slug', $slug);
    }
    
    /**
     * Get store with currency details
     * @param int $id
     * @return array|null
     */
    public function getWithCurrency($id) {
        $sql = "SELECT s.*, c.code as currency_code, c.symbol as currency_symbol, c.name as currency_name
                FROM {$this->table} s
                LEFT JOIN currencies c ON s.currency_id = c.id
                WHERE s.id = :id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }
    
    /**
     * Create new store
     * @param array $data
     * @return int
     */
    public function create($data) {
        $data['store_slug'] = slugify($data['store_name']);
        
        // Ensure unique slug
        $counter = 1;
        $originalSlug = $data['store_slug'];
        while ($this->findBy('store_slug', $data['store_slug'])) {
            $data['store_slug'] = $originalSlug . '-' . $counter;
            $counter++;
        }
        
        return $this->insert($data);
    }
    
    /**
     * Update store
     * @param int $id
     * @param array $data
     * @return int
     */
    public function updateStore($id, $data) {
        if (isset($data['store_name'])) {
            $data['store_slug'] = slugify($data['store_name']);
        }
        
        return $this->update($data, 'id = :id', [':id' => $id]);
    }
    
    /**
     * Get all stores with admin info
     * @return array
     */
    public function getAllWithAdmin() {
        $sql = "SELECT s.*, a.username as admin_username, a.email as admin_email,
                       c.code as currency_code, c.symbol as currency_symbol
                FROM {$this->table} s
                LEFT JOIN admins a ON s.admin_id = a.id
                LEFT JOIN currencies c ON s.currency_id = c.id
                ORDER BY s.created_at DESC";
        
        return $this->query($sql);
    }
    
    /**
     * Get pending stores
     * @return array
     */
    public function getPending() {
        return $this->all("approval_status = 'pending'");
    }
    
    /**
     * Approve store
     * @param int $id
     * @return int
     */
    public function approve($id) {
        return $this->update(
            ['approval_status' => 'approved', 'is_active' => 1],
            'id = :id',
            [':id' => $id]
        );
    }
    
    /**
     * Reject store
     * @param int $id
     * @return int
     */
    public function reject($id) {
        return $this->update(
            ['approval_status' => 'rejected', 'is_active' => 0],
            'id = :id',
            [':id' => $id]
        );
    }
    
    /**
     * Generate QR code path for store
     * @param int $storeId
     * @return string
     */
    public function generateQRCodePath($storeId) {
        return 'uploads/qr_codes/store_' . $storeId . '.png';
    }
    
    /**
     * Get active stores
     * @return array
     */
    public function getActive() {
        return $this->all("is_active = 1 AND approval_status = 'approved'");
    }
}
