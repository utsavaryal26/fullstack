<?php
/*
  auth_check.php - the "bouncer" for write pages (add, edit, delete).
  It goes on the FIRST line of every page that creates, changes or deletes data.

  Hiding a button is not enough: anyone can type add.php into the address bar.
  This check runs on the server, so it cannot be skipped.
*/
require_once __DIR__ . '/session_config.php';

// No user_id in the session = not logged in -> send to the login page
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
