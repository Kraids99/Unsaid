<?php

$env = require __DIR__ . '/config.php';

$hostname = $env['DB_HOST'];
$port     = $env['DB_PORT'];
$dbname   = $env['DB_NAME'];
$user     = $env['DB_USER'];
$pass     = $env['DB_PASS'];

try {
    $pdo = new PDO(
        "pgsql:host={$hostname};port={$port};dbname={$dbname}",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]
    );
} catch (PDOException $e) {
    die("Tidak dapat terhubung ke database. " . $e->getMessage());
}
