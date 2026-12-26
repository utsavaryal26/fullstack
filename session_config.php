<?php
/*
  session_config.php - safe cookie rules for the whole site (Week 5)
  Every page that uses $_SESSION loads this file FIRST, before any HTML.

  A "session" lets the server remember who you are between pages.
  The browser keeps only a random ID in a cookie called PHPSESSID;
  the real data ($_SESSION['user_id'] etc.) stays on the server.
*/

// require_once in the pages means this file runs only once per page,
// so session_start() is never called twice.
session_set_cookie_params([
    'lifetime' => 0,                        // cookie is deleted when the browser closes
    'path'     => '/',                      // cookie works on every page of the site
    'secure'   => !empty($_SERVER['HTTPS']),// on HTTPS (the live site): only send over HTTPS
    'httponly' => true,                     // JavaScript cannot read the cookie (protects against XSS stealing it)
    'samesite' => 'Lax',                    // other websites cannot send it in hidden form posts (helps stop CSRF)
]);
session_start();
