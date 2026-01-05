<?php
/**
 * User Model
 */

class User extends Model {
    protected $table = 'users';

    /**
     * Create new user
     */
    public function register($data) {
        $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        return $this->insert($data);
    }

    /**
     * Authenticate user
     */
    public function login($username, $password) {
        $user = $this->first('username', $username);
        
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        
        return false;
    }

    /**
     * Find user by email
     */
    public function findByEmail($email) {
        return $this->first('email', $email);
    }

    /**
     * Find user by username
     */
    public function findByUsername($username) {
        return $this->first('username', $username);
    }

    /**
     * Check if username exists
     */
    public function usernameExists($username) {
        return $this->findByUsername($username) !== false;
    }

    /**
     * Check if email exists
     */
    public function emailExists($email) {
        return $this->findByEmail($email) !== false;
    }

    /**
     * Update user profile
     */
    public function updateProfile($id, $data) {
        unset($data['password']); // Don't update password here
        return $this->update($id, $data);
    }

    /**
     * Change password
     */
    public function changePassword($id, $newPassword) {
        $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
        return $this->update($id, ['password' => $hashedPassword]);
    }
}
