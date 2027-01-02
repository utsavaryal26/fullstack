{{--
  delete.blade.php - the "Are you sure?" page.
  The course is only deleted when the button sends a POST (in delete.php).
--}}
@extends('layout')

{{-- Written as a block so the course name goes through the double braces
     and is escaped. A short one-line title section with a variable would
     print it RAW (unsafe). --}}
@section('title')
{{ 'Delete ' . $courseName }}
@endsection

@section('content')
  <main class="form-page">
    <section>
      <h1>Delete course</h1>

      @if ($error)
        <p class="errors" role="alert">{{ $error }}</p>
      @endif

      <p>Are you sure you want to delete <strong>{{ $courseName }}</strong>? This cannot be undone.</p>

      <form method="post" class="form-actions">
        <button type="submit" class="button button-danger">Yes, delete</button>
        <a href="index.php#courses">Cancel</a>
      </form>
    </section>
  </main>
@endsection
