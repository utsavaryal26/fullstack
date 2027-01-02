{{-- partials/footer.blade.php - the bottom of every page --}}
<footer id="contact" class="site-footer">
  <div class="footer-grid">
    <section>
      <h2>Study Corner</h2>
      <p>A student learning resource platform built with HTML, CSS, PHP, MySQL and Blade.</p>
    </section>

    <section>
      <h2>Quick Links</h2>
      <ul>
        <li><a href="index.php#courses">Courses</a></li>
        @if ($loggedIn)
          <li><a href="add.php">Add Course</a></li>
        @else
          <li><a href="login.php">Login</a></li>
        @endif
        <li><a href="index.php#tips">Study Tips</a></li>
      </ul>
    </section>

    <section>
      <h2>Contact</h2>
      <p><a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a></p>
      <p>Herald College Kathmandu</p>
    </section>

    <p class="copyright">&copy; {{ date('Y') }} Study Corner. Built for 5CS045 Full Stack Web Development, Week 6.</p>
  </div>
</footer>
