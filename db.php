<?php
// db.php - include this from other scripts
$DB_HOST = '127.0.0.1';
$DB_NAME = 'oneblood';
$db_user = 'root';          // change if you created oneblood_user
$db_pass = '';              // XAMPP default is empty string for root
$DB_CHARSET = 'utf8mb4';

$mysqli = new mysqli($DB_HOST, $db_user, $db_pass, $DB_NAME);
if ($mysqli->connect_errno) {
    http_response_code(500);
    die("Database connection failed: " . $mysqli->connect_error);
}
$mysqli->set_charset($DB_CHARSET);

// helper to close on script end if you like
