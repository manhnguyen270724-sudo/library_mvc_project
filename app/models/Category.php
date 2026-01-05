<?php
/**
 * Category Model
 */

class Category extends Model {
    protected $table = 'categories';

    /**
     * Get categories with book count
     */
    public function getAllWithBookCount() {
        $query = $this->db->query("
            SELECT c.*, COUNT(b.id) as book_count 
            FROM {$this->table} c
            LEFT JOIN books b ON c.id = b.category_id
            GROUP BY c.id
            ORDER BY c.name
        ");
        return $query->fetchAll();
    }

    /**
     * Get category with all books
     */
    public function getCategoryWithBooks($id) {
        $query = $this->db->prepare("
            SELECT c.*, b.* 
            FROM {$this->table} c
            LEFT JOIN books b ON c.id = b.category_id
            WHERE c.id = ?
        ");
        $query->execute([$id]);
        return $query->fetchAll();
    }

    /**
     * Search categories
     */
    public function search($keyword) {
        $query = $this->db->prepare("
            SELECT * FROM {$this->table}
            WHERE name LIKE ? OR description LIKE ?
            ORDER BY name
        ");
        $pattern = '%' . $keyword . '%';
        $query->execute([$pattern, $pattern]);
        return $query->fetchAll();
    }
}
