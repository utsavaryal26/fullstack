<?php
/*
  add.php - CREATE: add a new course (the "C" in CRUD).

  How it works:
    1st visit (GET)        -> show an empty form
    Form submitted (POST)  -> check everything
        errors?  -> show the form again WITH the messages and the typed values
        all good -> save the image, INSERT the course, go back to the list
*/
// Week 5: only logged-in users may use this page (sends others to login.php)
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';

$departments = getDepartments($pdo);
$errors = [];

// Starting values for an empty form
$course = ['name' => '', 'description' => '', 'departmentId' => '', 'level' => 'Beginner', 'weeks' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course = readCourseForm();
    $errors = validateCourse($course, $departments);

    // Check the image too (it is optional)
    $file = $_FILES['file'] ?? null;
    [$imageErrors, $mime] = checkUploadedImage($file);
    $errors = array_merge($errors, $imageErrors);

    // Only save the image once EVERYTHING else is valid
    $imageFile = null;
    if (!$errors && $mime !== null) {
        $imageFile = saveUploadedImage($file, $mime);
        if ($imageFile === null) {
            $errors[] = 'The image could not be saved.';
        }
    }

    if (!$errors) {
        try {
            // PREPARED STATEMENT: the SQL has :placeholders, and the values are
            // sent separately. The database never treats the values as SQL code,
            // so SQL injection is impossible.
            $stmt = $pdo->prepare(
                'INSERT INTO Course (CourseName, Description, DepartmentID, Level, LengthWeeks, CourseImage)
                 VALUES (:name, :description, :departmentId, :level, :weeks, :image)'
            );
            $stmt->execute([
                'name'         => $course['name'],
                'description'  => $course['description'] === '' ? null : $course['description'],
                'departmentId' => (int) $course['departmentId'],
                'level'        => $course['level'],
                'weeks'        => (int) $course['weeks'],
                'image'        => $imageFile,          // NULL when no file was chosen
            ]);

            // Redirect after a successful POST, so refreshing the page
            // does not submit the form (and add the course) a second time.
            header('Location: index.php?msg=added#courses');
            exit;
        } catch (PDOException $e) {
            deleteImageFile($imageFile);       // don't leave an unused image behind
            error_log($e->getMessage());
            $errors[] = 'The course could not be saved. Please try again.';
        }
    }
}

$pageTitle    = 'Add a course';
$buttonText   = 'Add course';
$currentImage = null;
require __DIR__ . '/header.php';
?>
  <main class="form-page">
    <section>
      <h1>Add a course</h1>
      <p class="section-intro">Fields marked <span class="required">*</span> are required.</p>
      <?php require __DIR__ . '/course-form.php'; ?>
    </section>
  </main>
<?php require __DIR__ . '/footer.php'; ?>
