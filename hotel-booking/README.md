# Hotel Booking System

A complete hotel room booking system with user authentication and admin panel.

## Features

### Customer Features
- User Registration & Login
- Browse Available Rooms
- Book Rooms with Date Selection
- View Booking History
- Real-time Room Availability Check

### Admin Features
- Dashboard with Statistics
- Add/Edit/Delete Rooms
- View All Bookings
- Manage Room Prices
- User Management

## Installation

### 1. Requirements
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache Server with mod_rewrite enabled
- phpMyAdmin (optional, for database management)

### 2. Setup Steps

#### Step 1: Extract Files
Extract all files to your web server directory:
```
C:\xampp\htdocs\hotel-booking\  (Windows)
/var/www/html/hotel-booking/    (Linux)
```

#### Step 2: Create Database
1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Create a new database called `hotel_booking`
3. Import the SQL file: `database/database.sql`

Or run this SQL:
```sql
CREATE DATABASE hotel_booking;
USE hotel_booking;
-- Then paste all CREATE TABLE statements from database.sql
```

#### Step 3: Configure Database Connection
Edit `php/config.php` and update these values:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');          // Your MySQL username
define('DB_PASS', '');              // Your MySQL password
define('DB_NAME', 'hotel_booking');
define('BASE_URL', 'http://localhost/hotel-booking/');
```

#### Step 4: Set Permissions (Linux only)
```bash
chmod 755 -R hotel-booking/
chmod 777 -R hotel-booking/uploads/
```

#### Step 5: Access the System
Open your browser and go to:
```
http://localhost/hotel-booking/
```

### 3. Default Login Credentials

**Admin Account:**
- Email: admin@hotel.com
- Password: admin123

**Test User Account:**
- Register a new account or create one via phpMyAdmin

## Project Structure

```
hotel-booking/
├── index.php              # Homepage
├── login.php              # User login
├── register.php           # User registration
├── rooms.php              # Browse rooms
├── book.php               # Booking form
├── my-bookings.php        # User booking history
├── logout.php             # Logout handler
│
├── admin/
│   └── index.php          # Admin dashboard
│
├── css/
│   └── style.css          # Main stylesheet
│
├── js/
│   └── script.js          # JavaScript functions
│
├── php/
│   ├── config.php         # Database config
│   ├── db-connect.php     # Database connection
│   └── functions.php      # Helper functions
│
├── includes/
│   ├── header.php         # Header template
│   └── footer.php         # Footer template
│
├── images/                # Room images (optional)
│
├── uploads/               # User uploads
│   └── .htaccess          # Security
│
├── database/
│   └── database.sql       # Database schema
│
├── .htaccess              # Apache config
└── README.md              # This file
```

## Theory Implementation (For Report)

### 1. Transaction Processing
Located in `book.php` lines 45-70:
- **Atomicity**: Using `mysqli_begin_transaction()` and `mysqli_commit()`
- **Consistency**: Room availability check before booking
- **Isolation**: Transaction ensures no concurrent bookings
- **Durability**: Changes committed to database permanently

```php
mysqli_begin_transaction($conn);
try {
    // Insert booking
    // Update room status
    mysqli_commit($conn);
} catch (Exception $e) {
    mysqli_rollback($conn);
}
```

### 2. Data Resources Management
- **Users Table**: Stores customer and admin information
- **Rooms Table**: Stores room inventory (Input Data)
- **Bookings Table**: Stores transaction records (Output Data)

### 3. Database Normalization
- **1NF**: All tables have primary keys, no repeating groups
- **2NF**: No partial dependencies
- **3NF**: No transitive dependencies

### 4. Security Features
- **Password Hashing**: Using `password_hash()` and `password_verify()`
- **SQL Injection Prevention**: Using `mysqli_real_escape_string()`
- **Session Management**: Secure user authentication
- **Access Control**: Admin-only areas protected

## Usage

### For Customers:
1. Register an account
2. Login with your credentials
3. Browse available rooms
4. Click "Book Now" on desired room
5. Select check-in and check-out dates
6. Confirm booking
7. View your bookings in "My Bookings"

### For Administrators:
1. Login with admin credentials
2. Access Admin Panel from navigation
3. View statistics on dashboard
4. Add new rooms using the form
5. Edit or delete existing rooms
6. View all customer bookings

## Troubleshooting

### Database Connection Error
- Check if MySQL is running
- Verify credentials in `config.php`
- Ensure database exists

### Permission Denied
- Check file permissions (Linux)
- Ensure Apache has write access to uploads/

### Page Not Found (404)
- Check if mod_rewrite is enabled
- Verify .htaccess file exists

## Technologies Used

- **Frontend**: HTML5, CSS3, JavaScript
- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Server**: Apache 2.4+

## License

This is a mini project for educational purposes.

## Support

For issues or questions, contact your instructor or check the code comments for explanations.

