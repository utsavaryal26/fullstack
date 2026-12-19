<?php
/*
  =====================================================================
  WEEK 2: PHP SECTION (runs on the server BEFORE the page is sent)

  Order (from the lecture): 1. load functions  2. data  3. use the logic
  The HTML further down only DISPLAYS what is prepared here.
  =====================================================================
*/

// 1. LOAD THE FUNCTION LIBRARY
// require_once = load this file, and STOP with an error if it is missing
// (the page cannot work without its functions). The "_once" part means:
// if it was already loaded, do not load it again.
require_once 'functions.php';

// Workshop test: loading it a SECOND time causes no
// "function already defined" error, because require_once skips it.
require_once 'functions.php';


// 2. THE DATA: all courses stored in ONE multi-dimensional array.
// - The outer [ ] is the LIST of courses (an indexed array: 0, 1, 2...).
// - Each inner [ ] is ONE course (an associative array: named keys).
// - Every course uses the SAME keys, so the loop can treat them all the same.
// - "category" is itself an array holding the Level and Length.
$featuredCourses = [
    [
        "title"       => "Web Development",
        "description" => "Learn how websites are built using semantic HTML and modern CSS, including Flexbox, Grid and responsive design for every screen size.",
        "image"       => "images/Web.jpg",
        "alt"         => "Browser window with a code symbol representing web development",
        "category"    => ["Level" => "Beginner", "Length" => "6 weeks"],
        "featured"    => true      // true = show this card bigger, with a badge
    ],
    [
        "title"       => "Data Basics",
        "description" => "Read charts and tables with confidence and spot patterns in data.",
        "image"       => "images/Data.jpg",
        "alt"         => "Bar chart representing data basics",
        "category"    => ["Level" => "Beginner", "Length" => "4 weeks"],
        "featured"    => false
    ],
    [
        "title"       => "Database Design",
        "description" => "Plan tables, keys and relationships, then query them with SQL.",
        "image"       => "images/database.jpg",
        "alt"         => "Database cylinder icon representing database design",
        "category"    => ["Level" => "Intermediate", "Length" => "5 weeks"],
        "featured"    => false
    ],
    [
        "title"       => "Git & GitHub",
        "description" => "Track your code, commit often and push your projects online.",
        "image"       => "images/git.jpg",
        "alt"         => "Branch diagram representing Git and GitHub version control",
        "category"    => ["Level" => "Beginner", "Length" => "2 weeks"],
        "featured"    => false
    ],
    [
        "title"       => "Study Skills",
        "description" => "Take better notes, plan your week and prepare for exams.",
        "image"       => "images/Study.jpg",
        "alt"         => "Graduation cap representing study skills",
        "category"    => ["Level" => "Intermediate", "Length" => "1 week"],
        "featured"    => false
    ]
];


// 3. USE THE FUNCTIONS (from functions.php) to prepare what the page shows.
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner"); // array_filter: keep some
$courseSummaries = getCourseSummaries($featuredCourses);            // array_map: change each one
$totalWeeks      = getTotalWeeks($featuredCourses);                 // array_reduce: add them up

// A note on htmlspecialchars(), used below when printing:
// it turns special characters like & < > " into safe HTML codes, so text
// such as "Git & GitHub" displays correctly and nobody can inject HTML.
?>
<!DOCTYPE html>
<!-- The line above tells the browser this is a modern HTML5 page.
     It must always be the very first line. -->

<!--
  =====================================================================
  Study Corner - Student Learning Resource Platform
  Week 2 Workshop (5CS045 Full Stack Web Development)
  Week 1: HTML + CSS.  Week 2: courses now come from a PHP array.

  This file is the STRUCTURE of the page (what is on it).
  style.css is the DESIGN of the page (how it looks).

  The page is built from these big blocks, top to bottom:
    1. <header>  - logo + navigation menu
    2. <div class="layout"> - holds <main> and <aside> side by side
         <main>  - the main content (hero, courses, resources, media, tips)
         <aside> - the sidebar (announcements, upcoming dates)
    3. <footer>  - about, quick links, contact, copyright
  =====================================================================
-->

<!-- lang="en" tells browsers and screen readers the page is in English -->
<html lang="en">

<!-- =====================================================================
     <head> = information ABOUT the page. Nothing here shows on the page.
     ===================================================================== -->
<head>
  <!-- Character set: lets the page show all letters and symbols correctly -->
  <meta charset="UTF-8">

  <!-- VERY IMPORTANT for responsive design: makes phones use their real
       screen width instead of pretending to be a desktop screen.
       Without this line, the media queries in style.css would not work on phones. -->
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Short summary of the page, used by search engines like Google -->
  <meta name="description" content="Study Corner: a student learning resource platform with courses, study materials, videos and study tips.">

  <!-- Text shown on the browser tab -->
  <title>Study Corner | Student Learning Resource Platform</title>

  <!-- Connects this page to the CSS file that styles it -->
  <link rel="stylesheet" href="style.css">
</head>

<!-- =====================================================================
     <body> = everything you actually SEE on the page
     ===================================================================== -->
<body>

  <!-- =================================================================
       1. HEADER - website branding (logo) + navigation menu
       Semantic tag <header>: tells the browser "this is the top of the page".
       In CSS it uses FLEXBOX: stacked on phones, logo-left / menu-right on
       tablet and desktop.
       ================================================================= -->
  <header class="site-header">

    <!-- The logo. It is a link (<a>) so clicking it scrolls back to the top.
         href="#home" means "go to the element with id="home" on this page". -->
    <a href="#home" class="brand">
      <!-- The orange "SC" square. aria-hidden="true" hides it from screen
           readers because it is only decoration. -->
      <span class="brand-mark" aria-hidden="true">SC</span>
      <span class="brand-text">
        <strong>Study Corner</strong>
        <small>Learning resources for students</small>
      </span>
    </a>

    <!-- Semantic tag <nav>: marks this as the main navigation menu.
         aria-label gives it a name for screen readers. -->
    <nav aria-label="Main navigation">
      <!-- The menu is a list (<ul>) of links. Each link jumps to a section
           further down the page using its id (for example #courses). -->
      <ul class="nav-links">
        <li><a href="#home">Home</a></li>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#overview">Overview</a></li>
        <li><a href="#resources">Resources</a></li>
        <li><a href="#media">Media</a></li>
        <li><a href="#tips">Study Tips</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>
  </header>

  <!-- =================================================================
       2. PAGE LAYOUT - a wrapper that holds <main> and <aside>.
       It is a <div> (not a semantic tag) because it is ONLY used for
       styling: CSS GRID puts main (75%) and the sidebar (25%) side by side
       on desktop, and stacks them on phones and tablets.
       ================================================================= -->
  <div class="layout">

    <!-- Semantic tag <main>: the main, unique content of this page.
         There should only be ONE <main> per page. -->
    <main>

      <!-- ---------------------------------------------------------------
           HERO SECTION - the big welcome area at the top.
           id="home" is what the "Home" menu link jumps to.
           CSS uses FLEXBOX: image above text on phones, side by side on
           tablet and desktop.
           --------------------------------------------------------------- -->
      <section id="home" class="hero">

        <!-- <figure> groups an image with its caption (<figcaption>) -->
        <figure class="hero-image">
          <!-- alt text describes the image for screen readers and shows
               if the image fails to load -->
          <img src="images/hero.jpg" alt="Illustration of an open book with the words Learn something new every day">
          <figcaption>Free learning materials, all in one place.</figcaption>
        </figure>

        <!-- A <div> is fine here: it only groups the text for layout -->
        <div class="hero-text">
          <p class="eyebrow">Welcome, learner</p>
          <!-- <h1> = the most important heading on the page (use only one) -->
          <h1>Everything you need to study smarter</h1>
          <p>Study Corner brings together short courses, trusted learning resources,
             videos and practical study tips, so you spend less time searching and
             more time learning.</p>
          <!-- A link styled to look like a button (see .button in CSS) -->
          <a href="#courses" class="button">Browse courses</a>
        </div>
      </section>

      <!-- ---------------------------------------------------------------
           COURSES SECTION - course cards in a CSS GRID.
           Phone: 1 column | Tablet: 2 columns | Desktop: 3 columns.
           --------------------------------------------------------------- -->
      <section id="courses">
        <!-- <h2> = a section heading (one level below <h1>) -->
        <h2>Courses</h2>
        <p class="section-intro">Pick a course that matches your level. Each course includes notes,
           practice tasks and a short quiz.</p>

        <!-- This div is the GRID container. Instead of writing 5 cards by hand,
             PHP's foreach loop repeats ONE card template for every course
             in the $featuredCourses array.

             - The "php" tags (less-than, question mark, php) run PHP code.
             - The short "equals" tags (less-than, question mark, =) PRINT a
               value onto the page (the same as echo).
             - foreach ... endforeach repeats the HTML in between.
             NOTE: PHP still runs inside HTML comments, so real PHP tags must
             never be written inside a comment like this one. -->
        <div class="course-grid">

          <?php foreach ($featuredCourses as $course): ?>
            <!-- Each time round the loop, $course is ONE course's array.
                 If "featured" is true, add the extra class "featured" so the
                 card spans 2 grid columns (see .featured in style.css). -->
            <article class="course-card<?= $course["featured"] ? " featured" : "" ?>">
              <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
              <div class="card-body">
                <?php if ($course["featured"]): ?>
                  <p class="badge">Most popular</p>
                <?php endif; ?>
                <h3><?= htmlspecialchars($course["title"]) ?></h3>
                <p><?= htmlspecialchars($course["description"]) ?></p>
                <!-- Level and Length come from the inner "category" array -->
                <ul class="tags">
                  <li><?= htmlspecialchars($course["category"]["Level"]) ?></li>
                  <li><?= htmlspecialchars($course["category"]["Length"]) ?></li>
                </ul>
              </div>
            </article>
          <?php endforeach; ?>

        </div> <!-- end of .course-grid -->
      </section> <!-- end of #courses -->

      <!-- ---------------------------------------------------------------
           WEEK 2: BEGINNER COURSES (array_filter)
           $beginnerCourses was made at the top with getCoursesByLevel(),
           which uses array_filter to KEEP ONLY the "Beginner" courses.
           The loop below is the same card template, but without the
           "featured" styling, so all cards are the same size here.
           --------------------------------------------------------------- -->
      <section id="beginner">
        <h2>Beginner Courses</h2>
        <p class="section-intro">New to the subject? Start with one of these.</p>

        <div class="course-grid">
          <?php foreach ($beginnerCourses as $course): ?>
            <article class="course-card">
              <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
              <div class="card-body">
                <h3><?= htmlspecialchars($course["title"]) ?></h3>
                <p><?= htmlspecialchars($course["description"]) ?></p>
                <ul class="tags">
                  <li><?= htmlspecialchars($course["category"]["Level"]) ?></li>
                  <li><?= htmlspecialchars($course["category"]["Length"]) ?></li>
                </ul>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <!-- ---------------------------------------------------------------
           WEEK 2: COURSES AT A GLANCE (array_map + array_reduce)
           $courseSummaries = one "Title (Length)" line per course (array_map)
           $totalWeeks      = all course lengths added up (array_reduce)
           formatDuration() turns the number into "18 weeks" / "1 week".
           --------------------------------------------------------------- -->
      <section id="overview">
        <h2>Courses at a Glance</h2>

        <ul class="summary-list">
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?= htmlspecialchars($summary) ?></li>
          <?php endforeach; ?>
        </ul>

        <p class="total-time">Total study time: <strong><?= formatDuration($totalWeeks) ?></strong></p>
      </section>

      <!-- ---------------------------------------------------------------
           LEARNING RESOURCES SECTION - three boxes of useful links.
           CSS uses FLEXBOX with flex-wrap: the boxes sit in a row and
           wrap onto new lines on smaller screens.
           --------------------------------------------------------------- -->
      <section id="resources">
        <h2>Learning Resources</h2>
        <p class="section-intro">Trusted websites we recommend for practice and reference.</p>

        <div class="resource-list">
          <article class="resource">
            <h3>Documentation</h3>
            <ul>
              <!-- target="_blank" opens the link in a NEW TAB.
                   rel="noopener" is a safety setting that goes with it. -->
              <li><a href="https://www.w3schools.com/" target="_blank" rel="noopener">W3Schools</a></li>
              <li><a href="https://developer.mozilla.org/" target="_blank" rel="noopener">MDN Web Docs</a></li>
              <li><a href="https://www.php.net/" target="_blank" rel="noopener">PHP Manual</a></li>
            </ul>
          </article>

          <article class="resource">
            <h3>Practice Games</h3>
            <ul>
              <li><a href="https://flexboxfroggy.com/" target="_blank" rel="noopener">Flexbox Froggy</a></li>
              <li><a href="https://cssgridgarden.com/" target="_blank" rel="noopener">CSS Grid Garden</a></li>
            </ul>
          </article>

          <article class="resource">
            <h3>Guides</h3>
            <ul>
              <li><a href="https://css-tricks.com/snippets/css/a-guide-to-flexbox/" target="_blank" rel="noopener">A Complete Guide to Flexbox</a></li>
              <li><a href="https://css-tricks.com/snippets/css/complete-guide-grid/" target="_blank" rel="noopener">A Complete Guide to Grid</a></li>
            </ul>
          </article>
        </div>
      </section>

      <!-- ---------------------------------------------------------------
           MEDIA SECTION - one HTML5 video and one HTML5 audio player.
           CSS GRID puts them side by side on tablet/desktop and stacks
           them on phones.
           --------------------------------------------------------------- -->
      <section id="media">
        <h2>Watch and Listen</h2>

        <div class="media-grid">

          <!-- VIDEO inside a <figure> so it can have a caption -->
          <figure>
            <!-- controls = show play/pause/volume buttons
                 preload="metadata" = only load the length at first, not the
                 whole video, so the page loads faster
                 poster = the picture shown before the video starts -->
            <video controls preload="metadata" poster="images/webdep.jpg">
              <!-- <source> points to the video file. type tells the browser
                   the format so it can check it can play it. -->
              <source src="media/intro.mp4" type="video/mp4">
              <!-- This text only appears in very old browsers that cannot
                   play video -->
              Your browser does not support the video tag.
            </video>
            <figcaption>Video: a quick introduction to Study Corner.</figcaption>
          </figure>

          <!-- AUDIO inside a <figure> with a caption -->
          <figure>
            <div class="audio-card">
              <h3>Focus Sounds</h3>
              <p>Calm background sound to help you concentrate during a study session.</p>
              <audio controls preload="metadata">
                <!-- TWO sources: the browser plays the first one it
                     supports. MP3 works almost everywhere; OGG is a backup. -->
                <source src="media/focus.mp3" type="audio/mpeg">
                <source src="media/focus.ogg" type="audio/ogg">
                Your browser does not support the audio element.
              </audio>
            </div>
            <figcaption>Audio: 30-second focus soundtrack.</figcaption>
          </figure>
        </div>
      </section>

      <!-- ---------------------------------------------------------------
           STUDY TIPS SECTION - an ordered (numbered) list.
           <ol> = numbered list, <ul> = bullet list.
           --------------------------------------------------------------- -->
      <section id="tips">
        <h2>Study Tips</h2>
        <ol class="tips-list">
          <!-- <strong> makes text bold AND marks it as important -->
          <li><strong>Work in short blocks.</strong> Study for 25 to 35 minutes, then take a 5-minute break.</li>
          <li><strong>Practise, don't just read.</strong> Build small examples to test what you learn.</li>
          <li><strong>Limit distractions.</strong> Put your phone away and stop doomscrolling.</li>
          <li><strong>Look after yourself.</strong> Drink enough water and get enough sleep.</li>
        </ol>
      </section>

    </main> <!-- end of main content -->

    <!-- =================================================================
         SIDEBAR - semantic tag <aside> = extra information related to the
         page but not the main content.
         Desktop: on the right (25% width).
         Tablet: under the main content, two boxes side by side.
         Phone: under the main content, stacked.
         ================================================================= -->
    <aside>
      <section class="side-block">
        <h2>Announcements</h2>

        <!-- Each announcement is its own <article> -->
        <article class="announcement">
          <h3>New course added</h3>
          <p>Git &amp; GitHub is now available for all students.</p>
        </article>

        <article class="announcement">
          <h3>Reminder</h3>
          <p>Stay consistent with your daily learning goals.</p>
        </article>

        <article class="announcement">
          <h3>Keep learning!</h3>
          <p>Every day is a new opportunity to learn something better.</p>
        </article>
      </section>

      <section class="side-block">
        <h2>Upcoming</h2>
        <!-- Each list item uses FLEXBOX to line up the blue week label
             and the text on one row -->
        <ul class="deadlines">
          <li><span>Week 2</span> Workshop submission</li>
          <li><span>Week 7</span> Practical exam</li>
          <li><span>Week 13</span> Final project demo</li>
        </ul>
      </section>
    </aside>

  </div> <!-- end of .layout -->

  <!-- =================================================================
       3. FOOTER - semantic tag <footer> = the bottom of the page.
       id="contact" is what the "Contact" menu link jumps to.
       CSS GRID: 1 column on phones, 3 columns on tablet and desktop.
       The copyright line spans across all columns (grid-column: 1 / -1).
       ================================================================= -->
  <footer id="contact" class="site-footer">
    <div class="footer-grid">
      <section>
        <h2>Study Corner</h2>
        <p>A student learning resource platform built with HTML, CSS and PHP.</p>
      </section>

      <section>
        <h2>Quick Links</h2>
        <ul>
          <li><a href="#courses">Courses</a></li>
          <li><a href="#resources">Resources</a></li>
          <li><a href="#tips">Study Tips</a></li>
        </ul>
      </section>

      <section>
        <h2>Contact</h2>
        <!-- mailto: opens the visitor's email app with this address filled in -->
        <p><a href="mailto:np03cy5a260001@heraldcollege.edu.np">np03cy5a260001@heraldcollege.edu.np</a></p>
        <p>Herald College Kathmandu</p>
      </section>

      <!-- &copy; is how you write the © symbol in HTML -->
      <p class="copyright">&copy; 2026 Study Corner. Built for 5CS045 Full Stack Web Development, Week 2.</p>
    </div>
  </footer>

</body>
</html>
