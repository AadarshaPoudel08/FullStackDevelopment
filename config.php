<?php
if (PHP_SAPI === 'cli-server') {
    // php -S on your computer: through the SSH tunnel
    $host = '127.0.0.1;port=3307';
} else {
    // on the live server
    $host = 'localhost';
}

$db = 'np03cs4a250073';
$user = 'np03cs4a250073';
$pass = 'GhNuKGWyy6WMUa';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

