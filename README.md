# MovieMax - Movie Ticketing System

A modern, feature-rich movie ticketing system built with PHP, MySQL, and Bootstrap. This system allows users to browse movies, purchase tickets, and provides comprehensive admin management capabilities.

## 🎬 Features

### For Users
- **Movie Browsing**: Browse through a collection of movies with detailed information
- **Movie Details**: View movie information including ratings, duration, and cinema locations
- **Ticket Purchasing**: Purchase tickets with different pricing tiers (Regular, Premium, VIP)
- **User Authentication**: Secure login and registration system
- **Order History**: View past ticket purchases
- **Responsive Design**: Mobile-friendly interface

### For Administrators
- **Movie Management**: Add, edit, and delete movies with poster uploads
- **Cinema Management**: Manage cinema locations and details
- **Ticket Pricing**: Set different pricing tiers for each movie
- **Order Management**: View and manage customer orders
- **User Management**: Monitor user accounts and activities
- **Blog Management**: Create and manage blog posts
- **Analytics Dashboard**: View system statistics and popular movies

## 🛠️ Technology Stack

- **Backend**: PHP 8.2
- **Database**: MySQL 8.0
- **Frontend**: HTML5, CSS3, JavaScript (jQuery)
- **UI Framework**: Bootstrap 5
- **Additional Libraries**: 
  - DataTables for data display
  - SweetAlert2 for notifications
  - Bootstrap Icons

## 📋 Requirements

- PHP 8.0 or higher
- MySQL 8.0 or higher
- Apache/Nginx web server
- GD Library (for image processing - optional)
- mod_rewrite enabled (for clean URLs)

## 🚀 Installation

### 1. Clone the Repository
```bash
git clone <repository-url>
cd MovieMax
```

### 2. Database Setup
1. Create a new MySQL database:
```sql
CREATE DATABASE moviedb;
```

2. Import the database schema:
```bash
mysql -u root -p moviedb < concertdb.sql
```

### 3. Configuration
1. Update database connection settings in `config/connection.php`:
```php
private $db_server = 'localhost';
private $db_username = 'your_username';
private $db_password = 'your_password';
private $db_name = 'moviedb';
```

2. Ensure the web server has write permissions for:
   - `view/img/movieImg/`
   - `view/img/blogs/`
   - `logs/`

### 4. Web Server Configuration
1. Point your web server document root to the project directory
2. Ensure PHP has the required extensions enabled:
   - mysqli
   - json
   - session
   - fileinfo

### 5. Create Required Directories
```bash
mkdir -p view/img/movieImg
mkdir -p view/img/blogs
mkdir -p logs
chmod 755 view/img/movieImg
chmod 755 view/img/blogs
chmod 755 logs
```

## 📁 Project Structure

```
MovieMax/
├── config/
│   ├── connection.php          # Database connection
│   └── error_handler.php       # Error handling and utilities
├── controller/
│   ├── main.php               # Main AJAX controller
│   └── class/                 # PHP classes
│       ├── classes.php        # Class autoloader
│       ├── connection.php     # Database class
│       ├── login.php          # Authentication
│       ├── signup.php         # User registration
│       ├── populateCard.php   # Movie data retrieval
│       ├── populateTable.php  # DataTables data
│       ├── populateSelect.php # Dropdown data
│       ├── insertData.php     # Data insertion
│       ├── updateManager.php  # Data updates
│       ├── deleteManager.php  # Data deletion
│       ├── buyTicket.php      # Ticket purchasing
│       ├── concertPrice.php   # Price management
│       └── adminpage.php      # Admin dashboard
├── view/
│   ├── index.php              # Homepage
│   ├── movies.php             # Movie listing
│   ├── buyTicket.php          # Ticket purchase page
│   ├── admin.php              # Admin dashboard
│   ├── adminmovies.php        # Movie management
│   ├── error.php              # Error page
│   ├── components/            # Reusable components
│   │   ├── header.php
│   │   ├── footer.php
│   │   └── adminheader.php
│   ├── img/                   # Image assets
│   │   ├── movieImg/
│   │   └── blogs/
│   └── dist/                  # CSS and JS files
├── modals/                    # Bootstrap modals
│   ├── login.php
│   ├── signup.php
│   ├── addNewMovie.php
│   └── updateMovie.php
├── includes/                  # JavaScript files
│   ├── login.inc.js
│   ├── signup.inc.js
│   ├── addNewMovie.inc.js
│   └── updateMovie.inc.js
├── logs/                      # Application logs
├── concertdb.sql              # Database schema
└── README.md
```

## 🗄️ Database Schema

### Core Tables
- **movie**: Movie information (ID, name, release date, cinema, duration, rating, description, image)
- **cinema**: Cinema locations (ID, name, location, address)
- **ticket_price**: Ticket pricing (ID, movie ID, regular, premium, VIP prices)
- **customer**: User accounts (ID, name, email, username, password)
- **customer_order**: Ticket orders (ID, customer ID, movie ID, ticket type, quantity, total price, delivery info)
- **admin**: Administrator accounts
- **blogs**: Blog posts
- **comments**: User comments
- **genre**: Movie genres
- **movie_genre**: Movie-genre relationships

## 🔧 Configuration

### Error Handling
The system includes comprehensive error handling:
- Custom error and exception handlers
- Logging to separate files for different error types
- User-friendly error messages
- Rate limiting for sensitive operations

### Security Features
- Input validation and sanitization
- SQL injection prevention with prepared statements
- CSRF protection
- Password hashing with bcrypt
- Session management
- File upload validation

## 🎯 Usage

### For Users
1. **Browse Movies**: Visit the homepage to see available movies
2. **View Details**: Click on any movie to see detailed information
3. **Purchase Tickets**: Select ticket type and quantity, then complete purchase
4. **Account Management**: Register/login to manage profile and view order history

### For Administrators
1. **Access Admin Panel**: Login with admin credentials
2. **Manage Movies**: Add, edit, or remove movies from the system
3. **Set Pricing**: Configure ticket prices for different tiers
4. **Monitor Orders**: View and manage customer ticket purchases
5. **System Analytics**: Check dashboard for system statistics

## 🐛 Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Verify database credentials in `config/connection.php`
   - Ensure MySQL service is running
   - Check database exists and is accessible

2. **Image Upload Issues**
   - Verify directory permissions (755 for directories)
   - Check file size limits in PHP configuration
   - Ensure GD library is installed (optional)

3. **AJAX Errors**
   - Check browser console for JavaScript errors
   - Verify PHP error logs in `logs/` directory
   - Ensure mod_rewrite is enabled

4. **Session Issues**
   - Check PHP session configuration
   - Verify session directory permissions
   - Clear browser cookies if needed

### Log Files
- `logs/error.log`: General application errors
- `logs/exception.log`: Unhandled exceptions
- `logs/user_actions.log`: User activity tracking
- `logs/critical.log`: Critical system errors

## 🔒 Security Considerations

1. **File Uploads**: Only image files (JPG, PNG, GIF) up to 5MB are allowed
2. **Input Validation**: All user inputs are validated and sanitized
3. **SQL Injection**: Prepared statements are used throughout
4. **XSS Prevention**: Output is properly escaped
5. **CSRF Protection**: Tokens are used for form submissions
6. **Rate Limiting**: Sensitive operations are rate-limited

## 📈 Performance Optimization

1. **Database Indexing**: Ensure proper indexes on frequently queried columns
2. **Image Optimization**: Compress uploaded images
3. **Caching**: Consider implementing Redis for session storage
4. **CDN**: Use CDN for static assets in production

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## 📄 License

This project is licensed under the MIT License - see the LICENSE file for details.

## 🆘 Support

For support and questions:
- Check the troubleshooting section
- Review the error logs
- Create an issue in the repository

## 🔄 Updates

### Version 2.0 (Current)
- Complete transformation from concert to movie ticketing system
- Enhanced error handling and logging
- Improved security features
- Better user experience with responsive design
- Comprehensive admin management tools

### Future Enhancements
- Payment gateway integration
- Email notifications
- Advanced search and filtering
- Mobile app development
- API for third-party integrations

---

**MovieMax** - Your Ultimate Movie Ticketing Solution! 🎬✨ 

