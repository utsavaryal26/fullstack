<?php
/*
  logout.php - ends the session and goes back to the login page.
*/
require_once __DIR__ . '/session_config.php';

session_unset();      // empty $_SESSION (removes user_id and username)
session_destroy();    // delete the session on the server

header('Location: login.php');
exit;
