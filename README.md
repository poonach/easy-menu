# 🍽️ Generatore Menu Settimanale

A PHP/MySQL web app that builds a randomised weekly meal plan and automatically generates a shopping list from your dish ingredients.

![PHP](https://img.shields.io/badge/PHP-8%2B-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-4479A1?logo=mysql&logoColor=white)
![License](https://img.shields.io/badge/license-MIT-green)

---

## 📋 Table of Contents

- [Features](#features)
- [Project Structure](#project-structure)
- [Requirements](#requirements)
- [Installation](#installation)
  - [Option A — XAMPP / WAMP / MAMP](#option-a--xampp--wamp--mamp)
  - [Option B — PHP Built-in Server](#option-b--php-built-in-server)
- [Configuration](#configuration)
- [Database Setup](#database-setup)
- [How It Works](#how-it-works)
- [Troubleshooting](#troubleshooting)

---

## Features

- Generates a random 7-day menu (lunch + dinner) with one click
- Confirms the menu and records the last-used date for every dish
- Automatically builds a deduplicated, alphabetically sorted shopping list
- Ingredients with the same name and unit are summed across dishes
- Print-friendly shopping list page

---

## Project Structure

```
menu-settimanale/
│
├── config.example.php   ← Template for your local config (committed to git)
├── config.php           ← Your real DB credentials (NOT committed — see .gitignore)
│
├── db.php               ← Database connection (shared singleton)
├── menu_functions.php   ← All business logic — no HTML
│
├── genera_menu.php      ← Main page: generate & confirm the weekly menu
├── shopping-list.php    ← Shopping list page
│
├── css/
│   └── style.css        ← All styles
├── js/                  ← Optional JS modules (currently inline)
├── img/                 ← Button images and icons
│   ├── do-magic.png
│   ├── okay.png
│   └── shopping-list.png
│
├── database/
│   └── schema.sql       ← Full DB schema + sample data (run once on setup)
│
├── .gitignore
└── README.md
```

> **Architecture note:** Every page follows a two-phase pattern — a PHP controller block at the top handles all logic, then a clean HTML view below only reads pre-computed variables. `menu_functions.php` contains all business logic and has zero HTML.

---

## Requirements

| Requirement | Minimum version | Notes |
|-------------|----------------|-------|
| PHP | 8.0 | Uses `mixed` type hint and named arguments |
| MySQL / MariaDB | 5.7 / 10.3 | `ENUM`, `utf8mb4`, `AUTO_INCREMENT` |
| MySQLi extension | enabled | Usually on by default |
| Web server | Apache / Nginx / PHP built-in | See installation options below |

---

## Installation

### Option A — XAMPP / WAMP / MAMP

This is the quickest path if you already have a local server installed.

**1. Clone or download the project**

```bash
git clone https://github.com/your-username/menu-settimanale.git
```

Or download the ZIP from GitHub and extract it.

**2. Place it in your web server root**

| Stack | Web root folder |
|-------|----------------|
| XAMPP (Windows/macOS) | `C:/xampp/htdocs/` or `/Applications/XAMPP/htdocs/` |
| WAMP (Windows) | `C:/wamp64/www/` |
| MAMP (macOS) | `/Applications/MAMP/htdocs/` |

Move the `menu-settimanale/` folder inside that directory.

**3. Set up the configuration file**

```bash
cp config.example.php config.php
```

Then open `config.php` and fill in your database credentials (see [Configuration](#configuration)).

**4. Create the database**

Open phpMyAdmin (usually at `http://localhost/phpmyadmin`) and run the schema:

- Click **Import** → choose `database/schema.sql` → click **Go**

Or use the terminal:

```bash
mysql -u root -p < database/schema.sql
```

**5. Open the app**

```
http://localhost/menu-settimanale/genera_menu.php
```

---

### Option B — PHP Built-in Server

No Apache or XAMPP needed. Requires only PHP and MySQL installed on your machine.

**1. Clone the project**

```bash
git clone https://github.com/your-username/menu-settimanale.git
cd menu-settimanale
```

**2. Configure**

```bash
cp config.example.php config.php
# Edit config.php with your DB credentials
```

**3. Create the database**

```bash
mysql -u root -p < database/schema.sql
```

**4. Start the PHP server**

```bash
php -S localhost:8000
```

**5. Open the app**

```
http://localhost:8000/genera_menu.php
```

> **Note:** The PHP built-in server is for development only — do not use it in production.

---

## Configuration

Copy `config.example.php` to `config.php` and set your values:

```php
define('DB_HOST', 'localhost');   // MySQL host — usually 'localhost'
define('DB_USER', 'root');        // Your MySQL username
define('DB_PASS', '');            // Your MySQL password (empty for default XAMPP)
define('DB_NAME', 'menu');        // Database name — must match schema.sql
define('ENVIRONMENT', 'development'); // Change to 'production' on a live server
```

> ⚠️ `config.php` is listed in `.gitignore` and will never be committed to version control. Your credentials stay local. The file `config.example.php` (with placeholder values) is what gets pushed to git.

---

## Database Setup

The file `database/schema.sql` does everything in one step:

1. Creates the `menu` database (if it doesn't already exist)
2. Creates the `piatti` table
3. Inserts 14 sample dishes (7 pranzi + 7 cene) with ingredients

### Table: `piatti`

| Column | Type | Description |
|--------|------|-------------|
| `id` | INT, AUTO_INCREMENT | Primary key |
| `nome` | VARCHAR(255), UNIQUE | Dish name |
| `tipo` | ENUM('pranzo','cena') | Meal type |
| `ingredienti` | TEXT | Comma-separated ingredients |
| `ultima_volta` | DATE | Last date this dish appeared in a confirmed menu |

### Ingredient format

Ingredients are stored as a comma-separated string in the `ingredienti` column.
The parser supports these formats:

```
Pasta 500g          → name: Pasta,   qty: 500, unit: g
Pasta 500 g         → name: Pasta,   qty: 500, unit: g
Aglio 2 spicchi     → name: Aglio,   qty: 2,   unit: spicchi
Basilico            → name: Basilico, qty: —,  unit: q.b.
```

### Adding your own dishes

You can add dishes directly via phpMyAdmin, or with SQL:

```sql
INSERT INTO piatti (nome, tipo, ingredienti) VALUES
('Lasagne al ragù', 'pranzo', 'Lasagne 250g, Carne macinata 400g, Besciamella 300ml, Passata 400g, Parmigiano 80g');
```

---

## How It Works

```
User clicks "Genera"
      │
      ▼
generateWeeklyMenu()         — fetches pranzi + cene, shuffles, builds 7-day array
      │
      ▼
$_SESSION['menu_settimanale'] — menu stored in session
      │
      ▼
User clicks "Conferma"
      │
      ▼
isValidMenu()                — validates session structure before touching DB
      │
      ▼
confirmMenu()                — sets ultima_volta = TODAY for every dish used
      │
      ▼
User clicks shopping sticker
      │
      ▼
buildShoppingList()          — fetches ingredients, parses, deduplicates, sums, sorts
```

---

## Troubleshooting

**"Database connection error"**
- Check that MySQL is running (in XAMPP: start the MySQL module)
- Verify `DB_USER`, `DB_PASS`, and `DB_HOST` in `config.php`
- Make sure the `menu` database exists — re-run `schema.sql` if needed

**"Nessun ingrediente trovato" on the shopping list**
- The `ingredienti` column for your dishes may be empty
- Add ingredients via phpMyAdmin or the SQL above
- Check the format: comma-separated, e.g. `Pasta 500g, Sale, Olio EVO`

**Blank page with no error**
- Make sure `ENVIRONMENT` is set to `'development'` in `config.php`
- Check that the MySQLi extension is enabled: `php -m | grep mysqli`

**Session not persisting between pages**
- Confirm `session_start()` is at the very top of each PHP file (before any output)
- Check that your browser accepts cookies for `localhost`

**PHP version error**
- Run `php -v` to check your version — the app requires PHP 8.0+
- On XAMPP, switch the PHP version from the XAMPP control panel

---

## License

MIT — free to use, modify, and distribute.
