# Truck & Vehicle Rental and Sales Website

A comprehensive PHP-based web application for renting and selling various types of vehicles including trucks, motorcycles, tractors, RVs, and more.

## Features

### User Interface
- **Responsive Design**: Works seamlessly on desktop, tablet, and mobile devices
- **Modern UI**: Clean, intuitive interface built with Bootstrap 5
- **Vehicle Search**: Advanced search with category filtering
- **Vehicle Categories**: Organized browsing by vehicle type
- **Detailed Vehicle Pages**: Comprehensive information with multiple images
- **User Reviews**: Customer rating and review system
- **User Accounts**: Registration, login, and profile management

### Vehicle Management
- **Multiple Categories**: Trucks, Motorcycles, Tractors, RVs, and Other Vehicles
- **Rental System**: Date-based rental booking with availability checking
- **Purchase System**: Direct vehicle purchase inquiries
- **Vehicle Status Tracking**: Available, Rented, Sold, Maintenance
- **Multiple Images**: Support for multiple vehicle images per listing
- **Pricing**: Separate rental and purchase pricing

### Admin Panel
- **Secure Admin Login**: Role-based access control
- **Dashboard**: Overview with statistics and recent activities
- **Vehicle Management**: Add, edit, delete vehicles
- **Category Management**: Manage vehicle categories
- **User Management**: View and manage user accounts
- **Order Management**: Track rentals and purchases
- **Review Management**: Moderate customer reviews

### Technical Features
- **PHP Backend**: Robust server-side logic
- **MySQL Database**: Efficient data storage and retrieval
- **Security**: Input validation, password hashing, SQL injection prevention
- **Session Management**: Secure user authentication
- **Error Handling**: Comprehensive error reporting and user feedback
- **SEO Friendly**: Clean URLs and proper meta tags

## Technology Stack

- **Frontend**: HTML5, CSS3, JavaScript, Bootstrap 5, Font Awesome
- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Server**: Apache/Nginx with PHP support
- **Requirements**: PHP extensions (mysqli, session, hash)

## Installation

### Prerequisites
- Web server (Apache, Nginx, etc.)
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web browser with JavaScript enabled

### Setup Instructions

1. **Download and Extract**
   ```bash
   # Extract the project files to your web server directory
   # For XAMPP: C:/xampp/htdocs/truck-site/
   # For other servers: /var/www/truck-site/
   ```

2. **Database Configuration**
   - Create a MySQL database (or use the auto-creation feature)
   - Update database credentials in `config.php` if needed:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_USERNAME', 'root');
     define('DB_PASSWORD', '');
     define('DB_NAME', 'truck_rental');
     ```

3. **Database Setup**
   - Run the database setup script by visiting:
     ```
     http://localhost/truck-site/database_setup.php
     ```
   - This will create all necessary tables and insert default data

4. **Insert Sample Data (Optional)**
   - To populate the database with sample vehicles and users:
   ```
   http://localhost/truck-site/sample_data.php
   ```

5. **Configure Base URL**
   - Update the base URL in `config.php` if needed:
     ```php
     define('BASE_URL', 'http://localhost/truck-site/');
     ```

6. **File Permissions**
   - Ensure the web server has write permissions for the database and uploaded files

## Usage

### Accessing the Website

1. **Frontend**: Visit `http://localhost/truck-site/`
2. **Admin Panel**: Visit `http://localhost/truck-site/admin/dashboard.php`

### Default Admin Account
- **Username**: `admin`
- **Password**: `admin123`

### Sample User Accounts
After running the sample data script, you can use these accounts:
- **john_doe** / password123
- **jane_smith** / password123  
- **bob_wilson** / password123

### Key Features Usage

#### Browsing Vehicles
- Use the search bar on the homepage
- Browse by categories from the navigation menu
- Use advanced filters on the vehicles page
- Click on any vehicle to view detailed information

#### User Registration and Login
- Click "Register" to create a new account
- Click "Login" to access your account
- Logged-in users can:
  - Submit rental requests
  - Submit purchase inquiries
  - Write vehicle reviews
  - View their rental and purchase history

#### Admin Functions
- **Dashboard**: View site statistics and recent activities
- **Vehicle Management**: Add, edit, or remove vehicles
- **User Management**: View and manage user accounts
- **Order Management**: Track rental and purchase requests
- **Review Management**: Moderate customer reviews

## File Structure

```
truck-site/
├── admin/                          # Admin panel files
│   ├── dashboard.php               # Admin dashboard
│   ├── vehicles.php                # Vehicle management
│   ├── categories.php              # Category management
│   ├── users.php                   # User management
│   ├── rentals.php                 # Rental management
│   ├── purchases.php               # Purchase management
│   └── reviews.php                 # Review management
├── assets/                         # Static assets
│   ├── css/
│   │   └── style.css              # Main stylesheet
│   ├── js/
│   │   └── script.js              # JavaScript files
│   └── images/                    # Image files (to be added)
├── includes/                       # PHP includes
│   ├── header.php                 # Site header
│   ├── footer.php                 # Site footer
│   └── functions.php              # Utility functions
├── config.php                      # Configuration file
├── database_setup.php              # Database initialization
├── sample_data.php                 # Sample data insertion
├── index.php                       # Homepage
├── vehicles.php                    # Vehicle listing
├── vehicle-details.php             # Vehicle details
├── search.php                      # Search results
├── login.php                       # User login
├── register.php                    # User registration
├── logout.php                      # User logout
├── my-rentals.php                  # User rental history
├── my-purchases.php                # User purchase history
└── profile.php                     # User profile
```

## Database Schema

### Main Tables
- **users**: User account information
- **categories**: Vehicle categories
- **vehicles**: Vehicle listings
- **vehicle_images**: Multiple images per vehicle
- **rentals**: Rental transactions
- **purchases**: Purchase transactions
- **reviews**: Customer reviews
- **user_tokens**: Remember me functionality

### Key Relationships
- Users can have multiple rentals and purchases
- Vehicles belong to categories
- Vehicles can have multiple images and reviews
- Rentals and purchases link users and vehicles

## Security Features

- **Input Validation**: All user inputs are sanitized and validated
- **Password Hashing**: Uses PHP's password_hash() function
- **SQL Injection Prevention**: Prepared statements for all database queries
- **Session Security**: Secure session management with proper timeout
- **CSRF Protection**: Form tokens for sensitive operations
- **XSS Prevention**: Output escaping for all user-generated content

## Customization

### Styling
- Modify `assets/css/style.css` for custom styling
- The CSS uses CSS variables for easy theme customization
- Bootstrap classes can be customized or overridden

### Functionality
- Add new features by modifying `includes/functions.php`
- Create new admin pages in the `admin/` directory
- Extend the database schema as needed

### Configuration
- All main configuration is in `config.php`
- Database credentials, base URLs, and other settings can be modified

## Troubleshooting

### Common Issues

1. **Database Connection Errors**
   - Check database credentials in `config.php`
   - Ensure MySQL server is running
   - Verify database name and permissions

2. **Page Not Found Errors**
   - Ensure .htaccess is properly configured (if using pretty URLs)
   - Check file permissions
   - Verify base URL configuration

3. **Session Issues**
   - Check PHP session configuration
   - Ensure proper directory permissions for session storage
   - Clear browser cookies and cache

4. **Image Upload Issues**
   - Check file upload permissions
   - Verify GD library is installed for image processing
   - Ensure upload directory exists and is writable

### Error Reporting
- For development, error reporting is enabled in `config.php`
- Check server error logs for detailed error information
- Use browser developer tools for JavaScript debugging

## Support

For support and questions:
1. Check this README documentation
2. Review the code comments for additional context
3. Test the website functionality using the provided sample data
4. Check browser console for JavaScript errors

## Future Enhancements

Potential improvements for future versions:
- Payment gateway integration
- Email notification system
- Advanced booking calendar
- Vehicle comparison tool
- Mobile app integration
- Multi-language support
- Advanced reporting and analytics
- API for third-party integrations

## License

This project is provided as-is for educational and development purposes.

---

**Note**: This is a demonstration project. For production use, additional security measures, testing, and optimization should be implemented.
