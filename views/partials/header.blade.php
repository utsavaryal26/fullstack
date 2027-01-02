{{--
  partials/header.blade.php - branding + menu on every page.
  $loggedIn and $username come from $blade->share() in blade.php.
  The menu follows the login: @if / @else shows different links.
--}}
<header class="site-header">
  <a href="index.php#home" class="brand">
    <span class="brand-mark" aria-hidden="true">SC</span>
    <span class="brand-text">
      <strong>Study Corner</strong>
      <small>Learning resources for students</small>
    </span>
  </a>

  <nav aria-label="Main navigation">
    <ul class="nav-links">
      <li><a href="index.php#home">Home</a></li>
      <li><a href="index.php#courses">Courses</a></li>
      <li><a href="index.php#resources">Resources</a></li>
      <li><a href="index.php#tips">Study Tips</a></li>
      <li><a href="index.php#contact">Contact</a></li>

      @if ($loggedIn)
        <li><a href="add.php">Add Course</a></li>
        <li class="nav-user">Hi, {{ $username }}</li>
        <li><a href="logout.php" class="nav-button">Logout</a></li>
      @else
        <li><a href="login.php">Login</a></li>
        <li><a href="register.php" class="nav-button">Register</a></li>
      @endif
    </ul>
  </nav>
</header>
