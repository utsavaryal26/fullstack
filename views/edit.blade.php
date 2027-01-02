{{-- edit.blade.php - UPDATE page. edit.php loads the course, checks and UPDATEs. --}}
@extends('layout')

{{-- Written as a block so the course name goes through the double braces
     and is escaped. A short one-line title section with a variable would
     print it RAW (unsafe). --}}
@section('title')
{{ 'Edit ' . $courseName }}
@endsection

@section('content')
  <main class="form-page">
    <section>
      <h1>Edit course</h1>
      <p class="section-intro">Fields marked <span class="required">*</span> are required.</p>
      @include('partials.course-form')
    </section>
  </main>
@endsection
