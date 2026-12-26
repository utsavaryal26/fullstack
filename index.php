<?php
/*
  =====================================================================
  index.php - READ: the main page (the "R" in CRUD)
  Week 4: the courses now come from the MySQL database instead of a
  PHP array. Visitors can search by name, filter by level and move
  between pages.

  Order: 1. connect  2. read the search/filter/page from the URL
         3. build a SAFE query  4. run it  5. show the HTML
  =====================================================================
*/
// Week 5: start the (safe) session so the page knows who is logged in
require_once __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';

$loggedIn = isset($_SESSION['user_id']);

// ---- 2. Read what the visitor asked for (from the URL, e.g. index.php?q=web&filter=Beginner&page=2)
$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page   = max(1, (int) ($_GET['page'] ?? 1));   // (int) turns anything odd into a number
$perPage = 3;                                     // 3 cards per page (one row on desktop), so there is a page 2 to test

// Only accept a level from the fixed list. Anything else is ignored.
if (!in_array($filter, COURSE_LEVELS, true)) {
    $filter = '';
}

// ---- 3. Build the WHERE part step by step. Values go into $params,
//         never straight into the SQL text (that would allow SQL injection).
$where  = [];
$params = [];

if ($search !== '') {
    $where[] = 'c.CourseName LIKE :search';        // LIKE '%web%' = "contains web"
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'c.Level = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
// LEFT JOIN Department: shows the department name on each card (Week 3 JOIN!)
$fromSql  = ' FROM Course c LEFT JOIN Department d ON c.DepartmentID = d.DepartmentID';

// ---- 4a. How many courses match? (needed to know how many pages there are)
$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();

$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page       = min($page, $totalPages);            // page 99 -> the last real page
$offset     = ($page - 1) * $perPage;             // page 2 -> skip the first 4

// ---- 4b. Get just the courses for THIS page
$sql = 'SELECT c.CourseID, c.CourseName, c.Description, c.CourseImage,
               c.Level, c.LengthWeeks, d.DepartmentName'
     . $fromSql . $whereSql
     . ' ORDER BY c.CourseID DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
// LIMIT and OFFSET must be sent as numbers (PARAM_INT), not text
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

// ---- 4c. Totals for ALL courses, using SQL aggregate functions (Week 3)
$stats = $pdo->query('SELECT COUNT(*) AS courses, COALESCE(SUM(LengthWeeks), 0) AS weeks FROM Course')->fetch();

// ---- Message after add / edit / delete (only these three are allowed)
$messages = [
    'added'   => 'Course added.',
    'updated' => 'Course updated.',
    'deleted' => 'Course deleted.',
];
$message = $messages[$_GET['msg'] ?? ''] ?? '';

$pageTitle = 'Student Learning Resource Platform';
require __DIR__ . '/header.php';
?>

  <!-- PAGE LAYOUT: main content + sidebar (CSS Grid) -->
  <div class="layout">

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
           COURSES SECTION: from the database (Week 4)
           --------------------------------------------------------------- -->
      <section id="courses">
        <div class="section-head">
          <h2>Courses</h2>
          <?php if ($loggedIn): ?>
            <a href="add.php" class="button">+ Add course</a>
          <?php else: ?>
            <a href="login.php" class="button">Log in to add courses</a>
          <?php endif; ?>
        </div>
        <p class="section-intro">
          <?= (int) $stats['courses'] ?> courses, <?= e(formatDuration($stats['weeks'])) ?> of study in total.
        </p>

        <?php if ($message): ?>
          <p class="notice" role="status"><?= e($message) ?></p>
        <?php endif; ?>

        <!-- SEARCH + FILTER. method="get" puts the choices in the URL
             (index.php?q=web&filter=Beginner), so a search can be bookmarked or shared. -->
        <form method="get" action="index.php#courses" class="search-form">
          <label for="q" class="visually-hidden">Search courses</label>
          <input type="search" id="q" name="q" placeholder="Search courses" value="<?= e($search) ?>">

          <label for="filter" class="visually-hidden">Level</label>
          <select id="filter" name="filter">
            <option value="">All levels</option>
            <?php foreach (COURSE_LEVELS as $level): ?>
              <option value="<?= e($level) ?>" <?= $level === $filter ? 'selected' : '' ?>><?= e($level) ?></option>
            <?php endforeach; ?>
          </select>

          <button type="submit" class="button">Search</button>
          <a href="index.php#courses">Reset</a>
        </form>

        <?php if (!$rows): ?>
          <p class="empty">No courses found.</p>
        <?php endif; ?>

        <!-- One card template, repeated for every row the database returned -->
        <div class="course-grid">
          <?php foreach ($rows as $row): ?>
            <article class="course-card">
              <?php if (!empty($row['CourseImage'])): ?>
                <!-- rawurlencode() makes the file name safe inside a URL -->
                <img src="uploads/<?= rawurlencode($row['CourseImage']) ?>" alt="<?= e($row['CourseName']) ?> course image">
              <?php else: ?>
                <div class="no-image" aria-hidden="true"><?= e(mb_substr($row['CourseName'], 0, 1)) ?></div>
              <?php endif; ?>

              <div class="card-body">
                <?php if (!empty($row['DepartmentName'])): ?>
                  <p class="badge-dept"><?= e($row['DepartmentName']) ?></p>
                <?php endif; ?>
                <h3><?= e($row['CourseName']) ?></h3>
                <p><?= e($row['Description'] ?? '') ?></p>
                <ul class="tags">
                  <li><?= e($row['Level']) ?></li>
                  <li><?= e(formatDuration($row['LengthWeeks'])) ?></li>
                </ul>
                <!-- (int) guarantees the id in the link is only a number -->
                <!-- Week 5: only logged-in users see Edit/Delete.
                     (Hiding links is just for convenience: auth_check.php
                     on edit.php and delete.php is what really protects them.) -->
                <?php if ($loggedIn): ?>
                  <p class="card-actions">
                    <a href="edit.php?id=<?= (int) $row['CourseID'] ?>">Edit</a>
                    <a href="delete.php?id=<?= (int) $row['CourseID'] ?>" class="link-danger">Delete</a>
                  </p>
                <?php endif; ?>
              </div>
            </article>
          <?php endforeach; ?>
        </div>

        <!-- PAGINATION: one link per page. http_build_query() keeps the
             search and filter in each link, so page 2 shows page 2 OF THE RESULTS. -->
        <?php if ($totalPages > 1): ?>
          <nav class="pagination" aria-label="Course pages">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
              <?php
                $linkParams = ['page' => $i];
                if ($search !== '') { $linkParams['q'] = $search; }
                if ($filter !== '') { $linkParams['filter'] = $filter; }
                $url = 'index.php?' . http_build_query($linkParams) . '#courses';
              ?>
              <?php if ($i === $page): ?>
                <span class="current" aria-current="page"><?= $i ?></span>
              <?php else: ?>
                <a href="<?= e($url) ?>"><?= $i ?></a>
              <?php endif; ?>
            <?php endfor; ?>
          </nav>
        <?php endif; ?>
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

<?php require __DIR__ . '/footer.php'; ?>
