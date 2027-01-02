{{-- login.blade.php - the login form. login.php checks the password and redirects. --}}
@extends('layout')

@section('title', 'Log in')

@section('content')
  <main class="form-page">
    <section>
      <h1>Log in</h1>

      @if ($registered)
        <p class="notice" role="status">Account created. You can log in now.</p>
      @endif

      @if ($error)
        <p class="errors" role="alert">{{ $error }}</p>
      @endif

      <form method="post" class="course-form">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" required value="{{ $typedUsername }}" placeholder="Username">

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required placeholder="Password">

        <div class="form-actions">
          <button type="submit" class="button">Log in</button>
          <a href="register.php">No account yet? Register</a>
        </div>
      </form>
    </section>
  </main>
@endsection
