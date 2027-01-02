<?php
/*
  login.php - check the username and password (Week 5).

  password_verify() hashes the typed password the same way and compares it
  with the saved hash. If they match, the user is logged in by saving their
  id in $_SESSION.

  Week 6: the HTML is in views/login.blade.php.
*/
require_once __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/blade.php';          // Week 6: load the template engine

// Already logged in? Go to the home page.
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');

    // Find the user
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    // User exists AND password is correct? Then log in.
    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        // New session ID after login, so an old (possibly stolen) ID
        // cannot be used to take over the account ("session fixation").
        session_regenerate_id(true);

        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];

        header('Location: index.php');
        exit;
    }

    // The SAME message for a wrong username or a wrong password,
    // so an attacker cannot find out which usernames exist.
    $error = 'Incorrect username or password.';
}

// ---- Send the data to views/login.blade.php
echo $blade->run('login', [
    'error'      => $error,
    'typedUsername' => $username,
    'registered' => isset($_GET['registered']),
]);
