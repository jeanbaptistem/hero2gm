<?php
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];
try {
    $url_parts = parse_url(getenv("DATABASE_URL"));
    $url = "pgsql:" . sprintf("host=%s;port=%s;dbname=%s", $url_parts["host"], $url_parts["port"], ltrim($url_parts["path"], "/"));
    $db = new PDO($url, $url_parts["user"], $url_parts["pass"], $options);
} catch (PDOException $ex) {
    die("Failed to connect to the database: " . $ex->getMessage());
}

session_start();
ob_start();
