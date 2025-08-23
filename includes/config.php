<?php
session_start();
require_once 'Database.php';

// Create database connection
$database = new Database();
$db = $database->connect();

// Site configuration
define('SITE_NAME', 'My Portfolio');
define('SITE_URL', 'http://localhost/miniproject/portfolio');

// Set base URL for consistent links
define('BASE_URL', SITE_URL . '/');
?>