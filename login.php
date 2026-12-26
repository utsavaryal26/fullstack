<?php
/*
  login.php - check the username and password (Week 5).

  password_verify() hashes the typed password the same way and compares it
  with the saved hash. If they match, the user is logged in by saving their
  id in $_SESSION.
*/
require_once __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';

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

$pageTitle = 'Log in';
require __DIR__ . '/header.php';
?>
  <main class="form-page">
    <section>
      <h1>Log in</h1>

      <?php if (isset($_GET['registered'])): ?>
        <p class="notice" role="status">Account created. You can log in now.</p>
      <?php endif; ?>

      <?php if ($error): ?>
        <p class="errors" role="alert"><?= e($error) ?></p>
      <?php endif; ?>

      <form method="post" class="course-form">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" required
               value="<?= e($username) ?>" placeholder="Username">

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required placeholder="Password">

        <div class="form-actions">
          <button type="submit" class="button">Log in</button>
          <a href="register.php">No account yet? Register</a>
        </div>
      </form>
    </section>
  </main>
<?php require __DIR__ . '/footer.php'; ?>
