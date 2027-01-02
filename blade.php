<?php
/*
  blade.php - loads the Blade template engine ONCE (Week 6).
  Every page that prints HTML adds:  require __DIR__ . '/blade.php';
  (after session_config.php and connect.php)

  How it works:
    - The PHP page does the work (queries, validation, redirects).
    - At the end it calls  echo $blade->run('view-name', [data]);
    - Blade takes views/view-name.blade.php, fills in the data and prints it.
    - The finished page is saved in cache/ so it is fast next time.
*/
require __DIR__ . '/vendor/autoload.php';

use eftec\bladeone\BladeOne;

$blade = new BladeOne(__DIR__ . '/views', __DIR__ . '/cache');

// share() gives these values to EVERY view, so the header can show
// the right menu without each page having to send it.
$blade->share('username', $_SESSION['username'] ?? null);
$blade->share('loggedIn', isset($_SESSION['user_id']));

// Written once here instead of typing the @ inside a view
$blade->share('contactEmail', 'np03cy5a260001@heraldcollege.edu.np');
