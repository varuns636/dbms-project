<?php
$host = 'localhost';
$dbname = 'movie_booking';
$username = 'root';
$password = 'root@123';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("<h3 style='color:red;font-family:sans-serif;padding:20px;'>
        Database connection failed: " . $e->getMessage() . "<br><br>
        Make sure MySQL is running and you've run <b>sql/setup.sql</b> first.
    </h3>");
}
?>
