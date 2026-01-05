<?php
/**
 * Auth Controller
 */

class AuthController extends Controller {
    
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            $userModel = new User();
            $user = $userModel->login($username, $password);

            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['full_name'] = $user['full_name'];

                $this->setFlash('Đăng nhập thành công!', 'success');
                
                if ($user['role'] === 'admin') {
                    $this->redirect(APP_URL . '/dashboard');
                } else {
                    $this->redirect(APP_URL . '/books');
                }
            } else {
                $this->setFlash('Tên đăng nhập hoặc mật khẩu không đúng!', 'danger');
            }
        }

        $this->render('auth/login');
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $password_confirm = $_POST['password_confirm'] ?? '';
            $full_name = trim($_POST['full_name'] ?? '');

            // Validation
            if (!$username || !$email || !$password || !$full_name) {
                $this->setFlash('Vui lòng điền đầy đủ thông tin!', 'danger');
            } elseif ($password !== $password_confirm) {
                $this->setFlash('Mật khẩu không khớp!', 'danger');
            } else {
                $userModel = new User();

                if ($userModel->usernameExists($username)) {
                    $this->setFlash('Tên đăng nhập đã tồn tại!', 'danger');
                } elseif ($userModel->emailExists($email)) {
                    $this->setFlash('Email đã được đăng ký!', 'danger');
                } else {
                    $data = [
                        'username' => $username,
                        'email' => $email,
                        'password' => $password,
                        'full_name' => $full_name
                    ];

                    if ($userModel->register($data)) {
                        // Create member record
                        $userId = $userModel->lastInsertId();
                        $memberModel = new Member();
                        $memberCode = 'MBR' . str_pad($userId, 5, '0', STR_PAD_LEFT);
                        
                        $memberData = [
                            'user_id' => $userId,
                            'member_code' => $memberCode,
                            'join_date' => date('Y-m-d'),
                            'status' => 'active'
                        ];
                        
                        $memberModel->insert($memberData);

                        $this->setFlash('Đăng ký thành công! Vui lòng đăng nhập.', 'success');
                        $this->redirect(APP_URL . '/login');
                    } else {
                        $this->setFlash('Lỗi đăng ký, vui lòng thử lại!', 'danger');
                    }
                }
            }
        }

        $this->render('auth/register');
    }

    public function logout() {
        session_destroy();
        $this->setFlash('Bạn đã đăng xuất!', 'success');
        $this->redirect(APP_URL);
    }
}
