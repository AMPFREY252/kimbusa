# KIMBUSA PHP Backend API

A comprehensive PHP backend API for Kigezi Mbarara University Students Association (KIMBUSA) designed to run on WAMP server.

## Features

- **Authentication & Authorization**: JWT-based authentication with role-based access control
- **User Management**: Complete member registration, profile management, and administration
- **Event Management**: Event creation, registration, and management system
- **Leadership Management**: Leadership positions and achievements tracking
- **Contact System**: Contact forms and newsletter subscriptions
- **Constitution Management**: Full constitution with search functionality
- **Security**: Rate limiting, input validation, and secure authentication
- **Database**: MySQL with optimized schema and relationships

## Requirements

- **PHP 7.4+** (with PDO and JSON support)
- **MySQL 5.7+** or MariaDB 10.2+
- **WAMP Server** (XAMPP, MAMP, or similar LAMP stack)
- **Apache/Nginx** web server
- **PHP Extensions**:
  - `pdo_mysql`
  - `json`
  - `mbstring`
  - `openssl`
  - `curl`
  - `fileinfo`

## Installation

### 1. WAMP Setup

1. **Install WAMP Server**
   - Download from https://www.wampserver.com/
   - Install with default settings
   - Start WAMP services

2. **Create Database**
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Create new database named `kimbusa`
   - Import `database_schema.sql`

3. **Deploy Backend Files**
   - Copy `backend-php` folder to `C:\wamp64\www\kimbusa-backend`
   - Ensure web server can write to `logs` and `uploads` folders

### 2. Configuration

1. **Update Configuration**
   - Edit `config.php` with your settings:
   ```php
   define('DB_USER', 'your_db_username');
   define('DB_PASS', 'your_db_password');
   define('EMAIL_USER', 'your_email@gmail.com');
   define('EMAIL_PASS', 'your_app_password');
   define('JWT_SECRET', 'your_unique_secret_key');
   ```

2. **Set Permissions**
   - Make sure `logs/` and `uploads/` are writable
   - Set appropriate file permissions

### 3. Test Installation

1. **Access API**
   - Open browser: `http://localhost/kimbusa-backend/api/health`
   - Should return: `{"success":true,"message":"KIMBUSA Backend API is running"}`

2. **Test Registration**
   ```bash
   curl -X POST http://localhost/kimbusa-backend/api/auth/register \
     -H "Content-Type: application/json" \
     -d '{"firstName":"John","lastName":"Doe","email":"john@example.com","phone":"+256123456789","studentId":"STD001","course":"Software Engineering","yearOfStudy":2,"district":"Kampala","password":"password123"}'
   ```

## API Endpoints

### Authentication (`/api/auth`)
- `POST /register` - Register new user
- `POST /login` - User login
- `GET /me` - Get current user (protected)
- `PUT /profile` - Update user profile (protected)
- `POST /logout` - User logout (protected)

### Members (`/api/members`)
- `GET /` - Get all members (executive/admin only)
- `GET /stats` - Get member statistics (executive/admin only)

### Events (`/api/events`)
- `GET /` - Get all events
- `GET /upcoming` - Get upcoming events
- `GET /{id}` - Get single event
- `POST /` - Create event (executive/admin only)
- `POST /{id}/register` - Register for event (protected)
- `DELETE /{id}/unregister` - Unregister from event (protected)

### Leadership (`/api/leadership`)
- `GET /` - Get all leaders
- `GET /current` - Get current leadership team

### Contact (`/api/contact`)
- `POST /` - Send contact form message
- `POST /newsletter` - Subscribe to newsletter
- `GET /info` - Get contact information

### Constitution (`/api/constitution`)
- `GET /` - Get full constitution
- `GET /chapters` - Get chapters list

### System
- `GET /api/health` - Health check endpoint

## Database Schema

### Users Table
```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    student_id VARCHAR(50) NOT NULL UNIQUE,
    course VARCHAR(100) NOT NULL,
    year_of_study INT NOT NULL,
    district VARCHAR(100) NOT NULL,
    membership_status ENUM('pending', 'active', 'inactive', 'expired') DEFAULT 'pending',
    role ENUM('member', 'executive', 'admin') DEFAULT 'member',
    password VARCHAR(255) NOT NULL,
    profile_picture VARCHAR(255) DEFAULT '',
    date_joined DATETIME DEFAULT CURRENT_TIMESTAMP,
    last_login DATETIME,
    is_active BOOLEAN DEFAULT TRUE
);
```

### Events Table
```sql
CREATE TABLE events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    date DATE NOT NULL,
    time VARCHAR(10) NOT NULL,
    location VARCHAR(255) NOT NULL,
    event_type ENUM('meeting', 'social', 'academic', 'cultural', 'sports', 'workshop', 'fundraiser', 'other') NOT NULL,
    status ENUM('upcoming', 'ongoing', 'completed', 'cancelled') DEFAULT 'upcoming',
    organizer_id INT NOT NULL,
    max_attendees INT DEFAULT 0,
    registration_deadline DATETIME NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
```

## Security Features

- **JWT Authentication**: Secure token-based authentication
- **Password Hashing**: Using PHP's `password_hash()`
- **Input Validation**: Comprehensive validation and sanitization
- **Rate Limiting**: Prevents API abuse
- **CORS Support**: Cross-origin requests handled
- **SQL Injection Prevention**: Using prepared statements
- **XSS Prevention**: Input sanitization and output encoding

## Sample Users

After installation, you can test with these accounts:

1. **Admin User**
   - Email: `admin@kimbusa.org`
   - Password: `admin123`
   - Role: Admin

2. **Executive User**
   - Email: `executive@kimbusa.org`
   - Password: `executive123`
   - Role: Executive

3. **Member User**
   - Email: `john@kimbusa.org`
   - Password: `member123`
   - Role: Member

## File Structure

```
backend-php/
├── config.php              # Configuration settings
├── database.php            # Database connection class
├── jwt.php                # JWT token handler
├── response.php           # API response handler
├── middleware.php         # Security middleware
├── index.php             # Main router
├── database_schema.sql    # Database setup script
├── routes/               # Route handlers
│   ├── auth.php
│   ├── members.php
│   ├── events.php
│   ├── leadership.php
│   ├── contact.php
│   └── constitution.php
├── uploads/              # File upload directory
├── logs/                 # Log files
└── README.md             # This file
```

## Development

### Error Handling
- All errors logged to `logs/error.log`
- Consistent JSON error responses
- Proper HTTP status codes

### Testing
- Use Postman or similar API testing tool
- Test all endpoints with various scenarios
- Monitor logs for debugging

### Debugging
- Enable PHP error display in development
- Check WAMP error logs
- Use browser developer tools

## Production Deployment

1. **Security Checklist**
   - Change default passwords
   - Update JWT secret
   - Configure proper database credentials
   - Set production database permissions
   - Enable HTTPS

2. **Performance**
   - Enable PHP OPcache
   - Use database indexes
   - Implement caching where appropriate
   - Monitor server resources

3. **Monitoring**
   - Set up log rotation
   - Monitor API performance
   - Track error rates
   - Set up alerts

## API Usage Examples

### Register New Member
```javascript
fetch('http://localhost/kimbusa-backend/api/auth/register', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
    },
    body: JSON.stringify({
        firstName: 'Jane',
        lastName: 'Smith',
        email: 'jane@example.com',
        phone: '+256123456789',
        studentId: 'STD002',
        course: 'Computer Science',
        yearOfStudy: 1,
        district: 'Mbarara',
        password: 'securepassword123'
    })
})
.then(response => response.json())
.then(data => console.log(data));
```

### Login
```javascript
fetch('http://localhost/kimbusa-backend/api/auth/login', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
    },
    body: JSON.stringify({
        email: 'jane@example.com',
        password: 'securepassword123'
    })
})
.then(response => response.json())
.then(data => {
    if (data.success) {
        localStorage.setItem('token', data.data.token);
    }
});
```

### Get Events
```javascript
fetch('http://localhost/kimbusa-backend/api/events', {
    headers: {
        'Authorization': 'Bearer ' + localStorage.getItem('token')
    }
})
.then(response => response.json())
.then(data => console.log(data));
```

## Support

For support and questions:
- Check the error logs in `logs/error.log`
- Review database schema in `database_schema.sql`
- Test with sample users provided
- Check WAMP server status

## License

MIT License - see LICENSE file for details

---

**KIMBUSA PHP Backend** - Empowering Kigezi Mbarara University Students Association with PHP technology solutions.
