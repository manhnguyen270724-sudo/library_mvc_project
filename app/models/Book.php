<?php
/**
 * Book Model
 */

class Book extends Model {
    protected $table = 'books';

    /**
     * Get book with category details
     */
    public function getBookWithCategory($id) {
        $query = $this->db->prepare("
            SELECT b.*, c.name as category_name 
            FROM {$this->table} b
            LEFT JOIN categories c ON b.category_id = c.id
            WHERE b.id = ?
        ");
        $query->execute([$id]);
        return $query->fetch();
    }

    /**
     * Get all books with category
     */
    public function getAllWithCategory() {
        $query = $this->db->query("
            SELECT b.*, c.name as category_name 
            FROM {$this->table} b
            LEFT JOIN categories c ON b.category_id = c.id
            ORDER BY b.title
        ");
        return $query->fetchAll();
    }

    /**
     * Get books by category
     */
    public function getByCategory($categoryId) {
        return $this->where('category_id', $categoryId);
    }

    /**
     * Get available books
     */
    public function getAvailableBooks() {
        $query = $this->db->query("
            SELECT * FROM {$this->table}
            WHERE available > 0
            ORDER BY title
        ");
        return $query->fetchAll();
    }

    /**
     * Search books
     */
    public function search($keyword) {
        $query = $this->db->prepare("
            SELECT b.*, c.name as category_name 
            FROM {$this->table} b
            LEFT JOIN categories c ON b.category_id = c.id
            WHERE b.title LIKE ? 
               OR b.author LIKE ? 
               OR b.isbn LIKE ?
               OR b.description LIKE ?
            ORDER BY b.title
        ");
        $pattern = '%' . $keyword . '%';
        $query->execute([$pattern, $pattern, $pattern, $pattern]);
        return $query->fetchAll();
    }

    /**
     * Find book by ISBN
     */
    public function findByISBN($isbn) {
        return $this->first('isbn', $isbn);
    }

    /**
     * Update book availability
     */
    public function updateAvailability($id, $available) {
        return $this->update($id, ['available' => $available]);
    }

    /**
     * Get books by author
     */
    public function getByAuthor($author) {
        return $this->where('author', 'LIKE', '%' . $author . '%');
    }

    /**
     * Count available books
     */
    public function countAvailable() {
        $query = $this->db->query("SELECT COUNT(*) as count FROM {$this->table} WHERE available > 0");
        $result = $query->fetch();
        return $result['count'] ?? 0;
    }
}
