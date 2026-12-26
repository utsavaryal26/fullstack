<?php
/*
  config.example.php - a TEMPLATE for config.php (safe to put on GitHub)

  HOW TO USE:
    1. Make a copy of this file and name the copy config.php
    2. In config.php, put your real password in $pass
  config.php is listed in .gitignore, so your password never goes to GitHub.
*/

if (PHP_SAPI === 'cli-server') {
    // Running with "php -S" on your laptop: go through the SSH tunnel (port 3307)
    $host = '127.0.0.1;port=3307';
} else {
    // Running on the college server: the database is on the same machine
    $host = 'localhost';
}

$db      = 'np03cy5a260001';      // database name = your username
$user    = 'np03cy5a260001';      // your username
$pass    = 'PUT_YOUR_PASSWORD_HERE'; // from your "Your Server Credentials" email
$charset = 'utf8mb4';

// DSN = "Data Source Name": tells PDO which database to connect to, and where
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
