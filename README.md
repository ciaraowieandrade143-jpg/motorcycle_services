# Elite Motorcycles - Professional Website

A complete, interactive motorcycle services website with HTML, CSS, JavaScript, PHP, and MySQL database integration.

## Features

✅ **5 Interactive Navigation Tabs:**
- Home - Hero section with features
- Services - 3 service offerings with pricing
- Gallery - Showcase of previous work
- About Us - Company information and statistics
- Contact - Contact form and information

✅ **3 Professional Services with Pricing:**
1. Full Maintenance Package - $150
2. Custom Build & Modification - $500+
3. Repair & Restoration - $200+

✅ **Advanced Features:**
- Responsive design (mobile, tablet, desktop)
- Smooth animations and transitions
- Modal booking system
- Database integration
- Email notifications
- Contact form with validation
- Admin notification system

## File Structure

```
project/
├── index.html              # Main HTML file
├── styles.css              # Complete CSS styling
├── script.js               # JavaScript functionality
├── config.php              # Database configuration
├── database.sql            # SQL schema and sample data
├── api/
│   ├── booking.php         # Handle booking submissions
│   └── contact.php         # Handle contact form submissions
└── README.md               # This file
```

## Installation

### 1. Database Setup

```bash
# Import the database
mysql -u root -p < database.sql
```

### 2. Configuration

Update `config.php` with your database credentials:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'your_password');
define('DB_NAME', 'motorcycle_services');
```

### 3. Server Setup

Place all files in your web server directory (e.g., `htdocs` for XAMPP, `www` for WAMP).

```bash
# Start your local server
# XAMPP: Start Apache and MySQL
# WAMP: Start Apache and MySQL
```

### 4. Access the Website

Open your browser and navigate to:
```
http://localhost/motorcycle_services/index.html
```

## Database Tables

### Bookings Table
- Stores service booking information
- Tracks booking status (pending, confirmed, completed, cancelled)
- Includes customer details and preferences

### Contact Messages Table
- Stores contact form submissions
- Tracks read/unread status
- Maintains message history

### Services Table
- Stores service information
- Includes pricing and descriptions
- Supports icon customization

### Gallery Table
- Stores gallery images and descriptions
- Easy to add new projects

### Admin Users Table
- For future admin panel implementation
- Secure password storage

## Features Explained

### Navigation System
- Click tabs to switch between sections
- Active tab highlighting
- Mobile hamburger menu
- Smooth transitions

### Service Booking
- Click "Book Now" on any service
- Modal form with validation
- Date picker (prevents past dates)
- Automatic email notifications

### Contact Form
- Email validation
- Spam protection
- Auto-reply to customers
- Admin notifications

### Gallery
- Responsive grid layout
- Hover overlay effects
- Image optimization

## Email Configuration

The system uses PHP's `mail()` function. For production:

1. Configure PHP's sendmail settings in `php.ini`
2. Or use an SMTP service (PHPMailer, SwiftMailer)
3. Update `config.php` ADMIN_EMAIL with your email

## Customization

### Change Colors
Edit `:root` variables in `styles.css`:

```css
:root {
    --primary-color: #d32f2f;     /* Red */
    --secondary-color: #1976d2;   /* Blue */
    --dark-color: #1a1a1a;        /* Dark */
}
```

### Update Contact Information
Edit the contact section in `index.html` or `api/contact.php`

### Add More Services
1. Add to `services` table in database
2. Create new service card in HTML
3. Update styling if needed

## Security

- Input validation on all forms
- SQL injection prevention with prepared statements
- Email sanitization
- XSS protection with htmlspecialchars
- CSRF-ready (can be enhanced)

## Performance

- Lazy loading for gallery images
- Optimized CSS and JavaScript
- Mobile-responsive design
- Fast database queries
- Caching-friendly structure

## Browser Support

- Chrome/Chromium (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers

## Future Enhancements

- [ ] Admin dashboard
- [ ] User authentication
- [ ] Payment integration (Stripe/PayPal)
- [ ] Appointment calendar
- [ ] Review system
- [ ] Blog section
- [ ] Social media integration
- [ ] Multi-language support
- [ ] SEO optimization
- [ ] Analytics integration

## Support

For issues or questions, contact: info@elitemotos.com

## License

This project is free to use and modify for your needs.

---

**Created with ❤️ for Elite Motorcycles**