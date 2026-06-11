# Advocate Website - Complete Legal Website with Admin Panel & Google Web Stories CMS

## Overview
A production-ready, Apple-inspired advocate/lawyer website with a full-featured admin panel, Google Web Stories CMS, blog management, lead tracking, and analytics dashboard.

## Tech Stack
- **Frontend:** HTML5, CSS3, Vanilla JavaScript
- **Backend:** PHP 8+
- **Database:** MySQL
- **Libraries:** Swiper.js, Chart.js, Font Awesome
- **Design:** Apple-inspired minimalist UI with glassmorphism effects

## Features
- ✅ Premium Apple-inspired responsive design
- ✅ Legal disclaimer popup with lead capture
- ✅ Animated hero section with counters
- ✅ Practice areas showcase
- ✅ Testimonials carousel (Swiper.js)
- ✅ Google Web Stories CMS with visual story builder
- ✅ Blog CMS with SEO fields
- ✅ Contact form with database storage
- ✅ Consultation booking system
- ✅ WhatsApp floating button
- ✅ Secure admin panel with brute force protection
- ✅ Analytics dashboard with Chart.js
- ✅ Lead management with CSV export
- ✅ SEO-optimized (Schema, Open Graph, Sitemap, robots.txt)
- ✅ Mobile-first responsive design
- ✅ Security: CSRF, XSS, SQL injection protection
- ✅ cPanel hosting ready

## Installation

### 1. Database Setup
1. Create a MySQL database named `advocate_website`
2. Import `database.sql`:
   ```
   mysql -u root -p advocate_website < database.sql
   ```

### 2. Configuration
Edit `includes/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'advocate_website');
define('DB_USER', 'your_db_user');
define('DB_PASS', 'your_db_password');
define('SITE_URL', 'https://yourdomain.com');
```

### 3. File Permissions
```
chmod 755 uploads/
chmod 755 uploads/stories/
chmod 755 uploads/blog/
chmod 755 uploads/general/
```

### 4. Admin Access
- URL: `yourdomain.com/admin/login.php`
- Default Username: `admin`
- Default Password: `Admin@123`
- **Change this immediately after first login!**

## Folder Structure
```
advocate-project/
├── admin/                  # Admin panel
│   ├── includes/          # Auth system
│   ├── assets/            # Admin CSS/JS
│   ├── index.php          # Dashboard
│   ├── login.php          # Login page
│   ├── stories.php        # Story management
│   ├── blogs.php          # Blog management
│   ├── leads.php          # Lead management
│   ├── consultations.php  # Consultation requests
│   ├── testimonials.php   # Testimonial management
│   ├── settings.php       # Website settings
│   └── analytics.php      # Analytics dashboard
├── assets/
│   ├── css/style.css      # Main stylesheet
│   ├── js/main.js         # Frontend JavaScript
│   ├── images/            # Static images
│   └── fonts/             # Custom fonts
├── includes/
│   ├── config.php         # Database & app config
│   ├── functions.php      # Helper functions
│   └── ajax-handler.php   # AJAX form handler
├── stories/
│   └── index.php          # Story viewer
├── blog/
│   └── index.php          # Blog post viewer
├── uploads/               # User uploaded files
│   ├── stories/
│   ├── blog/
│   └── general/
├── index.php              # Homepage
├── stories.php            # Stories listing
├── blog.php               # Blog listing
├── sitemap.php            # Dynamic XML sitemap
├── robots.txt             # SEO robots file
├── .htaccess              # Apache config & URL rewrites
└── database.sql           # Database schema
```

## Security Features
- Password hashing with `password_hash()` (bcrypt)
- Maximum 3 login attempts, 1-hour lockout
- PHP session management with regeneration
- CSRF token protection
- Prepared statements (PDO) for SQL injection prevention
- Input sanitization and output escaping for XSS prevention
- Security headers (X-Frame-Options, X-Content-Type-Options)
- Directory listing disabled
- Sensitive file access blocked

## SEO Features
- Dynamic XML sitemap
- robots.txt
- Canonical URLs
- Open Graph meta tags
- Twitter Card meta tags
- Schema.org structured data (LegalService, BlogPosting, Article)
- SEO-friendly URLs (/stories/slug, /blog/slug)
- Fast loading with Gzip compression and browser caching

## Admin Panel Features
- Dashboard with visitor statistics and charts
- Web Stories CMS with page builder
- Blog management with rich content
- Testimonial management
- Contact leads with status tracking and CSV export
- Consultation booking management
- Complete website settings control
- Analytics with daily/monthly/device charts
- Audit logging

## Deployment on cPanel
1. Upload all files to `public_html/` (or subdirectory)
2. Create MySQL database via cPanel
3. Import `database.sql` via phpMyAdmin
4. Update `includes/config.php` with your credentials
5. Set folder permissions for `uploads/`
6. Update `SITE_URL` to your domain
7. Update `robots.txt` sitemap URL
8. Done!

## License
This project is proprietary. All rights reserved.
