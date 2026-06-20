<?php
session_start();

define('DB_HOST', 'localhost');
define('DB_NAME', 'wefeast_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Base URL for the site
define('BASE_URL', 'http://localhost/restorent/');

// Include other necessary files
require_once 'auth.php';
require_once 'cart_functions.php';
?>