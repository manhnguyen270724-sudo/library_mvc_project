<?php
/**
 * Transaction Controller
 */

class TransactionController extends Controller {
    
    public function index() {
        if (!$this->isAdmin()) {
            $this->redirect(APP_URL);
        }

        $transactionModel = new Transaction();
        $status = isset($_GET['status']) ? $_GET['status'] : '';

        if ($status) {
            $transactions = $transactionModel->where('status', $status);
        } else {
            $transactions = $transactionModel->getAllWithDetails();
        }

        $data = [
            'transactions' => $transactions,
            'status' => $status,
            'overdue_count' => $transactionModel->countOverdue()
        ];

        $this->render('transactions/index', $data);
    }

    public function borrow() {
        if (!$this->isAuthenticated()) {
            $this->redirect(APP_URL . '/login');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $memberId = (int)($_POST['member_id'] ?? 0);
            $bookId = (int)($_POST['book_id'] ?? 0);
            $borrowDate = $_POST['borrow_date'] ?? date('Y-m-d');
            $daysToKeep = (int)($_POST['days_to_keep'] ?? 7);

            $memberModel = new Member();
            $bookModel = new Book();
            $transactionModel = new Transaction();

            $member = $memberModel->find($memberId);
            $book = $bookModel->find($bookId);

            if (!$member || !$book) {
                $this->setFlash('Sách hoặc thành viên không tìm thấy!', 'danger');
            } elseif ($book['available'] <= 0) {
                $this->setFlash('Sách không còn có sẵn!', 'danger');
            } else {
                $dueDate = date('Y-m-d', strtotime($borrowDate . ' + ' . $daysToKeep . ' days'));
                
                $data = [
                    'member_id' => $memberId,
                    'book_id' => $bookId,
                    'borrow_date' => $borrowDate,
                    'due_date' => $dueDate,
                    'status' => 'borrowed'
                ];

                if ($transactionModel->insert($data)) {
                    // Update book availability
                    $newAvailable = $book['available'] - 1;
                    $bookModel->updateAvailability($bookId, $newAvailable);

                    $this->setFlash('Mượn sách thành công!', 'success');
                    $this->redirect(APP_URL . '/transactions');
                } else {
                    $this->setFlash('Lỗi mượn sách, vui lòng thử lại!', 'danger');
                }
            }
        }

        $memberModel = new Member();
        $bookModel = new Book();

        $data = [
            'members' => $memberModel->getActiveMembers(),
            'books' => $bookModel->getAvailableBooks()
        ];

        $this->render('transactions/borrow', $data);
    }

    public function return() {
        if (!$this->isAdmin()) {
            $this->redirect(APP_URL);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $transactionId = (int)($_POST['transaction_id'] ?? 0);
            $transactionModel = new Transaction();
            $transaction = $transactionModel->find($transactionId);

            if (!$transaction) {
                $this->setFlash('Giao dịch không tìm thấy!', 'danger');
            } else {
                $fine = $transactionModel->calculateFine($transaction['due_date']);
                
                if ($transactionModel->returnBook($transactionId, $fine)) {
                    // Update book availability
                    $bookModel = new Book();
                    $book = $bookModel->find($transaction['book_id']);
                    $bookModel->updateAvailability($transaction['book_id'], $book['available'] + 1);

                    if ($fine > 0) {
                        $this->setFlash('Trả sách thành công! Phí quá hạn: ' . number_format($fine) . ' VND', 'warning');
                    } else {
                        $this->setFlash('Trả sách thành công!', 'success');
                    }
                    $this->redirect(APP_URL . '/transactions');
                } else {
                    $this->setFlash('Lỗi trả sách!', 'danger');
                }
            }
        }

        $transactionModel = new Transaction();
        $data = [
            'borrowed_transactions' => $transactionModel->getBorrowedBooks(),
            'overdue_transactions' => $transactionModel->getOverdueBooks()
        ];

        $this->render('transactions/return', $data);
    }
}
