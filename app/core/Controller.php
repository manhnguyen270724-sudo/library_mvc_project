<?php
/**
 * Controller Base Class
 * All controllers should extend this class
 */

class Controller {
    protected $view;

    public function __construct() {
        $this->view = [];
    }

    /**
     * Render view
     */
    protected function render($view, $data = []) {
        $this->view = $data;
        extract($data);
        
        $viewPath = __DIR__ . '/../views/' . $view . '.php';
        
        if (!file_exists($viewPath)) {
            die("View not found: {$viewPath}");
        }
        
        include $viewPath;
    }

    /**
     * Redirect to URL
     */
    protected function redirect($url) {
        header("Location: {$url}");
        exit;
    }

    /**
     * Check if user is authenticated
     */
    protected function isAuthenticated() {
        return isset($_SESSION['user_id']);
    }

    /**
     * Check if user is admin
     */
    protected function isAdmin() {
        return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
    }

    /**
     * Get authenticated user
     */
    protected function getUser() {
        return $_SESSION['user_id'] ?? null;
    }

    /**
     * Set flash message
     */
    protected function setFlash($message, $type = 'success') {
        $_SESSION['flash'] = [
            'message' => $message,
            'type' => $type
        ];
    }

    /**
     * Get flash message
     */
    protected function getFlash() {
        if (isset($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $flash;
        }
        return null;
    }
}
