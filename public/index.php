<?php
// Set error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Define the root path
define('ROOT_PATH', dirname(__DIR__));

// Start the session
session_start();

// Include database configuration
require_once ROOT_PATH . '/config/database.php';

// Include and run the router
require_once ROOT_PATH . '/config/router.php';