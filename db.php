<?php
/**
 * db.php
 * Handles database connection.
 * Returns a single shared mysqli instance (simple singleton pattern).
 */

require_once __DIR__ . '/config.php';

function getDB(): mysqli
{
    static $db = null;

    if ($db === null) {
        $db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        if ($db->connect_error) {
            // In production this would log the real error and show a generic message
            die('Database connection error. Please try again later.');
        }

        $db->set_charset('utf8mb4');
    }

    return $db;
}
