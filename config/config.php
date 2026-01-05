<?php
/**
 * Database Configuration
 * Library Management System
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'library_db');
define('DB_CHARSET', 'utf8mb4');

// App Config
define('APP_NAME', 'Library Management System');
define('APP_URL', 'http://localhost/library_mvc_project');
define('ADMIN_EMAIL', 'admin@library.com');

// Session Config
ini_set('session.cookie_lifetime', 3600);
session_start();

// Error Reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('Asia/Ho_Chi_Minh');
