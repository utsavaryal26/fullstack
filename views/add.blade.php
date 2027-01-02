{{-- add.blade.php - CREATE page. add.php does the checks and the INSERT. --}}
@extends('layout')

@section('title', 'Add a course')

@section('content')
  <main class="form-page">
    <section>
      <h1>Add a course</h1>
      <p class="section-intro">Fields marked <span class="required">*</span> are required.</p>
      @include('partials.course-form')
    </section>
  </main>
@endsection
