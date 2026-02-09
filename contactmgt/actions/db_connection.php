<?php
// LIVE SERVER CONFIGURATION
// Use this file when uploading to Ashesi server via FileZilla

$host = 'localhost';
$dbname = 'mobileapps_2026B_ernest_smart';  // Live server database
$username = 'ernest.smart';  // Live server username
$password = 'optimism100';  // Live server password

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
