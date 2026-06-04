# WPoets Full Stack Test — Solution

A complete CRUD + display interface built with **PHP, MySQL, HTML5, CSS3, jQuery, Bootstrap**.

## Features

### Frontend
- **3-column desktop layout**: Tabs → Slider → 1:1 Image
- Clicking a tab switches the slider to that category's slides
- Slider (col 2) and image (col 3) are in sync — slide change updates the image
- Controls (prev/next) are on column 2 only
- Column 3 image is always 1:1 aspect ratio
- Keyboard navigation (← →)
- **Mobile**: Column 1 becomes accordion, Column 2 becomes slider with background images from Column 3

### Backend
- PHP REST API with full CRUD (Create, Read, Update, Delete)
- MySQL with prepared statements (SQL injection safe)
- Two tables: `categories` (tabs) and `slides`
- Foreign key constraint: deleting a category cascades to its slides

### Admin Panel
- In-page modal admin CRUD for both categories and slides
- Edit and delete any record
- Instant UI update without page refresh

---

## Setup Instructions

### 1. Database
```sql
-- Import the SQL file into your MySQL server:
mysql -u root -p < database.sql
```
Or open **phpMyAdmin** and import `database.sql`.

### 2. Configure DB Connection
Edit `api/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'your_db_user');
define('DB_PASS', 'your_db_password');
define('DB_NAME', 'wpoets_test');
```

### 3. Run on Local Server
```bash
# Option A: PHP built-in server
php -S localhost:8000

# Option B: XAMPP / WAMP / MAMP
# Place the folder inside htdocs/ or www/ and visit:
# http://localhost/wpoets-test/
```

### 4. Enable PHP API (optional)
By default the frontend uses **sample data** (works without a server).  
To connect to the real PHP API, open `index.html` and in the `loadData()` function, replace:
```js
allData = getSampleData();
```
with:
```js
const res = await fetch('api/slides.php?action=all');
const json = await res.json();
allData = json.data;
```

---

## Project Structure
```
wpoets-test/
├── index.html                        ← Main frontend (tabs + slider + admin)
├── database.sql                      ← MySQL schema + sample data
├── .htaccess                         ← Apache URL routing
├── Answers to technical questions.md ← Technical Q&A
└── api/
    ├── config.php                    ← DB connection
    └── slides.php                    ← Full CRUD REST API
```

## API Endpoints

| Method | URL | Action |
|--------|-----|--------|
| GET | `api/slides.php?action=all` | Get all categories with slides |
| GET | `api/slides.php` | Get all categories |
| GET | `api/slides.php?id=1` | Get one category with slides |
| POST | `api/slides.php?action=category` | Create category |
| POST | `api/slides.php?action=slide` | Create slide |
| PUT | `api/slides.php?action=category` | Update category |
| PUT | `api/slides.php?action=slide` | Update slide |
| DELETE | `api/slides.php?action=category&id=1` | Delete category |
| DELETE | `api/slides.php?action=slide&id=1` | Delete slide |

## Tech Stack
- **Frontend**: HTML5, CSS3 (custom), jQuery 3.7, Bootstrap 5.3, Font Awesome 6
- **Backend**: PHP 8+, MySQLi with prepared statements
- **Database**: MySQL 8
- **Fonts**: Syne (headings), DM Sans (body)
