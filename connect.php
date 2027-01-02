<?php
/*
  connect.php - makes ONE database connection, used by every page.
  Every page starts with:  require __DIR__ . '/connect.php';
  After that, the page can use $pdo to run SQL queries.

  __DIR__ = the folder this file is in, so the path works from any page.
*/

require __DIR__ . '/config.php';      // loads $dsn, $user, $pass
require_once __DIR__ . '/functions.php';

$options = [
    // If a query fails, throw an error (an "exception") instead of failing silently
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    // Rows come back as associative arrays: $row['CourseName']
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    // PDO = PHP Data Objects: PHP's built-in way to talk to a database
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    // The real error (which could reveal details) goes to the private error log.
    // The visitor only sees a safe, general message.
    error_log($e->getMessage());
    exit('Something went wrong. Please try again.');
}
