<?php
/*
  footer.php - the bottom of EVERY page.
  Each page ends with:  require __DIR__ . '/footer.php';
*/
?>
  <!-- FOOTER (CSS Grid in style.css) -->
  <footer id="contact" class="site-footer">
    <div class="footer-grid">
      <section>
        <h2>Study Corner</h2>
        <p>A student learning resource platform built with HTML, CSS, PHP and MySQL.</p>
      </section>

      <section>
        <h2>Quick Links</h2>
        <ul>
          <li><a href="index.php#courses">Courses</a></li>
          <?php if (!empty($loggedIn)): ?>
            <li><a href="add.php">Add Course</a></li>
          <?php else: ?>
            <li><a href="login.php">Login</a></li>
          <?php endif; ?>
          <li><a href="index.php#tips">Study Tips</a></li>
        </ul>
      </section>

      <section>
        <h2>Contact</h2>
        <p><a href="mailto:np03cy5a260001@heraldcollege.edu.np">np03cy5a260001@heraldcollege.edu.np</a></p>
        <p>Herald College Kathmandu</p>
      </section>

      <p class="copyright">&copy; 2026 Study Corner. Built for 5CS045 Full Stack Web Development, Week 5.</p>
    </div>
  </footer>

</body>
</html>
