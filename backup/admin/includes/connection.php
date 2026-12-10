<?php
error_reporting(0);
$username = "promda_mildain";
$password = "promda91@321!";
$server = "localhost";
$database = "promda_mda91";
$site_url='https://mda91.com/';

$conn = new mysqli($server, $username, $password, $database);
$sender_email = 'no-reply@mda91.com';
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 

ob_start(); session_start();
$date = date('Y-m-d H:i:s');
?>