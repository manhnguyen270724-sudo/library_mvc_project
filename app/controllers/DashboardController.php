<?php
/**
 * Dashboard Controller
 */

class DashboardController extends Controller {
    
    public function index() {
        if (!$this->isAdmin()) {
            $this->redirect(APP_URL);
        }

        $bookModel = new Book();
        $memberModel = new Member();
        $transactionModel = new Transaction();

        $data = [
            'total_books' => $bookModel->count(),
            'available_books' => $bookModel->countAvailable(),
            'total_members' => $memberModel->count(),
            'active_members' => $memberModel->countByStatus('active'),
            'total_borrowing' => count($transactionModel->getBorrowedBooks()),
            'overdue_count' => $transactionModel->countOverdue(),
            'total_fines' => $transactionModel->getTotalFines(),
            'recent_transactions' => array_slice($transactionModel->getAllWithDetails(), 0, 10),
            'overdue_books' => $transactionModel->getOverdueBooks()
        ];

        $this->render('dashboard/index', $data);
    }
}
