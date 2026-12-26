<?php
/*
  header.php - the top of EVERY page (head + site header + navigation).
  Each page sets $pageTitle first, then:  require __DIR__ . '/header.php';
  Changing the menu here changes it on every page at once.
*/
$pageTitle = $pageTitle ?? 'Study Corner';

// Week 5: is someone logged in? Every page starts the session before
// loading this file, so $_SESSION is available here.
$loggedIn    = isset($_SESSION['user_id']);
$currentUser = $_SESSION['username'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Study Corner: a student learning resource platform with courses, study materials, videos and study tips.">
  <title><?= e($pageTitle) ?> | Study Corner</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- HEADER: branding + navigation (Flexbox in style.css) -->
  <header class="site-header">
    <a href="index.php#home" class="brand">
      <span class="brand-mark" aria-hidden="true">SC</span>
      <span class="brand-text">
        <strong>Study Corner</strong>
        <small>Learning resources for students</small>
      </span>
    </a>

    <nav aria-label="Main navigation">
      <!-- Links start with index.php so they also work from add.php, edit.php... -->
      <ul class="nav-links">
        <li><a href="index.php#home">Home</a></li>
        <li><a href="index.php#courses">Courses</a></li>
        <li><a href="index.php#resources">Resources</a></li>
        <li><a href="index.php#tips">Study Tips</a></li>
        <li><a href="index.php#contact">Contact</a></li>

        <!-- Week 5: different links for logged-in and logged-out visitors -->
        <?php if ($loggedIn): ?>
          <li><a href="add.php">Add Course</a></li>
          <li class="nav-user">Hi, <?= e($currentUser) ?></li>
          <li><a href="logout.php" class="nav-button">Logout</a></li>
        <?php else: ?>
          <li><a href="login.php">Login</a></li>
          <li><a href="register.php" class="nav-button">Register</a></li>
        <?php endif; ?>
      </ul>
    </nav>
  </header>
