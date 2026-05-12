<?php
// db_connect.php
// Database connection file for Roorkee NEET Academy website

// 1. Set your database details here
$DB_HOST = "localhost:3377";      // usually 'localhost'
$DB_USER = "root";           // your MySQL username
$DB_PASS = "";               // your MySQL password
$DB_NAME = "roorkee neet academy";   // your database name

// 2. Create a MySQLi connection
$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

// 3. Check connection
if ($mysqli->connect_error) {
    // In production you may log the error instead of echo
    die("Failed to connect to MySQL: " . $mysqli->connect_error);
}

?>
