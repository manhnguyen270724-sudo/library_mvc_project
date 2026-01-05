<?php
/**
 * Transaction Model
 */

class Transaction extends Model {
    protected $table = 'transactions';

    /**
     * Get transaction with book and member details
     */
    public function getTransactionDetails($id) {
        $query = $this->db->prepare("
            SELECT t.*, 
                   m.member_code, m.phone,
                   u.full_name, u.email,
                   b.title, b.author, b.isbn
            FROM {$this->table} t
            JOIN members m ON t.member_id = m.id
            JOIN users u ON m.user_id = u.id
            JOIN books b ON t.book_id = b.id
            WHERE t.id = ?
        ");
        $query->execute([$id]);
        return $query->fetch();
    }

    /**
     * Get all transactions with details
     */
    public function getAllWithDetails() {
        $query = $this->db->query("
            SELECT t.*, 
                   m.member_code, m.phone,
                   u.full_name, u.email,
                   b.title, b.author, b.isbn
            FROM {$this->table} t
            JOIN members m ON t.member_id = m.id
            JOIN users u ON m.user_id = u.id
            JOIN books b ON t.book_id = b.id
            ORDER BY t.created_at DESC
        ");
        return $query->fetchAll();
    }

    /**
     * Get member's transactions
     */
    public function getMemberTransactions($memberId) {
        $query = $this->db->prepare("
            SELECT t.*, b.title, b.author 
            FROM {$this->table} t
            JOIN books b ON t.book_id = b.id
            WHERE t.member_id = ?
            ORDER BY t.created_at DESC
        ");
        $query->execute([$memberId]);
        return $query->fetchAll();
    }

    /**
     * Get borrowed books
     */
    public function getBorrowedBooks() {
        return $this->where('status', 'borrowed');
    }

    /**
     * Get overdue books
     */
    public function getOverdueBooks() {
        $query = $this->db->query("
            SELECT t.*, b.title, b.author, m.member_code, u.full_name 
            FROM {$this->table} t
            JOIN books b ON t.book_id = b.id
            JOIN members m ON t.member_id = m.id
            JOIN users u ON m.user_id = u.id
            WHERE t.status = 'borrowed' AND t.due_date < CURDATE()
            ORDER BY t.due_date
        ");
        return $query->fetchAll();
    }

    /**
     * Return book
     */
    public function returnBook($transactionId, $fine = 0) {
        $data = [
            'return_date' => date('Y-m-d'),
            'status' => 'returned',
            'fine' => $fine
        ];
        return $this->update($transactionId, $data);
    }

    /**
     * Calculate fine for overdue book
     */
    public function calculateFine($dueDate, $finePerDay = 5000) {
        $due = new DateTime($dueDate);
        $today = new DateTime();
        
        if ($today > $due) {
            $days = $today->diff($due)->days;
            return $days * $finePerDay;
        }
        
        return 0;
    }

    /**
     * Count overdue books
     */
    public function countOverdue() {
        $query = $this->db->query("
            SELECT COUNT(*) as count FROM {$this->table}
            WHERE status = 'borrowed' AND due_date < CURDATE()
        ");
        $result = $query->fetch();
        return $result['count'] ?? 0;
    }

    /**
     * Get total fines collected
     */
    public function getTotalFines() {
        $query = $this->db->query("SELECT SUM(fine) as total FROM {$this->table}");
        $result = $query->fetch();
        return $result['total'] ?? 0;
    }
}
