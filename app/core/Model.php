<?php
/**
 * Model Base Class
 * All models should extend this class
 */

class Model {
    protected $db;
    protected $table;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Find record by ID
     */
    public function find($id) {
        $query = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $query->execute([$id]);
        return $query->fetch();
    }

    /**
     * Get all records
     */
    public function all() {
        $query = $this->db->query("SELECT * FROM {$this->table}");
        return $query->fetchAll();
    }

    /**
     * Get records with condition
     */
    public function where($column, $operator, $value = null) {
        if ($value === null) {
            $value = $operator;
            $operator = '=';
        }
        
        $query = $this->db->prepare("SELECT * FROM {$this->table} WHERE {$column} {$operator} ?");
        $query->execute([$value]);
        return $query->fetchAll();
    }

    /**
     * Get first record with condition
     */
    public function first($column, $operator, $value = null) {
        if ($value === null) {
            $value = $operator;
            $operator = '=';
        }
        
        $query = $this->db->prepare("SELECT * FROM {$this->table} WHERE {$column} {$operator} ? LIMIT 1");
        $query->execute([$value]);
        return $query->fetch();
    }

    /**
     * Insert record
     */
    public function insert($data) {
        $columns = implode(',', array_keys($data));
        $placeholders = implode(',', array_fill(0, count($data), '?'));
        
        $query = $this->db->prepare("INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})");
        return $query->execute(array_values($data));
    }

    /**
     * Update record
     */
    public function update($id, $data) {
        $setClause = implode(', ', array_map(function($key) {
            return "{$key} = ?";
        }, array_keys($data)));
        
        $values = array_values($data);
        $values[] = $id;
        
        $query = $this->db->prepare("UPDATE {$this->table} SET {$setClause} WHERE id = ?");
        return $query->execute($values);
    }

    /**
     * Delete record
     */
    public function delete($id) {
        $query = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $query->execute([$id]);
    }

    /**
     * Count records
     */
    public function count() {
        $query = $this->db->query("SELECT COUNT(*) as count FROM {$this->table}");
        $result = $query->fetch();
        return $result['count'] ?? 0;
    }

    /**
     * Get last insert ID
     */
    public function lastInsertId() {
        return $this->db->lastInsertId();
    }
}
