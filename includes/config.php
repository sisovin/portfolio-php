<?php
// Error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Session
session_start();

// Constants
define('BASE_URL', 'http://localhost/portfolio-php');
define('ASSETS_URL', BASE_URL . '/assets');
define('SITE_NAME', 'Portfolio PHP');
define('ADMIN_EMAIL', 'admin@example.com'); // Define your email here
// Database
require_once 'database.php';
$db = new Database();
$conn = $db->connect();

// Functions
require_once 'functions.php';
