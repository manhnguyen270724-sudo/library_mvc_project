<?php
/**
 * Database Class
 * Handles database connections using PDO
 */

class Database {
    private $host;
    private $db_name;
    private $user;
    private $password;
    private $charset;
    private $pdo;
    private static $instance = null;

    public function __construct() {
        $this->host = DB_HOST;
        $this->db_name = DB_NAME;
        $this->user = DB_USER;
        $this->password = DB_PASS;
        $this->charset = DB_CHARSET;
        
        $this->connect();
    }

    /**
     * Singleton pattern - get database instance
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    /**
     * Connect to database
     */
    private function connect() {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->db_name};charset={$this->charset}";
            $this->pdo = new PDO($dsn, $this->user, $this->password);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die('Connection Error: ' . $e->getMessage());
        }
    }

    /**
     * Get PDO instance
     */
    public function getConnection() {
        return $this->pdo;
    }

    /**
     * Execute query
     */
    public function query($sql) {
        return $this->pdo->query($sql);
    }

    /**
     * Prepare statement
     */
    public function prepare($sql) {
        return $this->pdo->prepare($sql);
    }

    /**
     * Close connection
     */
    public function close() {
        $this->pdo = null;
    }
}
