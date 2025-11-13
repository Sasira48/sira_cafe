<?php
// Database config - edit for your XAMPP setup
$host = '127.0.0.1';
$db   = 'sira_cafe';
$user = 'root';
$pass = ''; // set if you have a MySQL password
$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
try {
  $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
} catch (Exception $e) {
  die('DB connection failed: ' . $e->getMessage());
}
session_start();
?>
