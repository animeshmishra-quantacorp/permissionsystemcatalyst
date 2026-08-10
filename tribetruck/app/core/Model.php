<?php
/**
 * Base Model Class
 * All models extend this class
 */

class Model {
    protected $db;
    protected $table;
    
    public function __construct() {
        global $db;
        $this->db = $db;
    }
    
    /**
     * Get all records from table
     * @param string|null $where WHERE clause
     * @param array $params Parameters for prepared statement
     * @return array
     */
    public function all($where = null, $params = []) {
        $sql = "SELECT * FROM {$this->table}";
        if ($where) {
            $sql .= " WHERE {$where}";
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Find a single record by ID
     * @param int $id
     * @return array|null
     */
    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }
    
    /**
     * Find a single record by column value
     * @param string $column
     * @param mixed $value
     * @return array|null
     */
    public function findBy($column, $value) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE {$column} = ? LIMIT 1");
        $stmt->execute([$value]);
        $result = $stmt->fetch();
        return $result ?: null;
    }
    
    /**
     * Insert a new record
     * @param array $data Associative array of column => value
     * @return int Last insert ID
     */
    public function insert($data) {
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        
        $sql = "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($data);
        
        return (int)$this->db->lastInsertId();
    }
    
    /**
     * Update records
     * @param array $data Associative array of column => value
     * @param string $where WHERE clause
     * @param array $params Parameters for prepared statement
     * @return int Number of affected rows
     */
    public function update($data, $where, $params = []) {
        $set = [];
        foreach (array_keys($data) as $column) {
            $set[] = "{$column} = :{$column}";
        }
        $setString = implode(', ', $set);
        
        $sql = "UPDATE {$this->table} SET {$setString} WHERE {$where}";
        $stmt = $this->db->prepare($sql);
        
        $allParams = array_merge($data, $params);
        $stmt->execute($allParams);
        
        return $stmt->rowCount();
    }
    
    /**
     * Delete records
     * @param string $where WHERE clause
     * @param array $params Parameters for prepared statement
     * @return int Number of affected rows
     */
    public function delete($where, $params = []) {
        $sql = "DELETE FROM {$this->table} WHERE {$where}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }
    
    /**
     * Count records
     * @param string|null $where WHERE clause
     * @param array $params Parameters for prepared statement
     * @return int
     */
    public function count($where = null, $params = []) {
        $sql = "SELECT COUNT(*) as count FROM {$this->table}";
        if ($where) {
            $sql .= " WHERE {$where}";
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch();
        return (int)$result['count'];
    }
    
    /**
     * Execute custom query
     * @param string $sql
     * @param array $params
     * @return array
     */
    public function query($sql, $params = []) {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Execute custom query and get single result
     * @param string $sql
     * @param array $params
     * @return array|null
     */
    public function queryOne($sql, $params = []) {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch();
        return $result ?: null;
    }
}
