# Troubleshooting Guide

This guide will help you resolve common issues with the Feathered Friends Bird Sanctuary website.

## Database Connection Issues

### 1. Check if MySQL is Running

**Windows (using Services):**
1. Press `Win + R`, type `services.msc` and press Enter
2. Look for "MySQL" or "MariaDB" service
3. If it's not running, right-click and select "Start"

**Using Command Line:**
```cmd
# Check if MySQL service is running
net start | findstr -i mysql

# Start MySQL service (if you have admin rights)
net start mysql
```

### 2. Verify Database Credentials

Check the file `config/db.php` for correct credentials:
```php
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'ayushiuserdata');
```

Common configurations to try:
- Host: `localhost` or `127.0.0.1`
- Port: `3306` (default MySQL port)
- Username: `root`
- Password: (empty for XAMPP/WAMP default installations)

### 3. Create Database Manually

If the automated setup doesn't work, create the database manually:

1. Open phpMyAdmin or MySQL command line
2. Run these SQL commands:
```sql
-- Create database
CREATE DATABASE IF NOT EXISTS ayushiuserdata;

-- Use database
USE ayushiuserdata;

-- Create table
CREATE TABLE IF NOT EXISTS userinfodata (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user VARCHAR(50) NOT NULL,
    Email VARCHAR(50) NOT NULL,
    Mobile VARCHAR(15),
    message TEXT,
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### 4. Test Database Connection

Visit `http://localhost:8000/admin/db_test.php` to run automated connection tests.

## Form Submission Issues

### 1. Check PHP Error Logs

Enable error reporting in `userinfo.php`:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

### 2. Verify File Permissions

Ensure the web server has write permissions to:
- The project directory
- Any log files

### 3. Check Form Field Names

Ensure form field names in `index.php` match those expected in `userinfo.php`:
- `name` (required)
- `email` (required)
- `mobile` (optional)
- `message` (optional)

## Server Issues

### 1. PHP Development Server

To start the PHP built-in server:
```powershell
cd 'c:\Users\hp\OneDrive\Desktop\phpproject\phpproject'
php -S localhost:8000
```

### 2. Using XAMPP/WAMP

1. Copy the project folder to:
   - XAMPP: `C:\xampp\htdocs\phpproject\`
   - WAMP: `C:\wamp64\www\phpproject\`

2. Start Apache and MySQL services
3. Access at `http://localhost/phpproject/`

## Common Error Messages and Solutions

### "Database connection failed"
- Ensure MySQL service is running
- Check credentials in `config/db.php`
- Verify firewall settings aren't blocking MySQL

### "Access denied for user"
- Check username and password in `config/db.php`
- Reset MySQL root password if needed

### "Unknown database"
- Run `setup_database.php` to create the database
- Or create it manually using the SQL commands above

### "404 Not Found"
- Ensure files are in the correct directory
- Check web server document root settings

## Advanced Troubleshooting

### 1. Enable Detailed Logging

Add this to the top of `userinfo.php`:
```php
// Enable error logging
ini_set('log_errors', 1);
ini_set('error_log', 'php_errors.log');
```

### 2. Check PHP Configuration

Create a file `info.php` with:
```php
<?php phpinfo(); ?>
```
Place it in your project directory and access it via browser to check PHP configuration.

### 3. Test MySQL Connection via Command Line

```cmd
mysql -u root -p
```
Enter password when prompted (empty for default XAMPP/WAMP installations).

## Contact for Help

If you continue to experience issues:

1. Check the error logs in your web server
2. Take screenshots of error messages
3. Note the exact steps you took before the error occurred
4. Contact your system administrator or web hosting provider

## Additional Resources

- [MySQL Documentation](https://dev.mysql.com/doc/)
- [PHP Manual](https://www.php.net/manual/en/)
- [XAMPP Support](https://www.apachefriends.org/support.html)
- [WAMP Support](http://www.wampserver.com/en/#support)