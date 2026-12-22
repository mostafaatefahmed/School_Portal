<?php
$host = "localhost";
$username = "root";
$password = "";
$charset = "utf8mb4";
$db_name = "school_portal";
$dsn = "mysql:host=$host;dbname=$db_name;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false
];
try {
    $pdo = new PDO($dsn, $username, $password, $options);
    // echo "Connected";
} catch (\PDOException $e) {
    echo "no connect";
    throw new PDOException($e->getMessage());
}
