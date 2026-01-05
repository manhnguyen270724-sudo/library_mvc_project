-- Tạo Database
CREATE DATABASE IF NOT EXISTS library_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE library_db;


-- Bảng Users (Tài khoản người dùng)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'member') DEFAULT 'member',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_email (email)
) ENGINE=InnoDB;


-- Bảng Members (Thông tin thành viên)
CREATE TABLE members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNIQUE NOT NULL,
    member_code VARCHAR(20) UNIQUE NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    join_date DATE NOT NULL,
    status ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_member_code (member_code)
) ENGINE=InnoDB;


-- Bảng Categories (Danh mục sách)
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) UNIQUE NOT NULL,
    description TEXT
) ENGINE=InnoDB;


-- Bảng Books (Thông tin sách)
CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    isbn VARCHAR(20) UNIQUE,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(100) NOT NULL,
    publisher VARCHAR(100),
    publication_year INT,
    category_id INT,
    quantity INT DEFAULT 1,
    available INT DEFAULT 1,
    description TEXT,
    image_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    INDEX idx_title (title),
    INDEX idx_author (author),
    INDEX idx_isbn (isbn)
) ENGINE=InnoDB;


-- Bảng Transactions (Giao dịch mượn/trả)
CREATE TABLE transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    book_id INT NOT NULL,
    borrow_date DATE NOT NULL,
    due_date DATE NOT NULL,
    return_date DATE,
    status ENUM('borrowed', 'returned', 'overdue') DEFAULT 'borrowed',
    fine DECIMAL(10,2) DEFAULT 0.00,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    INDEX idx_member (member_id),
    INDEX idx_book (book_id),
    INDEX idx_status (status)
) ENGINE=InnoDB;


-- Dữ liệu mẫu cho Categories
INSERT INTO categories (name, description) VALUES
('Công nghệ thông tin', 'Sách về lập trình, CNTT'),
('Văn học', 'Tiểu thuyết, thơ ca'),
('Khoa học', 'Vật lý, hóa học, sinh học'),
('Kinh tế', 'Quản trị, kinh doanh'),
('Lịch sử', 'Lịch sử thế giới và Việt Nam');


-- Dữ liệu mẫu cho Admin
INSERT INTO users (username, password, email, full_name, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@library.com', 'Administrator', 'admin');
-- Password: password


-- Dữ liệu mẫu cho Books
INSERT INTO books (isbn, title, author, publisher, publication_year, category_id, quantity, available, description) VALUES
('978-0-13-468599-1', 'Clean Code', 'Robert C. Martin', 'Prentice Hall', 2008, 1, 5, 5, 'A Handbook of Agile Software Craftsmanship'),
('978-0-596-52068-7', 'JavaScript: The Good Parts', 'Douglas Crockford', 'O\'Reilly Media', 2008, 1, 3, 3, 'Unearthing the Excellence in JavaScript'),
('978-0-13-235088-4', 'The Clean Coder', 'Robert C. Martin', 'Prentice Hall', 2011, 1, 4, 4, 'A Code of Conduct for Professional Programmers'),
('978-1-59327-584-6', 'Python Crash Course', 'Eric Matthes', 'No Starch Press', 2015, 1, 6, 6, 'A Hands-On, Project-Based Introduction to Programming');
