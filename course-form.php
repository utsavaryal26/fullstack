<?php
/*
  course-form.php - the course form, shared by add.php and edit.php.
  Before including it, the page sets:
    $course       - the values to show in the boxes (empty for add, saved values for edit)
    $departments  - [DepartmentID => DepartmentName] for the drop-down
    $errors       - list of error messages (empty if none)
    $buttonText   - "Add course" or "Save changes"
    $currentImage - (edit only) the current image file name, or null

  Every value printed back into the form goes through e(), so the visitor's
  typing is kept after an error, but can never break the page.
*/
?>
<?php if ($errors): ?>
  <ul class="errors" role="alert">
    <?php foreach ($errors as $error): ?>
      <li><?= e($error) ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>

<!-- method="post": the data is sent in the request body, not in the URL.
     enctype="multipart/form-data": REQUIRED for file uploads to work. -->
<form method="post" enctype="multipart/form-data" class="course-form">

  <label for="name">Course name <span class="required">*</span></label>
  <input type="text" id="name" name="name" maxlength="100" required
         value="<?= e($course['name']) ?>">

  <label for="department_id">Department <span class="required">*</span></label>
  <!-- "selected" keeps the chosen option after an error or when editing -->
  <select id="department_id" name="department_id" required>
    <option value="">Choose a department</option>
    <?php foreach ($departments as $id => $departmentName): ?>
      <option value="<?= (int) $id ?>" <?= (string) $id === (string) $course['departmentId'] ? 'selected' : '' ?>>
        <?= e($departmentName) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <div class="form-row">
    <div>
      <label for="level">Level <span class="required">*</span></label>
      <select id="level" name="level" required>
        <?php foreach (COURSE_LEVELS as $level): ?>
          <option value="<?= e($level) ?>" <?= $level === $course['level'] ? 'selected' : '' ?>><?= e($level) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label for="weeks">Length (weeks) <span class="required">*</span></label>
      <input type="number" id="weeks" name="weeks" min="1" max="52" required
             value="<?= e($course['weeks']) ?>">
    </div>
  </div>

  <label for="description">Description</label>
  <textarea id="description" name="description" rows="4" maxlength="1000"><?= e($course['description']) ?></textarea>

  <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
  <?php if (!empty($currentImage)): ?>
    <p class="current-image">
      <img src="uploads/<?= rawurlencode($currentImage) ?>" alt="Current course image">
      <span>Current image. Choose a new file to replace it, or leave empty to keep it.</span>
    </p>
  <?php endif; ?>
  <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

  <div class="form-actions">
    <button type="submit" class="button"><?= e($buttonText) ?></button>
    <a href="index.php#courses">Cancel</a>
  </div>
</form>
