# PHELE AGENCY - Real Estate Property Finder

A PHP web-based application for browsing, searching, and booking real estate properties. Features user registration, login, property listings with images, and booking functionality.

## Description

PHELE AGENCY is a comprehensive real estate platform that allows users to browse available properties, view detailed information including multiple images (house, hall, kitchen, bathroom), and interact with the platform through registration and login. The application provides a user-friendly interface for both regular users and administrators to manage property listings, messages, and bookings.

## Features

- **Property Listings**: Browse properties with detailed information (bedrooms, bathrooms, size, location)
- **User Authentication**: Registration and login system with password hashing
- **Property Search**: Search properties by location, type, and city
- **Image Gallery**: Multiple images per property (main, hall, kitchen, bathroom)
- **Booking System**: Users can book properties and view confirmations
- **Contact Form**: Send messages to property owners
- **Admin Panel**: Manage bookings and messages
- **Bond Calculator**: Calculate property bonds
- **Chatbot**: Integrated booking assistant (BookBot)
- **Responsive Design**: Mobile-friendly interface

## Tech Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL (phpMyAdmin for management)
- **Frontend**: HTML5, CSS3, JavaScript
- **Libraries**: 
  - Font Awesome for icons
  - PHPMailer for email functionality
- **Server**: Apache (XAMPP recommended)

## Installation

### Prerequisites
- XAMPP (or similar Apache/MySQL/PHP stack)
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web browser

### Step 1: Install XAMPP
1. Download XAMPP from [https://www.apachefriends.org](https://www.apachefriends.org)
2. Install and launch XAMPP Control Panel
3. Start Apache and MySQL modules

### Step 2: Clone the Repository
```bash
git clone https://github.com/marcoasensio11/PROPERTY-FINDER-WEB-BASED-APP.git
cd PROPERTY-FINDER-WEB-BASED-APP
```

### Step 3: Move Files to Server Directory
Copy all files to your XAMPP `htdocs` directory:
```bash
# Windows
xcopy /E /I . C:\xampp\htdocs\designnew

# Linux/Mac
cp -r . /opt/lampp/htdocs/designnew
```

### Step 4: Create Database
1. Open browser and go to `http://localhost/phpmyadmin`
2. Click "New" to create a new database
3. Name it `infsdb`
4. Click "Create"

### Step 5: Import Database Tables
1. Select the `infsdb` database
2. Click the "SQL" tab
3. Copy and paste the SQL code from `setup.txt` (lines 23-73)
4. Click "Go" to execute

The database will be populated with:
- **Listings table**: 6 sample properties (houses, flats, apartments)
- **Users table**: 3 sample users (passwords are hashed)

### Step 6: Configure Database Connection
The `config.php` file is already configured for local development:
```php
$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'infsdb';
```

### Step 7: Access the Application
Open your browser and navigate to:
```
http://localhost/designnew/
```

## Usage

### For Users
1. **Browse Properties**: View all available properties on the home page
2. **Search**: Use search functionality to filter by location, type, or city
3. **Register**: Create an account to access booking features
4. **Login**: Sign in with your credentials
5. **Book Properties**: Submit booking requests for properties
6. **Contact**: Send messages through the contact form

### For Administrators
1. Navigate to admin pages:
   - `admin_bookings.php` - Manage property bookings
   - `admin_messages.php` - View contact messages

### Sample Users
You can test the login with these existing users:
- Email: `Eddie@gmail.com` | Password: (use registration to create new account)
- Email: `Edward2@gmail.com` | Password: (use registration to create new account)

Note: Passwords are hashed. Please register a new account for testing.

## Project Structure

```
designnew/
│
├── index.php              # Entry point (redirects to home)
├── home.php               # Homepage with property listings
├── login.php              # User login
├── register.php           # User registration
├── logout.php             # Logout functionality
├── listings.php           # Property listings page
├── search.php             # Property search
├── view_property.php      # Detailed property view
├── contact.php            # Contact form
├── about.php              # About page
├── bond_calculator.php    # Bond calculation tool
├── bookBot.php            # Chatbot interface
├── config.php             # Database configuration
│
├── admin_bookings.php     # Admin: Manage bookings
├── admin_messages.php     # Admin: View messages
│
├── css/
│   ├── style.css          # Main stylesheet
│   └── styles.css         # Additional styles
│
├── js/
│   ├── script.js          # Main JavaScript
│   └── chatbot.js         # Chatbot functionality
│
├── images/                # Property images
│   ├── house-img-*.webp
│   ├── hall-img-*.webp
│   ├── kitchen-img-*.webp
│   └── bathroom-img-*.webp
│
├── bookBot/               # Chatbot components
│   ├── bookbot.js
│   ├── sendEmail.php
│   └── style.css
│
├── PHPMailer-master/      # Email library
│
├── setup.txt              # Database setup instructions
├── README.md              # This file
└── .gitignore            # Git ignore file
```

## Database Schema

### Listings Table
- `id` - Primary key
- `name` - Property name
- `type` - Property type (House, Flat, Apartment)
- `sale_type` - Sale or Rent
- `location` - Full address
- `bedrooms` - Number of bedrooms
- `bathrooms` - Number of bathrooms
- `size` - Property size (sqft)
- `image` - Main image path
- `hall_image` - Hall image path
- `kitchen_image` - Kitchen image path
- `bathroom_image` - Bathroom image path
- `total_images` - Total image count
- `city` - City location

### Users Table
- `user_id` - Primary key
- `name` - User's full name
- `email` - Email (unique)
- `password` - Hashed password
- `created_at` - Registration timestamp
- `updated_at` - Last update timestamp

## Deployment

### Local Development
Already configured for `localhost` with default XAMPP settings.

### Production Deployment
For hosting on services like InfinityFree, 000webhost, or Heroku:

1. Update `config.php` with production database credentials
2. Upload all files to server via FTP or File Manager
3. Import database using hosting provider's phpMyAdmin
4. Ensure file permissions are correct (644 for files, 755 for folders)
5. Test all functionality

See `INFINITYFREE_DEPLOYMENT.txt` for detailed InfinityFree deployment instructions.

## Troubleshooting

### Common Issues

**Database Connection Failed**
- Verify MySQL is running in XAMPP
- Check credentials in `config.php`
- Ensure database `infsdb` exists

**Images Not Loading**
- Check `images/` folder exists
- Verify image paths in database match actual files
- Ensure proper file permissions

**Registration Not Working**
- Verify `users` table exists
- Check if email already registered
- Ensure passwords match

**404 Errors**
- Verify files are in correct directory (`htdocs/designnew/`)
- Check file names are correct (case-sensitive on Linux)

## Security Notes

- Passwords are hashed using PHP's `password_hash()` function
- Prepared statements prevent SQL injection
- Session management for user authentication
- Input validation on forms

## Future Enhancements

- Advanced search filters (price range, property features)
- Payment integration for bookings
- Email notifications for bookings
- User dashboard with saved properties
- Property comparison feature
- Map integration for property locations
- Multi-language support

## Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## License

This project is open source and available for educational purposes.

## Contact

Project Link: [https://github.com/marcoasensio11/PROPERTY-FINDER-WEB-BASED-APP](https://github.com/marcoasensio11/PROPERTY-FINDER-WEB-BASED-APP)

## Acknowledgments

- Font Awesome for icons
- PHPMailer for email functionality
- Sample property images from various sources
