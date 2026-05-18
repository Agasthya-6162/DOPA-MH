# Doctor of Pharmacy Association Maharashtra Website

A professional, production-ready PHP website for the Doctor of Pharmacy Association Maharashtra.

## Features

- **Modern Design**: Clean, professional UI with responsive design
- **Membership Management**: Multiple membership tiers (Student, Professional, Institution)
- **Event Management**: Create and manage events with registration system
- **Resource Library**: Share publications, guidelines, and CE programs
- **Contact System**: Built-in contact form with email notifications
- **Admin Panel**: Manage users, events, and content
- **Newsletter**: Email subscription system
- **SEO Optimized**: Meta tags and semantic HTML
- **Mobile Responsive**: Works perfectly on all devices

## Installation Instructions

### Requirements
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- mod_rewrite enabled (for clean URLs)

### Quick Setup

1. **Extract Files**
   - Extract the ZIP file to your web server directory (e.g., `/var/www/html/dopa-website` or `C:\xampp\htdocs\dopa-website`)

2. **Database Setup**
   - Create a MySQL database
   - Import the database structure:
     ```bash
     mysql -u your_username -p dopa_database < database/setup.sql
     ```
   - Or use phpMyAdmin to import the `database/setup.sql` file

3. **Configure Database**
   - Edit `includes/config.php`
   - Update the following constants:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_USER', 'your_database_username');
     define('DB_PASS', 'your_database_password');
     define('DB_NAME', 'dopa_database');
     ```

4. **Set Permissions**
   ```bash
   chmod 755 assets/
   chmod 644 assets/css/*
   chmod 644 assets/js/*
   ```

5. **Access the Website**
   - Open your browser and navigate to: `http://localhost/dopa-website`
   - Default admin login:
     - Email: dopamh@gmail.com
     - Password: admin123 (CHANGE THIS IMMEDIATELY!)

## Directory Structure

```
dopa-website/
├── assets/
│   ├── css/
│   │   └── style.css          # Main stylesheet
│   ├── js/
│   │   └── main.js            # JavaScript functionality
│   └── images/                # Image assets
├── includes/
│   ├── config.php             # Database configuration
│   ├── header.php             # Header template
│   └── footer.php             # Footer template
├── database/
│   └── setup.sql              # Database schema
├── admin/                     # Admin panel (to be developed)
├── index.php                  # Homepage
├── about.php                  # About page
├── membership.php             # Membership plans
├── events.php                 # Events listing
├── resources.php              # Resources library
├── contact.php                # Contact form
└── README.md                  # This file
```

## Default Admin Credentials

**IMPORTANT**: Change these immediately after installation!
- Email: dopamh@gmail.com
- Password: admin123

## Security Recommendations

1. **Change Admin Password**: Immediately change the default admin password
2. **Update config.php**: Set proper database credentials
3. **Enable HTTPS**: Use SSL certificate for secure connections
4. **Regular Updates**: Keep PHP and MySQL updated
5. **Backup Database**: Regular database backups recommended
6. **File Permissions**: Ensure proper file permissions (644 for files, 755 for directories)

## Customization

### Logo and Branding
- Update the logo emoji in `includes/header.php` (search for "⚕️")
- Modify colors in `assets/css/style.css` (CSS variables at the top)

### Email Configuration
- Update `ADMIN_EMAIL` in `includes/config.php`
- Configure SMTP settings if needed (currently uses PHP mail())

### Content
- Edit page content in respective PHP files
- Modify database entries for events and resources

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## Technologies Used

- **Backend**: PHP 7.4+
- **Database**: MySQL/MariaDB
- **Frontend**: HTML5, CSS3, JavaScript (Vanilla)
- **Fonts**: Google Fonts (Playfair Display, DM Sans)
- **Design**: Custom CSS with CSS Grid and Flexbox

## Support

For issues or questions:
- Email: dopamh@gmail.com
- Phone: 7276363685 / 8087151672

## License

Copyright © 2024 Doctor of Pharmacy Association Maharashtra. All rights reserved.

## Version

Version 1.0.0 - Initial Release
