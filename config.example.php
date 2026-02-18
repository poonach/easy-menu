<?php
/**
 * config.example.php
 * ──────────────────
 * This file IS committed to version control.
 * It shows every setting that config.php needs, with placeholder values.
 *
 * HOW TO USE:
 *   1. Copy this file:  cp config.example.php config.php
 *   2. Fill in your real values in config.php
 *   3. config.php is in .gitignore — your credentials stay private
 */

// ── Database ──────────────────────────────────────────────────────────────────
define('DB_HOST', 'localhost');   // Usually 'localhost' for XAMPP/MAMP
define('DB_USER', 'root');        // Your MySQL username
define('DB_PASS', '');            // Your MySQL password (often empty for XAMPP)
define('DB_NAME', 'menu');        // Must match the database created by schema.sql

// ── Application ───────────────────────────────────────────────────────────────
define('DAYS_IN_WEEK', 7);

// ── Environment ───────────────────────────────────────────────────────────────
// Set to 'production' on a live server to suppress error output
define('ENVIRONMENT', 'development');
