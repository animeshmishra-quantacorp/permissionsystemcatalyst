<?php
/**
 * FoodCategory Model
 */

class FoodCategory extends Model {
    protected $table = 'food_categories';
    
    /**
     * Get all categories for a store
     * @param int $storeId
     * @param bool $activeOnly
     * @return array
     */
    public function getByStore($storeId, $activeOnly = false) {
        $where = 'store_id = :store_id';
        if ($activeOnly) {
            $where .= ' AND is_active = 1';
        }
        
        return $this->all($where . ' ORDER BY display_order ASC, category_name ASC', [
            ':store_id' => $storeId
        ]);
    }
    
    /**
     * Create new category
     * @param array $data
     * @return int
     */
    public function create($data) {
        $data['category_slug'] = slugify($data['category_name']);
        
        // Ensure unique slug within store
        $counter = 1;
        $originalSlug = $data['category_slug'];
        while ($this->findBySlug($data['store_id'], $data['category_slug'])) {
            $data['category_slug'] = $originalSlug . '-' . $counter;
            $counter++;
        }
        
        return $this->insert($data);
    }
    
    /**
     * Find category by slug within store
     * @param int $storeId
     * @param string $slug
     * @return array|null
     */
    public function findBySlug($storeId, $slug) {
        $sql = "SELECT * FROM {$this->table} WHERE store_id = :store_id AND category_slug = :slug LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':store_id' => $storeId,
            ':slug' => $slug
        ]);
        return $stmt->fetch() ?: null;
    }
    
    /**
     * Update category
     * @param int $id
     * @param array $data
     * @return int
     */
    public function updateCategory($id, $data) {
        if (isset($data['category_name'])) {
            $data['category_slug'] = slugify($data['category_name']);
        }
        
        return $this->update($data, 'id = :id', [':id' => $id]);
    }
    
    /**
     * Get category with item count
     * @param int $storeId
     * @return array
     */
    public function getWithItemCount($storeId) {
        $sql = "SELECT fc.*, COUNT(fi.id) as item_count
                FROM {$this->table} fc
                LEFT JOIN food_items fi ON fc.id = fi.category_id AND fi.is_available = 1
                WHERE fc.store_id = :store_id
                GROUP BY fc.id
                ORDER BY fc.display_order ASC, fc.category_name ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':store_id' => $storeId]);
        return $stmt->fetchAll();
    }
}
