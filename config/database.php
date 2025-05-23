<?php
$conn = new mysqli('127.0.0.1', 'root', '', 'gym_manager');

// Check connection
if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}
require_once '../config/database_seeder.php';
seed($conn);
?>