<?php
$env = parse_ini_file(__DIR__ . '/../../.env');

if ($env === false) {
    die("Error: File konfigurasi .env tidak ditemukan.");
}

return $env;
