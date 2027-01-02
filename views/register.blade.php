{{-- register.blade.php - the register form. register.php hashes and saves. --}}
@extends('layout')

@section('title', 'Register')

@section('content')
  <main class="form-page">
    <section>
      <h1>Create an account</h1>
      <p class="section-intro">Register to add, edit and delete courses.</p>

      @if ($error)
        <p class="errors" role="alert">{{ $error }}</p>
      @endif

      <form method="post" class="course-form">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" maxlength="50" required value="{{ $typedUsername }}" placeholder="Username">

        <label for="password">Password (at least 8 characters)</label>
        <input type="password" id="password" name="password" required placeholder="Password">

        <div class="form-actions">
          <button type="submit" class="button">Register</button>
          <a href="login.php">Already have an account? Log in</a>
        </div>
      </form>
    </section>
  </main>
@endsection
