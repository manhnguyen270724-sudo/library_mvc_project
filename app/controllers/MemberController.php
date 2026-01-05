<?php
/**
 * Member Controller
 */

class MemberController extends Controller {
    
    public function index() {
        if (!$this->isAdmin()) {
            $this->redirect(APP_URL);
        }

        $memberModel = new Member();
        $status = isset($_GET['status']) ? $_GET['status'] : '';

        if ($status) {
            $members = $memberModel->where('status', $status);
        } else {
            $members = $memberModel->getAllWithUsers();
        }

        $data = [
            'members' => $members,
            'status' => $status,
            'active_count' => $memberModel->countByStatus('active'),
            'suspended_count' => $memberModel->countByStatus('suspended')
        ];

        $this->render('members/index', $data);
    }

    public function show($id) {
        $memberModel = new Member();
        $member = $memberModel->getMemberWithUser($id);

        if (!$member) {
            http_response_code(404);
            die('Thành viên không tìm thấy');
        }

        $transactionModel = new Transaction();
        $transactions = $transactionModel->getMemberTransactions($id);

        $data = [
            'member' => $member,
            'transactions' => $transactions
        ];

        $this->render('members/show', $data);
    }

    public function create() {
        if (!$this->isAdmin()) {
            $this->redirect(APP_URL);
        }

        $data = [];
        $this->render('members/create', $data);
    }

    public function edit($id) {
        if (!$this->isAdmin()) {
            $this->redirect(APP_URL);
        }

        $memberModel = new Member();
        $member = $memberModel->getMemberWithUser($id);

        if (!$member) {
            http_response_code(404);
            die('Thành viên không tìm thấy');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'phone' => trim($_POST['phone'] ?? ''),
                'address' => trim($_POST['address'] ?? ''),
                'status' => $_POST['status'] ?? 'active'
            ];

            if ($memberModel->update($id, $data)) {
                // Update user info
                $userModel = new User();
                $userData = [
                    'full_name' => trim($_POST['full_name'] ?? ''),
                    'email' => trim($_POST['email'] ?? '')
                ];
                $userModel->update($member['user_id'], $userData);

                $this->setFlash('Cập nhật thành viên thành công!', 'success');
                $this->redirect(APP_URL . '/members/' . $id);
            } else {
                $this->setFlash('Lỗi cập nhật thành viên!', 'danger');
            }
        }

        $data = ['member' => $member];
        $this->render('members/edit', $data);
    }

    public function updateStatus($id) {
        if (!$this->isAdmin()) {
            http_response_code(403);
            die('Không có quyền truy cập');
        }

        $status = $_POST['status'] ?? 'active';
        $memberModel = new Member();

        if ($memberModel->updateStatus($id, $status)) {
            echo json_encode(['success' => true]);
        } else {
            http_response_code(400);
            echo json_encode(['success' => false]);
        }
    }
}
