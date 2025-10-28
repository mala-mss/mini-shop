<?php
// Simple MySQLi connection. Update credentials before running.
$host = 'localhost';
$user = 'root';
$pass = ''; // set your password if any
$db   = 'shop';

$mysqli = new mysqli($host, $user, $pass, $db);
if ($mysqli->connect_errno) {
    die('Failed to connect to MySQL: ' . $mysqli->connect_error);
}
$mysqli->set_charset('utf8mb4');
?>
