<?php
/*
  register.php - create a new account (Week 5).

  The password is NEVER stored as typed. password_hash() turns it into a
  one-way "hash" (it starts with $2y$). Nobody, not even you in phpMyAdmin,
  can turn the hash back into the password.

  Week 6: the HTML is in views/register.blade.php.
*/
require_once __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/blade.php';          // Week 6: load the template engine

// Already logged in? Nothing to register.
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';   // NOT trimmed: spaces can be part of a password

    if ($username === '' || $password === '') {
        $error = 'Please fill in all fields.';
    } elseif (mb_strlen($username) > 50) {               // users.username is VARCHAR(50)
        $error = 'Username must be 50 characters or fewer.';
    } elseif (mb_strlen($password) < 8) {
        $error = 'Password must be at least 8 characters.';
    } else {
        // Is the username already taken?
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $error = 'That username is already taken.';
        } else {
            // Store only the hash, never the plain password
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
            $stmt->execute([$username, $hash]);

            header('Location: login.php?registered=1');
            exit;
        }
    }
}

// ---- Send the data to views/register.blade.php
echo $blade->run('register', [
    'error'    => $error,
    'typedUsername' => $username,
]);
