{{--
  partials/course-card.blade.php - ONE course card.
  Used inside the loop on the home page:
    @include('partials.course-card', ['course' => $course])
  The array hands the partial its data, like an argument to a function.

  Double braces escape every value automatically (no htmlspecialchars needed).
--}}
<article class="course-card">
  @if (!empty($course['CourseImage']))
    <img src="uploads/{{ rawurlencode($course['CourseImage']) }}" alt="{{ $course['CourseName'] }} course image">
  @else
    <div class="no-image" aria-hidden="true">{{ mb_substr($course['CourseName'], 0, 1) }}</div>
  @endif

  <div class="card-body">
    @if (!empty($course['DepartmentName']))
      <p class="badge-dept">{{ $course['DepartmentName'] }}</p>
    @endif

    <h3>{{ $course['CourseName'] }}</h3>
    <p>{{ $course['Description'] ?? '' }}</p>

    <ul class="tags">
      <li>{{ $course['Level'] }}</li>
      <li>{{ formatDuration($course['LengthWeeks']) }}</li>
    </ul>

    {{-- Only logged-in users see Edit/Delete (auth_check.php is the real protection) --}}
    @if ($loggedIn)
      <p class="card-actions">
        <a href="edit.php?id={{ (int) $course['CourseID'] }}">Edit</a>
        <a href="delete.php?id={{ (int) $course['CourseID'] }}" class="link-danger">Delete</a>
      </p>
    @endif
  </div>
</article>
