# DeonAfrik – Luxury Real Estate Platform

## What's New in This Update

### Fixes & Improvements
- **Mobile Responsive** – Admin sidebar now slides in/out on mobile with a hamburger button. All pages scale correctly on phones.
- **Scrolling Fixed** – Removed broken CSS nesting that prevented smooth scroll. All anchor links now work correctly.
- **Form Inputs** – All text boxes are now **white** with **dark blue** text so you can see what you're typing.
- **No More React** – Removed all React/JS framework artifacts. Pure PHP + Tailwind CSS.
- **Video Hero Background** – The homepage hero now plays a background video at slow speed (0.5×). Replace `assets/videos/hero-bg.mp4` with your own video.

### New Features
- **Short Lets Section** – Automatically displays any property tagged "Short Let" in its own dedicated section on the homepage.
- **Team Section** – Displays team members below testimonials. Default members are seeded on setup.
- **Video Upload** – When adding/editing a property in admin, you can upload video files (MP4/WebM) OR paste YouTube/Vimeo URLs. Videos play on the property detail page.
- **MySQL Database** – All data (properties, contacts, team) now stored in MySQL. No more JSON files.

---

## Setup Instructions

### 1. Create Your Database
Log in to cPanel or phpMyAdmin on your host and create a new database.

### 2. Update Credentials
Open `config.php` and update these four lines:
```php
define('DB_HOST', 'localhost');      // usually localhost
define('DB_NAME', 'your_db_name');   // name you just created
define('DB_USER', 'your_db_user');   // your DB username
define('DB_PASS', 'your_db_pass');   // your DB password
```

### 3. Run the Setup Script
Visit in your browser:
```
https://yourdomain.com/setup.php
```
This creates all tables and inserts default team members. **Delete `setup.php` after running it.**

### 4. Upload Your Hero Video (Optional)
Place your video file at:
```
assets/videos/hero-bg.mp4
```
The homepage will automatically use it at half speed as the background.

### 5. Update Team Member Photos
Add team member photos to `assets/images/` named:
- `team-1.jpg` → Gideon Adeyemi
- `team-2.jpg` → Amara Okafor
- `team-3.jpg` → David Mensah
- `team-4.jpg` → Sarah Ndungu

Or update the image paths via phpMyAdmin in the `team_members` table.

---

## Admin Panel
- **URL**: `https://yourdomain.com/admin/`
- **Default password**: `Gideon@deonAfrik`

Change the password in `config.php`:
```php
define('ADMIN_PASSWORD', 'YourNewStrongPassword');
```

---

## File Structure
```
/
├── admin/
│   ├── includes/
│   │   └── sidebar.php          ← Shared mobile-aware sidebar
│   ├── index.php                ← Dashboard
│   ├── properties.php
│   ├── add-property.php         ← With video upload
│   ├── edit-property.php        ← With video management
│   └── inquiries.php
├── assets/
│   ├── css/styles.css           ← Main stylesheet (fixed)
│   ├── js/main.js
│   └── videos/hero-bg.mp4       ← Place your hero video here
├── classes/
│   ├── Database.php             ← PDO singleton (new)
│   ├── Property.php             ← MySQL backend (updated)
│   └── Contact.php              ← MySQL backend (updated)
├── uploads/
│   ├── properties/              ← Property images
│   └── videos/                  ← Uploaded property videos
├── config.php                   ← Site + DB settings
├── setup.php                    ← Run once, then delete
└── index.php                    ← Homepage
```
