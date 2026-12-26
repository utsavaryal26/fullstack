<?php
/*
  delete.php - DELETE: remove a course (the "D" in CRUD).
  Opened from a card's Delete link, e.g. delete.php?id=3

  Opening the link only SHOWS an "Are you sure?" page. The course is deleted
  only when the visitor presses the button, which sends a POST request.
  (Never delete with a plain link: browsers and bots can open links
  automatically, which would delete data by accident.)
*/
// Week 5: only logged-in users may use this page (sends others to login.php)
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT CourseID, CourseName, CourseImage FROM Course WHERE CourseID = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    http_response_code(404);
    exit('Course not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM Course WHERE CourseID = :id');
        $del->execute(['id' => $id]);

        // The course is gone, so remove its image file too
        deleteImageFile($record['CourseImage']);

        header('Location: index.php?msg=deleted#courses');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());

        // Error code 23000 = a foreign key blocked it. Resource rows still point
        // to this course (Resource.CourseID), so MySQL refuses to delete it.
        // This is the foreign key from Week 3 protecting the data.
        if ($e->getCode() === '23000') {
            $error = 'This course still has learning resources linked to it, so it cannot be deleted.';
        } else {
            $error = 'This course could not be deleted. Please try again.';
        }
    }
}

$pageTitle = 'Delete ' . $record['CourseName'];
require __DIR__ . '/header.php';
?>
  <main class="form-page">
    <section>
      <h1>Delete course</h1>

      <?php if ($error): ?>
        <p class="errors" role="alert"><?= e($error) ?></p>
      <?php endif; ?>

      <p>Are you sure you want to delete <strong><?= e($record['CourseName']) ?></strong>?
         This cannot be undone.</p>

      <form method="post" class="form-actions">
        <button type="submit" class="button button-danger">Yes, delete</button>
        <a href="index.php#courses">Cancel</a>
      </form>
    </section>
  </main>
<?php require __DIR__ . '/footer.php'; ?>
