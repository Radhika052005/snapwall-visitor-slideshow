# SnapWall – Visitor Photo Slideshow

SnapWall is a consent-first PHP and MySQL web application where visitors check in with their name and email, upload photos, and immediately see them join a live Smart TV or computer slideshow display. Returning visitors are recognized by email so their previous photos remain in rotation alongside new uploads.

## Features
- **Visitor Check-In & Returning Guest Recognition:** Visitors sign in with a display name and email address. Returning emails reuse the existing profile and keep earlier approved photos in the slideshow.
- **Drag-and-Drop Multi-Photo Upload:** Supports up to 10 photos per batch (JPG, PNG, WEBP, max 5 MB each) with instant browser previews.
- **Explicit Public Display Consent:** Uploads are blocked unless the visitor confirms permission from everyone pictured for public screen display.
- **Server-Side Security & Validation:** Validates file size, upload error codes, MIME type via `finfo`, image integrity via `getimagesize()`, and maximum pixel dimensions (40 MP), while storing files under randomized names in a non-executable directory.
- **Live Smart TV Slideshow Display:** Dedicated dark exhibition screen (`slideshow/display.php`) with fullscreen support, 8-second slide duration, progress indicator, and 3-second AJAX polling that appends new uploads and removes deleted items without resetting playback.
- **Self-Service Gallery Removal:** Visitors can review and delete their own active uploads from `visitor/my_photos.php`.

## Tech Stack
- **Backend:** PHP 8.1+ (PDO, `finfo`, GD/image inspection, CSRF session tokens)
- **Database:** MySQL 8+ / MariaDB (InnoDB with foreign keys and composite display index)
- **Web Server:** Apache (XAMPP) with `.htaccess` protection on `uploads/photos/` and metadata files
- **Frontend:** HTML5, CSS3 (custom properties, responsive grid, slideshow transitions), Vanilla JavaScript (Fetch API, DataTransfer file list sync)

## Setup & Run Instructions (XAMPP)
1. Copy the `snapwall-visitor-slideshow` folder into `C:\xampp\htdocs\`.
2. Open the **XAMPP Control Panel** and start **Apache** and **MySQL**.
3. Open **phpMyAdmin** at `http://localhost/phpmyadmin`.
4. Import `database/visitor_slideshow.sql` to create the `snapwall_slideshow` database and tables (`visitors`, `photos`).
5. Review `config/database.php` (defaults to XAMPP local settings: host `localhost`, database `snapwall_slideshow`, user `root`, empty password) or set `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS` environment variables. See `.env.example`.
6. Merge the upload limits in `PHP_SETUP.ini.example` into your `php.ini` (`upload_max_filesize=5M`, `post_max_size=60M`, `max_file_uploads=10`) and restart Apache if needed.
7. Ensure `uploads/photos/` is writable by Apache.

## Application URLs
- **Visitor Home:** `http://localhost/snapwall-visitor-slideshow/`
- **Check-In Form:** `http://localhost/snapwall-visitor-slideshow/visitor/register.php`
- **Upload Page:** `http://localhost/snapwall-visitor-slideshow/visitor/upload.php`
- **My Gallery:** `http://localhost/snapwall-visitor-slideshow/visitor/my_photos.php`
- **Live TV Slideshow:** `http://localhost/snapwall-visitor-slideshow/slideshow/display.php`
- **Slideshow JSON Feed:** `http://localhost/snapwall-visitor-slideshow/api/get_photos.php`

> **Deployed link:** Local XAMPP build (not publicly hosted). To open the slideshow on a Smart TV on the same Wi-Fi network, bind Apache to your LAN IP and open `http://<your-computer-ip>/snapwall-visitor-slideshow/slideshow/display.php`.

## Running Tests
Run the automated PHP test suite from the project root:
```bash
C:\xampp\php\php.exe tests/run_tests.php
```
See `TESTING.md` for automated results and the full manual browser/XAMPP verification plan.
