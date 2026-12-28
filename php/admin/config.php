<?php
require __DIR__ . '/../include/session.php';
ob_start();

$url = parse_url(getenv('DATABASE_URL'));
$db = new PDO(
    sprintf(
        'pgsql:host=%s;port=%s;dbname=%s;sslmode=%s',
        $url['host'],
        $url['port'],
        ltrim($url['path'], '/'),
        getenv('DYNO') === false ? 'prefer' : 'require'
    ),
    $url['user'],
    $url['pass'],
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]
);
