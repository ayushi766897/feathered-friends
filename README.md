# Feathered Friends Bird Sanctuary

A beautiful, responsive website for a bird sanctuary built with PHP, HTML, CSS, and JavaScript.

## Features

- Responsive design that works on all devices
- Modern UI with animations and transitions
- Contact form with database integration
- Gallery of beautiful bird images
- Information about different bird species
- Admin panel to view submissions
- Enhanced database connection with fallback options
- Session-based messaging system
- Comprehensive error handling and logging

## Requirements

- PHP 7.0 or higher
- MySQL database
- Web server (Apache, Nginx, etc.)

## Installation

### Method 1: Using PHP Built-in Server (Development)

1. **Start the PHP development server:**
   ```powershell
   cd 'c:\Users\hp\OneDrive\Desktop\phpproject\phpproject'
   php -S localhost:8000
   ```

2. **Set up the database:**
   - Open your browser and go to: `http://localhost:8000/setup_database.php`
   - This will create the database and table automatically

3. **Access the website:**
   - Open your browser and go to: `http://localhost:8000`

### Method 2: Using XAMPP/WAMP (Recommended for Production)

1. **Install XAMPP or WAMP:**
   - Download and install XAMPP from https://www.apachefriends.org/index.html
   - Or download and install WAMP from http://www.wampserver.com/en/

2. **Copy files to web directory:**
   - XAMPP: Copy the `phpproject` folder to `C:\xampp\htdocs\`
   - WAMP: Copy the `phpproject` folder to `C:\wamp64\www\`

3. **Start services:**
   - Start Apache and MySQL services in XAMPP/WAMP control panel

4. **Set up the database:**
   - Open your browser and go to: `http://localhost/phpproject/setup_database.php`

5. **Access the website:**
   - Open your browser and go to: `http://localhost/phpproject/`

## File Structure

```
phpproject/
├── admin/              # Admin panel files
│   ├── view_users.php  # Admin dashboard and user submissions
│   └── db_test.php     # Database connection testing
├── config/             # Configuration files
│   └── db.php          # Database configuration with fallback options
├── image/              # Bird images
├── index.php           # Main website page
├── userinfo.php        # Form processing script with enhanced error handling
├── setup_database.php  # Database setup script
├── TROUBLESHOOTING.md  # Detailed troubleshooting guide
└── README.md           # This file
```

## How It Works

1. The main page is [index.php](file:///C:/Users/hp/OneDrive/Desktop/phpproject/phpproject/index.php) which contains all the HTML, CSS, and JavaScript
2. When users submit the contact form, data is sent to [userinfo.php](file:///C:/Users/hp/OneDrive/Desktop/phpproject/phpproject/userinfo.php) for processing
3. [userinfo.php](file:///C:/Users/hp/OneDrive/Desktop/phpproject/phpproject/userinfo.php) connects to the database using multiple fallback options and stores the form data using prepared statements for security
4. After submission, users are redirected back to [index.php](file:///C:/Users/hp/OneDrive/Desktop/phpproject/phpproject/index.php) with a success or error message
5. Admins can view all submissions and dashboard statistics at `admin/view_users.php`

## Admin Panel

To access the admin panel:
- Navigate to: `http://localhost:8000/admin/view_users.php` (development)
- Or: `http://localhost/phpproject/admin/view_users.php` (XAMPP/WAMP)

Admin features include:
- Dashboard with statistics
- View all user submissions
- Database connection testing
- Quick navigation to main website

## Security Features

- Prepared statements to prevent SQL injection
- Input validation and sanitization
- XSS protection with htmlspecialchars
- Secure database connection handling with fallback options
- Session-based messaging system
- Comprehensive error logging

## Enhanced Features

- **Multiple Database Configurations**: Automatically tries different connection settings
- **Session Messages**: Better user feedback with session-based messaging
- **Detailed Error Logging**: Comprehensive error reporting for debugging
- **Database Testing Tool**: Diagnostic tool to check database connections
- **Admin Dashboard**: Enhanced admin interface with statistics
- **Troubleshooting Guide**: Detailed guide for resolving common issues

## Customization

- To change images, replace the files in the `image/` folder
- To modify content, edit [index.php](file:///C:/Users/hp/OneDrive/Desktop/phpproject/phpproject/index.php)
- To change database settings, modify `config/db.php`
- To modify form processing, edit [userinfo.php](file:///C:/Users/hp/OneDrive/Desktop/phpproject/phpproject/userinfo.php)

## Troubleshooting

If you encounter issues:

1. **Database Connection Problems**:
   - Check that MySQL service is running
   - Verify credentials in `config/db.php`
   - Run the database test at `admin/db_test.php`
   - Refer to `TROUBLESHOOTING.md` for detailed solutions

2. **Form Submission Issues**:
   - Check PHP error logs
   - Ensure file permissions are correct
   - Verify form field names match

3. **Server Issues**:
   - Use the correct PowerShell command for PHP server
   - For XAMPP/WAMP, ensure services are started
   - Check document root settings

For detailed troubleshooting steps, see [TROUBLESHOOTING.md](file:///C:/Users/hp/OneDrive/Desktop/phpproject/phpproject/TROUBLESHOOTING.md).