<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'student_user');
define('DB_PASS', 'student123');
define('DB_NAME', 'student_ims');

function getConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    $conn->set_charset("utf8");
    return $conn;
}
?>
