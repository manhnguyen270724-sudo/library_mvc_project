# Library Management System

A comprehensive web-based library management system built with PHP MVC architecture. This system allows libraries to manage books, members, and borrowing/returning transactions efficiently.

## Features

### Member Features
- **User Registration & Login**: Secure authentication system
- **Browse Books**: Search and filter books by category, title, author
- **Borrow Books**: Borrow available books with due date management
- **View History**: Track borrowing history and current loans
- **Member Profile**: Manage personal information

### Admin Features
- **Dashboard**: Real-time statistics and analytics
- **Book Management**: Add, edit, delete books with complete information
- **Member Management**: View, edit member status and information
- **Transaction Management**: Track all borrowing and returning transactions
- **Fine Calculation**: Automatic calculation of overdue fines
- **Overdue Alerts**: Monitor overdue books and pending returns

## System Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache with mod_rewrite enabled
- Modern web browser

## Installation

### 1. Clone the Repository
```bash
git clone <repository-url>
cd library_mvc_project
```

### 2. Create Database
```bash
# Option 1: Using command line
mysql -u root -p < database/library_db.sql

# Option 2: Using phpMyAdmin
# Import the database/library_db.sql file through phpMyAdmin
```

### 3. Configure Database Connection
Edit `config/config.php` and update database credentials:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'library_db');
```

### 4. Set Up Web Server
- Copy the project to your web root (e.g., `htdocs` for XAMPP)
- Ensure Apache's `mod_rewrite` is enabled
- Update `APP_URL` in `config/config.php` if needed

### 5. Access the Application
```
http://localhost/library_mvc_project
```

## Default Credentials

**Admin Account:**
- Username: `admin`
- Password: `password`
- Email: `admin@library.com`

## Project Structure

```
library_mvc_project/
│
├── app/
│   ├── controllers/          # Application controllers
│   ├── models/              # Data models
│   ├── views/               # View files (HTML templates)
│   └── core/                # Core framework classes
│
├── public/                  # Web root directory
│   ├── css/                 # Stylesheets
│   ├── js/                  # JavaScript files
│   ├── images/              # Image assets
│   ├── .htaccess            # Apache rewrite rules
│   └── index.php            # Front controller
│
├── config/
│   └── config.php           # Configuration file
│
├── database/
│   └── library_db.sql       # Database schema and sample data
│
├── .gitignore               # Git ignore file
└── README.md                # This file
```

## Database Schema

### Tables
- **users**: User accounts and credentials
- **members**: Member information linked to users
- **categories**: Book categories
- **books**: Book inventory
- **transactions**: Borrowing and returning records

## Usage

### For Members
1. **Register**: Create a new account
2. **Login**: Access your member dashboard
3. **Browse Books**: View all available books or search by criteria
4. **Borrow**: Select a book and initiate borrowing (set days to keep)
5. **View History**: Check your borrowing history and due dates

### For Administrators
1. **Login**: Use admin credentials
2. **Dashboard**: View statistics and alerts
3. **Manage Books**: Add new books or modify existing ones
4. **Manage Members**: View members and update their status
5. **Handle Transactions**: Process borrowing and return requests
6. **Calculate Fines**: System automatically calculates fines for overdue books

## Key Features Explained

### Book Management
- Add books with ISBN, title, author, publisher, category
- Track total quantity and available copies
- Manage book descriptions and cover images

### Member Management
- Register members with automatic member code generation
- Track member status (active, inactive, suspended)
- View member borrowing history and fines

### Transaction System
- Record borrowing and returning of books
- Automatic fine calculation for late returns
- Due date management with customizable loan periods

### Fine Calculation
- Default fine: 5,000 VND per day (configurable)
- Automatic calculation based on due date
- Fine recording in transaction history

## Security Features

- Password hashing with bcrypt
- Session-based authentication
- SQL prepared statements to prevent injection
- Input validation and sanitization
- Role-based access control (Admin/Member)

## API Routes

### Public Routes
- `GET /` - Homepage
- `GET /books` - Browse all books
- `GET /books/{id}` - View book details

### Authentication Routes
- `GET /login` - Login page
- `POST /login` - Process login
- `GET /register` - Registration page
- `POST /register` - Process registration
- `GET /logout` - Logout

### Member Routes (Requires Authentication)
- `GET /books/{id}` - View book details
- `POST /transactions/borrow` - Borrow a book

### Admin Routes (Requires Admin Role)
- `GET /dashboard` - Admin dashboard
- `GET/POST /books/create` - Create new book
- `GET/POST /books/{id}/edit` - Edit book
- `GET /books/{id}/delete` - Delete book
- `GET /members` - View all members
- `GET /members/{id}` - View member details
- `GET/POST /members/{id}/edit` - Edit member
- `GET /transactions` - View all transactions
- `GET /transactions/borrow` - Borrow interface
- `GET /transactions/return` - Return interface

## Technologies Used

- **Backend**: PHP 7.4+
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, JavaScript
- **Framework**: Bootstrap 5
- **Icons**: Font Awesome 6

## Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## License

This project is licensed under the MIT License - see the LICENSE file for details.

## Support

For support and questions, please contact:
- Email: admin@library.com
- Website: http://localhost/library_mvc_project

## Changelog

### Version 1.0.0 (Initial Release)
- Complete library management system
- Book inventory management
- Member management
- Transaction tracking
- Fine calculation
- Admin dashboard

---

**Last Updated**: December 29, 2024
