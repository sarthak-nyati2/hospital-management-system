<?php
// db.php - update username/password if needed
$host = 'localhost';
$db   = 'hms_db';
$user = 'root';
$pass = ''; // set your MySQL root password here
$port = 3306;

$mysqli = new mysqli($host, $user, $pass, $db, $port);

if ($mysqli->connect_errno) {
    die("Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error);
}
$mysqli->set_charset("utf8mb4");
?>
