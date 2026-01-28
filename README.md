# Library Management System

A complete, production-ready Library Management System built with PHP, MySQL, BladeOne template engine, and modern web technologies.

## 📋 Project Overview

This is a comprehensive Library Management System designed as a final academic assignment. It provides a complete solution for managing books in a library, including authentication, book CRUD operations, search functionality, and a modern, responsive user interface.

## ✨ Features

### Authentication
- Secure login system with email and password
- Session and cookie-based authentication
- Password hashing using PHP's `password_hash()`
- Protected routes with authentication middleware

### Book Management
- **View Books**: Paginated book listing with search and filters
- **Add Books**: Complete form with image upload to Cloudinary
- **Edit Books**: Update book information with pre-filled forms
- **Delete Books**: Secure deletion with confirmation
- **Search & Filter**: Search by title, author, category, and publication year

### User Interface
- **Responsive Design**: Works seamlessly on mobile, tablet, and desktop
- **Dark/Light Mode**: Theme switching with cookie persistence
- **Modern UI**: Clean, professional design with smooth animations
- **AJAX Operations**: All operations use Fetch API for seamless user experience

### Security Features
- PDO prepared statements (prevents SQL injection)
- Input validation (client-side and server-side)
- XSS prevention with `htmlspecialchars()`
- Secure session management
- Secure cookie settings

## 🛠️ Technologies Used

- **Backend**: PHP 8+
- **Template Engine**: BladeOne
- **Database**: MySQL
- **Database Access**: PDO with prepared statements
- **Frontend**: HTML5, CSS3, Pure JavaScript (no frameworks)
- **AJAX**: Fetch API
- **Image Upload**: Cloudinary PHP SDK
- **Authentication**: Sessions + Cookies

## 📁 Project Structure

```
library-management-system/
│
├── app/
│   ├── Controllers/
│   │   ├── AuthController.php      # Authentication logic
│   │   └── BookController.php      # Book CRUD operations
│   ├── Models/
│   │   ├── User.php                # User model
│   │   └── Book.php                # Book model
│
├── config/
│   ├── db.php                      # Database configuration
│   └── cloudinary.php              # Cloudinary configuration
│
├── public/
│   ├── index.php                   # Home page (book listing)
│   ├── login.php                   # Login page
│   ├── logout.php                  # Logout handler
│   ├── books.php                   # Books API endpoint
│   ├── add-book.php                # Add book page
│   ├── edit-book.php               # Edit book page
│   └── upload.php                  # Image upload handler
│
├── templates/
│   ├── layouts/
│   │   └── main.blade.php          # Main layout template
│   ├── auth/
│   │   └── login.blade.php         # Login template
│   └── books/
│       ├── index.blade.php         # Book listing template
│       ├── add.blade.php           # Add book template
│       └── edit.blade.php          # Edit book template
│
├── assets/
│   ├── css/
│   │   └── style.css               # Main stylesheet
│   └── js/
│       ├── auth.js                 # Authentication JavaScript
│       ├── books.js                # Book management JavaScript
│       ├── theme.js                # Theme switching JavaScript
│       └── upload.js               # Image upload JavaScript
│
├── vendor/                         # Composer dependencies
├── cache/                          # BladeOne cache directory
├── composer.json                   # Composer configuration
└── README.md                       # This file
```

## 🚀 Setup Instructions

### Prerequisites
- PHP 8.0 or higher
- MySQL 5.7 or higher
- Composer
- XAMPP (or similar local server)
- Cloudinary account (for image uploads)

### Step 1: Clone/Download the Project

Place the project in your XAMPP htdocs directory:
```
/Applications/XAMPP/xamppfiles/htdocs/library_management_system/
```

### Step 2: Database Setup

1. Start XAMPP and ensure MySQL is running
2. Open phpMyAdmin (http://localhost/phpmyadmin)
3. Create a new database named `library_management_system`
4. Run the following SQL to create the tables:

```sql
-- Users table (already exists as per requirements)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone_number VARCHAR(10),
    address VARCHAR(100),
    profile_image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Books table (already exists as per requirements)
CREATE TABLE IF NOT EXISTS books (
    book_id INT AUTO_INCREMENT PRIMARY KEY,
    isbn VARCHAR(20) UNIQUE NOT NULL,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    publisher VARCHAR(255),
    category VARCHAR(100),
    language VARCHAR(50),
    publication_year YEAR,
    edition VARCHAR(50),
    pages INT,
    description TEXT,
    cover_image VARCHAR(255),
    total_copies INT NOT NULL,
    available_copies INT NOT NULL,
    shelf_location VARCHAR(50),
    status ENUM('available', 'unavailable') DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### Step 3: Install Dependencies

**Note:** All configuration values (database and Cloudinary credentials) are hardcoded in the config files. No `.env` file is needed.

Open terminal in the project root and run:

```bash
composer install
```

This will install:
- BladeOne template engine
- Cloudinary PHP SDK

Create a `cache` directory in the project root for BladeOne:

```bash
mkdir cache
chmod 755 cache
```

### Step 5: Create a Test User

Insert a test user into the database (password will be hashed):

```sql
INSERT INTO users (email, password) VALUES 
('admin@library.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
-- Default password: password
```

**Note**: The password above is a hash for "password". You can create your own user with:

```php
// In a temporary PHP file
$password = password_hash('your_password', PASSWORD_DEFAULT);
echo $password;
// Then insert into database
```

### Step 6: Access the Application

1. Start XAMPP Apache server
2. Navigate to: `http://localhost/library_management_system/public/login.php`

## 🔐 Login Credentials

**Default Test User:**
- Email: `admin@library.com`
- Password: `password`

**Note**: Create your own user account by inserting into the database with a hashed password.

## 📝 Usage Guide

### Login
1. Navigate to the login page
2. Enter your email and password
3. Click "Login"
4. You'll be redirected to the home page (book listing)

### View Books
- The home page displays all books in a grid layout
- Use the search box to filter by title
- Use filter inputs to search by author, category, or year
- Click "Clear" to reset all filters
- Use pagination controls to navigate through pages

### Add Book
1. Click "Add New Book" button
2. Fill in the required fields (marked with *)
3. Upload a cover image (optional) - drag & drop or click to select
4. Click "Add Book" to save
5. You'll be redirected to the book listing

### Edit Book
1. Click "Edit" button on any book card
2. Modify the fields as needed
3. Optionally update the cover image
4. Click "Update Book" to save changes

### Delete Book
1. Click "Delete" button on any book card
2. Confirm the deletion in the popup
3. The book will be removed from the database

### Theme Switching
- Click the theme toggle button (🌙/☀️) in the navigation bar
- Your preference is saved in cookies and persists across sessions

## 🔒 Security Features

1. **SQL Injection Prevention**: All database queries use PDO prepared statements
2. **XSS Prevention**: All output is escaped using `htmlspecialchars()`
3. **Input Validation**: Both client-side and server-side validation
4. **Secure Sessions**: Proper session management with secure cookies
5. **Password Security**: Passwords are hashed using `password_hash()`

## 🎨 Customization

### Changing Colors
Edit CSS variables in `assets/css/style.css`:

```css
:root {
    --primary-color: #007bff;
    /* Change to your preferred color */
}
```

### Modifying Pagination
Edit the `perPage` variable in `assets/js/books.js`:

```javascript
let perPage = 12; // Change to desired items per page
```

## 🐛 Troubleshooting

### Database Connection Error
- Ensure MySQL is running in XAMPP
- Check database credentials in `config/db.php` (hardcoded values)
- Verify database name exists in phpMyAdmin

### Composer Install Fails
- Ensure PHP 8.0+ is installed
- Check if `composer` is in your PATH
- Try: `php composer.phar install`

### Images Not Uploading
- Verify Cloudinary credentials in `config/cloudinary.php` (hardcoded values)
- Check internet connection (Cloudinary requires internet)
- Ensure `upload.php` has proper permissions

### Blade Templates Not Rendering
- Ensure `cache` directory exists and is writable
- Check file permissions: `chmod 755 cache`
- Clear cache directory and try again

## 📄 License

This project is created for academic purposes.

## 👨‍💻 Developer Notes

- All code follows PSR-4 autoloading standards
- Code is well-commented for educational purposes
- Follows industry best practices for security
- Responsive design tested on multiple devices
- AJAX operations provide seamless user experience
- **Configuration:** All credentials (database and Cloudinary) are hardcoded in config files - no `.env` file required

## 🔄 Future Enhancements

Potential features for future development:
- User registration
- Book borrowing/returning system
- Advanced search with multiple criteria
- Book categories management
- Reports and analytics
- Email notifications
- Multi-language support

---

**Developed with ❤️ for Academic Excellence**
