<?php
/*
  =====================================================================
  functions.php - reusable functions for Study Corner (Week 4)
  Only functions here: no HTML output, no queries run on load.
  add.php and edit.php both use these, so the rules live in ONE place.
  =====================================================================
*/

// The only levels a course can have. Used by the form, the validation
// and the filter, so a visitor can never send any other value.
const COURSE_LEVELS = ['Beginner', 'Intermediate', 'Advanced'];

// Image upload rules
const MAX_IMAGE_SIZE = 2 * 1024 * 1024;          // 2 MB
const ALLOWED_IMAGE_TYPES = [                    // real file type => extension
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
];


/*
  formatDuration() - from Week 2: 1 -> "1 week", 6 -> "6 weeks"
*/
function formatDuration($weeks) {
    $weeks = (int) $weeks;
    return $weeks === 1 ? '1 week' : $weeks . ' weeks';
}


/*
  e() - short name for htmlspecialchars().
  Use it on EVERY value printed into the page, so text like <script> is shown
  as plain text instead of running (this stops XSS attacks).
*/
function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}


/*
  getDepartments() - all departments, for the drop-down list in the form.
  Returns: [DepartmentID => DepartmentName, ...]
*/
function getDepartments(PDO $pdo) {
    $stmt = $pdo->prepare('SELECT DepartmentID, DepartmentName FROM Department ORDER BY DepartmentName');
    $stmt->execute();
    // FETCH_KEY_PAIR turns the two columns into  ID => Name
    return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
}


/*
  readCourseForm() - reads the submitted form into one tidy array.
  trim() removes spaces at the start and end. "?? ''" gives an empty string
  when a field was not sent at all.
*/
function readCourseForm() {
    return [
        'name'         => trim($_POST['name'] ?? ''),
        'description'  => trim($_POST['description'] ?? ''),
        'departmentId' => trim($_POST['department_id'] ?? ''),
        'level'        => trim($_POST['level'] ?? ''),
        'weeks'        => trim($_POST['weeks'] ?? ''),
    ];
}


/*
  validateCourse() - checks the form values. Returns a list of error messages
  (an empty list means everything is valid). Never trust what a browser sends:
  someone can edit the form or send a request without the form at all.
*/
function validateCourse(array $course, array $departments) {
    $errors = [];

    // CourseName is VARCHAR(100) NOT NULL in the database
    if ($course['name'] === '' || mb_strlen($course['name']) > 100) {
        $errors[] = 'Course name is required and must be 100 characters or fewer.';
    }

    if (mb_strlen($course['description']) > 1000) {
        $errors[] = 'Description must be 1000 characters or fewer.';
    }

    // Must be a whole number AND a department that really exists (foreign key)
    $departmentId = filter_var($course['departmentId'], FILTER_VALIDATE_INT);
    if ($departmentId === false || !isset($departments[$departmentId])) {
        $errors[] = 'Please choose a department from the list.';
    }

    // Must be one of the fixed, safe values
    if (!in_array($course['level'], COURSE_LEVELS, true)) {
        $errors[] = 'Please choose a level from the list.';
    }

    // Whole number between 1 and 52
    $weeks = filter_var($course['weeks'], FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 52],
    ]);
    if ($weeks === false) {
        $errors[] = 'Length must be a whole number of weeks between 1 and 52.';
    }

    return $errors;
}


/*
  checkUploadedImage() - checks the optional image upload.
  Returns [errors, mimeType]. mimeType is null when no file was chosen.

  The REAL file type is read from the file's contents with finfo,
  NOT from its name or from what the browser claims, because both can be faked.
*/
function checkUploadedImage($file) {
    if ($file === null || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return [[], null];                       // no file chosen: that is allowed
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return [['The upload failed. Please try again.'], null];
    }
    if ($file['size'] > MAX_IMAGE_SIZE) {
        return [['File is too large (maximum 2 MB).'], null];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($file['tmp_name']);
    if (!isset(ALLOWED_IMAGE_TYPES[$mime])) {
        return [['Only JPG, PNG or WEBP images are allowed.'], null];
    }
    return [[], $mime];
}


/*
  saveUploadedImage() - moves the checked file into uploads/ with a NEW random
  name, e.g. "3f9a...c2.jpg". A random name means a visitor cannot choose the
  name (for example "index.php") or overwrite someone else's file.
  Returns the new file name, or null if it could not be saved.
*/
function saveUploadedImage($file, $mime) {
    $fileName = bin2hex(random_bytes(16)) . '.' . ALLOWED_IMAGE_TYPES[$mime];
    $path     = __DIR__ . '/uploads/' . $fileName;

    if (!move_uploaded_file($file['tmp_name'], $path)) {
        return null;
    }
    return $fileName;
}


/*
  deleteImageFile() - removes an image from uploads/ if it exists.
  basename() strips any folder part (like "../") so only uploads/ can be touched.
*/
function deleteImageFile($fileName) {
    if (empty($fileName)) {
        return;
    }
    $path = __DIR__ . '/uploads/' . basename($fileName);
    if (is_file($path)) {
        unlink($path);
    }
}
