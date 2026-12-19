<?php
/*
  header.php - the top of EVERY page (head + site header + navigation).
  Each page sets $pageTitle first, then:  require __DIR__ . '/header.php';
  Changing the menu here changes it on every page at once.
*/
$pageTitle = $pageTitle ?? 'Study Corner';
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
        <li><a href="add.php">Add Course</a></li>
        <li><a href="index.php#resources">Resources</a></li>
        <li><a href="index.php#media">Media</a></li>
        <li><a href="index.php#tips">Study Tips</a></li>
        <li><a href="index.php#contact">Contact</a></li>
      </ul>
    </nav>
  </header>
