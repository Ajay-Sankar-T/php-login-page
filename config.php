<?php
session_start(); // Start session for login

$host = "localhost";
$user = "root";
$pass = "";
$db   = "auth_db";

$mysqli = new mysqli($host, $user, $pass, $db);

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}
?>
