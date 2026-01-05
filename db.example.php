<?php
// Database connection (copy this file to db.php and edit)
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'voting_system';

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($conn->connect_error) {
	die('Database connection failed: ' . $conn->connect_error);
}

$conn->set_charset('utf8mb4');

// Alias for procedural-style MySQLi usage.
$con = $conn;

