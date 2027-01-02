{{--
  partials/course-form.blade.php - the course form, shared by add and edit.
  It receives: $course (the values), $departments, $levels, $errors,
  $buttonText and $currentImage.
  The typed values are sent back, so the form keeps them after an error.
--}}
@if ($errors)
  <ul class="errors" role="alert">
    @foreach ($errors as $error)
      <li>{{ $error }}</li>
    @endforeach
  </ul>
@endif

<form method="post" enctype="multipart/form-data" class="course-form">

  <label for="name">Course name <span class="required">*</span></label>
  <input type="text" id="name" name="name" maxlength="100" required value="{{ $course['name'] }}">

  <label for="department_id">Department <span class="required">*</span></label>
  <select id="department_id" name="department_id" required>
    <option value="">Choose a department</option>
    @foreach ($departments as $id => $departmentName)
      <option value="{{ (int) $id }}" {{ (string) $id === (string) $course['departmentId'] ? 'selected' : '' }}>{{ $departmentName }}</option>
    @endforeach
  </select>

  <div class="form-row">
    <div>
      <label for="level">Level <span class="required">*</span></label>
      <select id="level" name="level" required>
        @foreach ($levels as $level)
          <option value="{{ $level }}" {{ $level === $course['level'] ? 'selected' : '' }}>{{ $level }}</option>
        @endforeach
      </select>
    </div>
    <div>
      <label for="weeks">Length (weeks) <span class="required">*</span></label>
      <input type="number" id="weeks" name="weeks" min="1" max="52" required value="{{ $course['weeks'] }}">
    </div>
  </div>

  <label for="description">Description</label>
  <textarea id="description" name="description" rows="4" maxlength="1000">{{ $course['description'] }}</textarea>

  <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
  @if (!empty($currentImage))
    <p class="current-image">
      <img src="uploads/{{ rawurlencode($currentImage) }}" alt="Current course image">
      <span>Current image. Choose a new file to replace it, or leave empty to keep it.</span>
    </p>
  @endif
  <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

  <div class="form-actions">
    <button type="submit" class="button">{{ $buttonText }}</button>
    <a href="index.php#courses">Cancel</a>
  </div>
</form>
