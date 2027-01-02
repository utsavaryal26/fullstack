<?php
/*
  =====================================================================
  index.php - READ: the main page (the "R" in CRUD)
  Week 4: the courses come from the MySQL database, with search,
  filter and pagination.
  Week 6: this file only does the WORK. The HTML lives in
  views/home.blade.php, and the last line sends the data there.

  Order: 1. connect  2. read the search/filter/page from the URL
         3. build a SAFE query  4. run it  5. send the data to the view
  =====================================================================
*/
// Week 5: start the (safe) session so the page knows who is logged in
require_once __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/blade.php';          // Week 6: load the template engine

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

// ---- Pagination links: built here, so the view only has to print them.
//      http_build_query() keeps the search and filter in every link.
$pageLinks = [];
for ($i = 1; $i <= $totalPages; $i++) {
    $linkParams = ['page' => $i];
    if ($search !== '') { $linkParams['q'] = $search; }
    if ($filter !== '') { $linkParams['filter'] = $filter; }

    $pageLinks[] = [
        'number'  => $i,
        'url'     => 'index.php?' . http_build_query($linkParams) . '#courses',
        'current' => $i === $page,
    ];
}

// ---- 5. Send ONLY the data the view needs. Each key becomes a variable
//         in views/home.blade.php (for example 'courses' -> $courses).
echo $blade->run('home', [
    'courses'   => $rows,
    'stats'     => $stats,
    'search'    => $search,
    'filter'    => $filter,
    'levels'    => COURSE_LEVELS,
    'pageLinks' => $pageLinks,
    'message'   => $message,
]);
