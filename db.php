<?php
// basic DB connection file

$host   = 'localhost';
$dbname = 'furniture_store';
$user   = 'root';
$pass   = '';

$dsn = "mysql:host=$host;dbname=$dbname";

try {
    $pdo = new PDO($dsn, $user, $pass);
    // for testing to see errors
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Could not connect to database.");
}
