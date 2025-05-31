<?php
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];
try {
    $db = new PDO("mysql:host={$_ENV['DATABASE_HOST']};dbname=2ndegm;charset=utf8mb4", $_ENV['DATABASE_USER'], $_ENV['DATABASE_PASSWORD'], $options);
} catch (PDOException $ex) {
    die("Failed to connect to the database: " . $ex->getMessage());
}

session_start();
ob_start();
