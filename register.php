<?php
/*
  register.php - create a new account (Week 5).

  The password is NEVER stored as typed. password_hash() turns it into a
  one-way "hash" (it starts with $2y$). Nobody, not even you in phpMyAdmin,
  can turn the hash back into the password.
*/
require_once __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';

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

$pageTitle = 'Register';
require __DIR__ . '/header.php';
?>
  <main class="form-page">
    <section>
      <h1>Create an account</h1>
      <p class="section-intro">Register to add, edit and delete courses.</p>

      <?php if ($error): ?>
        <p class="errors" role="alert"><?= e($error) ?></p>
      <?php endif; ?>

      <form method="post" class="course-form">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" maxlength="50" required
               value="<?= e($username) ?>" placeholder="Username">

        <label for="password">Password (at least 8 characters)</label>
        <input type="password" id="password" name="password" required placeholder="Password">

        <div class="form-actions">
          <button type="submit" class="button">Register</button>
          <a href="login.php">Already have an account? Log in</a>
        </div>
      </form>
    </section>
  </main>
<?php require __DIR__ . '/footer.php'; ?>
