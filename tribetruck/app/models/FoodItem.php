<?php
/**
 * FoodItem Model
 */

class FoodItem extends Model {
    protected $table = 'food_items';
    
    /**
     * Get all items for a store
     * @param int $storeId
     * @param bool $availableOnly
     * @return array
     */
    public function getByStore($storeId, $availableOnly = false) {
        $where = 'store_id = :store_id';
        if ($availableOnly) {
            $where .= " AND is_available = 1";
        }
        
        return $this->all($where, [':store_id' => $storeId]);
    }
    
    /**
     * Get items by category
     * @param int $storeId
     * @param int $categoryId
     * @param bool $availableOnly
     * @return array
     */
    public function getByCategory($storeId, $categoryId, $availableOnly = false) {
        $where = 'store_id = :store_id AND category_id = :category_id';
        if ($availableOnly) {
            $where .= " AND is_available = 1";
        }
        
        return $this->all($where, [
            ':store_id' => $storeId,
            ':category_id' => $categoryId
        ]);
    }
    
    /**
     * Get item with category info
     * @param int $id
     * @return array|null
     */
    public function getWithCategory($id) {
        $sql = "SELECT fi.*, fc.category_name, fc.category_slug
                FROM {$this->table} fi
                LEFT JOIN food_categories fc ON fi.category_id = fc.id
                WHERE fi.id = :id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }
    
    /**
     * Create new food item
     * @param array $data
     * @return int
     */
    public function create($data) {
        $data['item_slug'] = slugify($data['item_name']);
        
        // Ensure unique slug within store
        $counter = 1;
        $originalSlug = $data['item_slug'];
        while ($this->findBySlug($data['store_id'], $data['item_slug'])) {
            $data['item_slug'] = $originalSlug . '-' . $counter;
            $counter++;
        }
        
        return $this->insert($data);
    }
    
    /**
     * Find item by slug within store
     * @param int $storeId
     * @param string $slug
     * @return array|null
     */
    public function findBySlug($storeId, $slug) {
        $sql = "SELECT * FROM {$this->table} WHERE store_id = :store_id AND item_slug = :slug LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':store_id' => $storeId,
            ':slug' => $slug
        ]);
        return $stmt->fetch() ?: null;
    }
    
    /**
     * Update food item
     * @param int $id
     * @param array $data
     * @return int
     */
    public function updateItem($id, $data) {
        if (isset($data['item_name'])) {
            $data['item_slug'] = slugify($data['item_name']);
        }
        
        return $this->update($data, 'id = :id', [':id' => $id]);
    }
    
    /**
     * Get complementary foods for an item
     * @param int $foodId
     * @return array
     */
    public function getComplementaryFoods($foodId) {
        $sql = "SELECT cf.*, fi.item_name, fi.price, fi.image_path,
                       cf.discount_percentage, cf.is_mandatory
                FROM complementary_foods cf
                JOIN {$this->table} fi ON cf.complementary_food_id = fi.id
                WHERE cf.main_food_id = :food_id AND fi.is_available = 1
                ORDER BY cf.display_order ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':food_id' => $foodId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Add complementary food relationship
     * @param int $mainFoodId
     * @param int $complementaryFoodId
     * @param float $discountPercentage
     * @param bool $isMandatory
     * @return int
     */
    public function addComplementaryFood($mainFoodId, $complementaryFoodId, $discountPercentage = 0, $isMandatory = false) {
        $sql = "INSERT INTO complementary_foods (main_food_id, complementary_food_id, discount_percentage, is_mandatory)
                VALUES (:main_food_id, :complementary_food_id, :discount_percentage, :is_mandatory)";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':main_food_id' => $mainFoodId,
            ':complementary_food_id' => $complementaryFoodId,
            ':discount_percentage' => $discountPercentage,
            ':is_mandatory' => $isMandatory ? 1 : 0
        ]);
        
        return (int)$this->db->lastInsertId();
    }
    
    /**
     * Remove complementary food relationship
     * @param int $mainFoodId
     * @param int $complementaryFoodId
     * @return int
     */
    public function removeComplementaryFood($mainFoodId, $complementaryFoodId) {
        return $this->delete(
            'main_food_id = :main_food_id AND complementary_food_id = :complementary_food_id',
            [
                ':main_food_id' => $mainFoodId,
                ':complementary_food_id' => $complementaryFoodId
            ]
        );
    }
    
    /**
     * Get currently available items
     * @param int $storeId
     * @return array
     */
    public function getCurrentlyAvailable($storeId) {
        $now = date('H:i:s');
        $sql = "SELECT * FROM {$this->table} 
                WHERE store_id = :store_id 
                AND is_available = 1
                AND :now BETWEEN available_from AND available_until";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':store_id' => $storeId,
            ':now' => $now
        ]);
        return $stmt->fetchAll();
    }
    
    /**
     * Search items
     * @param int $storeId
     * @param string $query
     * @return array
     */
    public function search($storeId, $query) {
        $sql = "SELECT * FROM {$this->table}
                WHERE store_id = :store_id
                AND is_available = 1
                AND (item_name LIKE :query OR description LIKE :query)
                ORDER BY item_name ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':store_id' => $storeId,
            ':query' => '%' . $query . '%'
        ]);
        return $stmt->fetchAll();
    }
}
