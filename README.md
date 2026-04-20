# Resort Booking System

A modern resort booking website with authentication, booking management, and review system.

## Features

- **Responsive Design**: Works on all devices
- **User Authentication**: Login and registration system
- **Booking Management**: Reserve cottages and rooms
- **Review System**: User reviews with star ratings
- **Modern UI**: Beautiful gradient design with smooth animations

## Installation

### Prerequisites
- XAMPP or similar web server with PHP and MySQL
- Web browser

### Setup Instructions

1. **Place the files in your web server directory**
   ```
   Copy all files to: C:\xampp\htdocs\restorts\
   ```

2. **Start your web server**
   - Start Apache and MySQL from XAMPP control panel

3. **Set up the database**
   - Open your browser and go to: `http://localhost/restorts/setup_database.php`
   - This will create the database and required tables

4. **Access the website**
   - Go to: `http://localhost/restorts/`

## File Structure

```
restorts/
├── index.html              # Main landing page
├── login.php              # Login page
├── signup.php             # Registration page
├── process_login.php      # Login processing
├── process_signup.php     # Registration processing
├── setup_database.php     # Database setup script
├── css/
│   └── style.css          # Main stylesheet
├── js/
│   └── script.js          # JavaScript functionality
├── images/                # Image assets (add your own)
└── README.md              # This file
```

## Database Tables

- **users**: User accounts and authentication
- **bookings**: Booking records
- **reviews**: User reviews and ratings
- **cottages**: Cottage information
- **rooms**: Room information

## Usage

1. **Register a new account**: Click "Login/Signup" then "Sign up"
2. **Login**: Use your registered credentials
3. **Browse facilities**: View cottages, pools, and rooms
4. **Leave reviews**: Rate your experience

## Customization

### Adding Images
Place your resort images in the `images/` folder:
- `hero-bg.jpg` for the main hero background
- `resort1.jpg`, `resort2.jpg`, `resort3.jpg` for the facade gallery
- `cottage1.jpg`, `cottage2.jpg`, `cottage3.jpg` for cottages
- `room1.jpg`, `room2.jpg`, `room3.jpg` for rooms

### Modifying Colors
Edit the CSS variables in `css/style.css`:
```css
.header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}
```

### Adding New Features
- Edit `index.html` for new sections
- Update `css/style.css` for styling
- Add functionality in `js/script.js`

## Security Features

- Password hashing with PHP's `password_hash()`
- SQL injection prevention with prepared statements
- Session-based authentication
- Input validation and sanitization

## Browser Compatibility

- Chrome/Chromium (recommended)
- Firefox
- Safari
- Edge

## Support

For issues and questions:
1. Check the XAMPP logs for server errors
2. Ensure MySQL is running
3. Verify file permissions
4. Check browser console for JavaScript errors

## License

This project is open source and available under the MIT License.
