# Library Management System

A complete full-stack Library Management System built with PHP, MySQL, and Bootstrap 5. This system is admin-focused and allows librarians to manage books, students, and book issuance/returns efficiently.

## Features

- **Admin Authentication**: Secure login system with session management
- **Dashboard**: Real-time statistics showing total books, students, issued/returned books
- **Book Management**: Add, edit, delete, and search books
- **Student Management**: Add, delete, and view students
- **Book Issue System**: Issue books to students with return date tracking
- **Book Return System**: Mark books as returned with automatic quantity updates
- **Reports**: View issued books, returned books, and overdue books
- **Responsive Design**: Mobile-friendly UI using Bootstrap 5
- **Security**: Prepared statements for SQL injection prevention

## Technology Stack

- **Backend**: Core PHP (no frameworks)
- **Database**: MySQL
- **Frontend**: HTML, CSS, Bootstrap 5
- **Icons**: Bootstrap Icons

## Project Structure

```
dbms/
├── admin/
│   ├── login.php              # Admin login page
│   ├── logout.php             # Logout functionality
│   ├── dashboard.php          # Admin dashboard with statistics
│   ├── add_book.php           # Add new book
│   ├── manage_books.php       # View, edit, delete books
│   ├── edit_book.php          # Edit existing book
│   ├── add_student.php        # Add new student
│   ├── manage_students.php    # View and delete students
│   ├── issue_book.php         # Issue book to student
│   ├── return_book.php        # Return book
│   └── reports.php            # View reports (issued, returned, overdue)
├── assets/
│   ├── css/
│   │   └── style.css          # Custom CSS styles
│   ├── js/                    # JavaScript files (if needed)
│   └── images/                # Image files (if needed)
├── includes/
│   ├── db.php                 # Database connection
│   ├── header.php             # Reusable header with navbar and sidebar
│   └── footer.php             # Reusable footer
└── database/
    └── library.sql            # SQL database schema and sample data
```

## Database Schema

### Tables

1. **admins** - Admin user accounts
   - id, name, email, password, created_at

2. **books** - Book inventory
   - id, title, author, category, isbn, quantity, available_quantity, added_date

3. **students** - Student information
   - id, name, email, phone, created_at

4. **issued_books** - Book issuance records
   - id, book_id, student_id, issue_date, return_date, status, created_at

## Installation Instructions (XAMPP)

### Prerequisites

- XAMPP installed on your system
- Basic knowledge of running PHP applications

### Step-by-Step Setup

1. **Start XAMPP**
   - Open XAMPP Control Panel
   - Start Apache and MySQL services

2. **Place Project Files**
   - Copy the entire `dbms` folder to:
     ```
     C:\xampp\htdocs\
     ```
   - The final path should be: `C:\xampp\htdocs\dbms\`

3. **Create Database**
   - Open your browser and go to: `http://localhost/phpmyadmin/`
   - Click on "New" to create a new database
   - Or import the SQL file directly:
     - Click on "Import" tab
     - Choose the file: `C:\xampp\htdocs\dbms\database\library.sql`
     - Click "Go" to import

4. **Configure Database Connection** (if needed)
   - Open `includes/db.php`
   - Update the database credentials if different from default:
     ```php
     $host = 'localhost';
     $username = 'root';
     $password = '';
     $database = 'library_management';
     ```

5. **Access the Application**
   - Open your browser and go to:
     ```
     http://localhost/dbms/admin/login.php
     ```

6. **Login Credentials**
   - Default Admin Email: `admin@library.com`
   - Default Admin Password: `admin123`

## Usage Guide

### Dashboard
- View statistics: Total books, students, issued books, returned books, available books
- See recently issued books

### Book Management
- **Add Book**: Navigate to Books → Add New Book
- **View Books**: Navigate to Books → Manage Books
- **Edit Book**: Click the edit (pencil) icon on any book
- **Delete Book**: Click the delete (trash) icon on any book
- **Search Books**: Use the search bar to find books by title, author, category, or ISBN

### Student Management
- **Add Student**: Navigate to Students → Add New Student
- **View Students**: Navigate to Students → Manage Students
- **Delete Student**: Click the delete (trash) icon on any student (only if no books are currently issued)

### Book Issue
- Navigate to Issue Book
- Select a student from the dropdown
- Select a book from the dropdown (only available books are shown)
- Set the return date
- Click "Issue Book"
- The book's available quantity will automatically decrease

### Book Return
- Navigate to Return Book
- View all currently issued books
- Overdue books are highlighted in red
- Click "Return" to mark a book as returned
- The book's available quantity will automatically increase

### Reports
- Navigate to Reports
- View three tabs:
  - **Issued Books**: All currently issued books
  - **Returned Books**: History of returned books
  - **Overdue Books**: Books that are past their due date

## Security Features

- **Prepared Statements**: All database queries use prepared statements to prevent SQL injection
- **Session Management**: Secure session-based authentication
- **Password Hashing**: Admin passwords are hashed using PHP's password_hash()
- **Input Validation**: All user inputs are validated and sanitized
- **CSRF Protection**: Basic protection against cross-site request forgery

## Customization

### Change Admin Password
1. Access phpMyAdmin
2. Go to `library_management` database
3. Open `admins` table
4. Update the password field with a new hash:
   ```php
   password_hash('your_new_password', PASSWORD_DEFAULT)
   ```

### Modify Database Credentials
Edit `includes/db.php`:
```php
$host = 'your_host';
$username = 'your_username';
$password = 'your_password';
$database = 'your_database';
```

## Troubleshooting

### Database Connection Error
- Ensure MySQL is running in XAMPP
- Check database credentials in `includes/db.php`
- Verify the database name matches in phpMyAdmin

### Session Not Working
- Ensure cookies are enabled in your browser
- Check PHP session configuration in php.ini

### Page Not Found (404)
- Verify the project is in the correct directory: `C:\xampp\htdocs\dbms\`
- Ensure Apache is running in XAMPP

## Browser Compatibility

- Chrome (recommended)
- Firefox
- Edge
- Safari
- All modern browsers supporting ES6

## License

This project is open-source and available for educational purposes.

## Support

For issues or questions, please refer to the code comments or contact the development team.

---

**Note**: This system is designed for educational purposes and small-scale library management. For large-scale implementations, consider adding more features like user roles, fine management, email notifications, and barcode scanning.
