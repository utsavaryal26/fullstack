<?php
/*
  edit.php - UPDATE: change an existing course (the "U" in CRUD).
  Opened from a card's Edit link, e.g. edit.php?id=3

  How it works:
    1. Read the id from the URL and check it is a real whole number
    2. Load that course from the database (stop if it doesn't exist)
    3. GET  -> show the form filled with the saved values
       POST -> validate like add.php, then UPDATE

  Week 6: the HTML is in views/edit.blade.php.
*/
// Week 5: only logged-in users may use this page (sends others to login.php)
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/blade.php';          // Week 6: load the template engine

// $_GET['id'] comes from the URL, so it could be anything: check it.
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, CourseName, Description, DepartmentID, Level, LengthWeeks, CourseImage
     FROM Course WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();        // one row, or false if not found

if (!$record) {
    http_response_code(404);
    exit('Course not found.');
}

$departments = getDepartments($pdo);
$errors = [];

// Fill the form with the saved values
$course = [
    'name'         => $record['CourseName'],
    'description'  => $record['Description'] ?? '',
    'departmentId' => (string) $record['DepartmentID'],
    'level'        => $record['Level'],
    'weeks'        => (string) $record['LengthWeeks'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course = readCourseForm();
    $errors = validateCourse($course, $departments);

    $file = $_FILES['file'] ?? null;
    [$imageErrors, $mime] = checkUploadedImage($file);
    $errors = array_merge($errors, $imageErrors);

    $imageFile = null;
    if (!$errors && $mime !== null) {
        $imageFile = saveUploadedImage($file, $mime);
        if ($imageFile === null) {
            $errors[] = 'The image could not be saved.';
        }
    }

    if (!$errors) {
        try {
            // COALESCE(:image, CourseImage) = "use the new image if there is one,
            // otherwise keep the current one". So no new file = image unchanged.
            $stmt = $pdo->prepare(
                'UPDATE Course
                 SET CourseName   = :name,
                     Description  = :description,
                     DepartmentID = :departmentId,
                     Level        = :level,
                     LengthWeeks  = :weeks,
                     CourseImage  = COALESCE(:image, CourseImage)
                 WHERE CourseID = :id'
            );
            $stmt->execute([
                'name'         => $course['name'],
                'description'  => $course['description'] === '' ? null : $course['description'],
                'departmentId' => (int) $course['departmentId'],
                'level'        => $course['level'],
                'weeks'        => (int) $course['weeks'],
                'image'        => $imageFile,
                'id'           => $id,
            ]);

            // A new image replaced the old one, so the old file is no longer needed
            if ($imageFile !== null) {
                deleteImageFile($record['CourseImage']);
            }

            header('Location: index.php?msg=updated#courses');
            exit;
        } catch (PDOException $e) {
            deleteImageFile($imageFile);
            error_log($e->getMessage());
            $errors[] = 'The course could not be saved. Please try again.';
        }
    }
}

// ---- Send the data to views/edit.blade.php (it shows the filled-in form)
echo $blade->run('edit', [
    'course'       => $course,
    'departments'  => $departments,
    'levels'       => COURSE_LEVELS,
    'errors'       => $errors,
    'buttonText'   => 'Save changes',
    'currentImage' => $record['CourseImage'],
    'courseName'   => $record['CourseName'],
]);
