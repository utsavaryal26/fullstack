{{--
  home.blade.php - the home page (Week 6).
  index.php does the work (search, filter, pagination query) and sends
  the results here. This view only SHOWS what it gets.
--}}
@extends('layout')

@section('title', 'Student Learning Resource Platform')

@section('content')
  <div class="layout">

    <main>

      <!-- ---------------------------------------------------------------
           HERO SECTION - the big welcome area at the top.
           id="home" is what the "Home" menu link jumps to.
           CSS uses FLEXBOX: image above text on phones, side by side on
           tablet and desktop.
           --------------------------------------------------------------- -->
      <section id="home" class="hero">

        <!-- <figure> groups an image with its caption (<figcaption>) -->
        <figure class="hero-image">
          <!-- alt text describes the image for screen readers and shows
               if the image fails to load -->
          <img src="images/hero.jpg" alt="Illustration of an open book with the words Learn something new every day">
          <figcaption>Free learning materials, all in one place.</figcaption>
        </figure>

        <!-- A <div> is fine here: it only groups the text for layout -->
        <div class="hero-text">
          <p class="eyebrow">Welcome, learner</p>
          <!-- <h1> = the most important heading on the page (use only one) -->
          <h1>Everything you need to study smarter</h1>
          <p>Study Corner brings together short courses, trusted learning resources,
             videos and practical study tips, so you spend less time searching and
             more time learning.</p>
          <!-- A link styled to look like a button (see .button in CSS) -->
          <a href="#courses" class="button">Browse courses</a>
        </div>
      </section>



      <!-- COURSES SECTION: from the database -->
      <section id="courses">
        <div class="section-head">
          <h2>Courses</h2>
          @if ($loggedIn)
            <a href="add.php" class="button">+ Add course</a>
          @else
            <a href="login.php" class="button">Log in to add courses</a>
          @endif
        </div>

        {{-- number_format() and formatDuration() are PHP functions used inside the braces --}}
        <p class="section-intro">
          {{ number_format($stats['courses']) }} courses, {{ formatDuration($stats['weeks']) }} of study in total.
        </p>

        @if ($message)
          <p class="notice" role="status">{{ $message }}</p>
        @endif

        {{-- SEARCH + FILTER (method="get" puts the choices in the URL) --}}
        <form method="get" action="index.php#courses" class="search-form">
          <label for="q" class="visually-hidden">Search courses</label>
          <input type="search" id="q" name="q" placeholder="Search courses" value="{{ $search }}">

          <label for="filter" class="visually-hidden">Level</label>
          <select id="filter" name="filter">
            <option value="">All levels</option>
            @foreach ($levels as $level)
              <option value="{{ $level }}" {{ $level === $filter ? 'selected' : '' }}>{{ $level }}</option>
            @endforeach
          </select>

          <button type="submit" class="button">Search</button>
          <a href="index.php#courses">Reset</a>
        </form>

        {{-- @forelse = foreach + an @empty part for when there are no rows --}}
        <div class="course-grid">
          @forelse ($courses as $course)
            @include('partials.course-card', ['course' => $course])
          @empty
            <p class="empty">No courses match your search.</p>
          @endforelse
        </div>

        {{-- PAGINATION: index.php builds the links, the view just prints them --}}
        @if (count($pageLinks) > 1)
          <nav class="pagination" aria-label="Course pages">
            @foreach ($pageLinks as $link)
              @if ($link['current'])
                <span class="current" aria-current="page">{{ $link['number'] }}</span>
              @else
                <a href="{{ $link['url'] }}">{{ $link['number'] }}</a>
              @endif
            @endforeach
          </nav>
        @endif
      </section>

      <!-- ---------------------------------------------------------------
           LEARNING RESOURCES SECTION - three boxes of useful links.
           CSS uses FLEXBOX with flex-wrap: the boxes sit in a row and
           wrap onto new lines on smaller screens.
           --------------------------------------------------------------- -->
      <section id="resources">
        <h2>Learning Resources</h2>
        <p class="section-intro">Trusted websites we recommend for practice and reference.</p>

        <div class="resource-list">
          <article class="resource">
            <h3>Documentation</h3>
            <ul>
              <!-- target="_blank" opens the link in a NEW TAB.
                   rel="noopener" is a safety setting that goes with it. -->
              <li><a href="https://www.w3schools.com/" target="_blank" rel="noopener">W3Schools</a></li>
              <li><a href="https://developer.mozilla.org/" target="_blank" rel="noopener">MDN Web Docs</a></li>
              <li><a href="https://www.php.net/" target="_blank" rel="noopener">PHP Manual</a></li>
            </ul>
          </article>

          <article class="resource">
            <h3>Practice Games</h3>
            <ul>
              <li><a href="https://flexboxfroggy.com/" target="_blank" rel="noopener">Flexbox Froggy</a></li>
              <li><a href="https://cssgridgarden.com/" target="_blank" rel="noopener">CSS Grid Garden</a></li>
            </ul>
          </article>

          <article class="resource">
            <h3>Guides</h3>
            <ul>
              <li><a href="https://css-tricks.com/snippets/css/a-guide-to-flexbox/" target="_blank" rel="noopener">A Complete Guide to Flexbox</a></li>
              <li><a href="https://css-tricks.com/snippets/css/complete-guide-grid/" target="_blank" rel="noopener">A Complete Guide to Grid</a></li>
            </ul>
          </article>
        </div>
      </section>

      <!-- ---------------------------------------------------------------
           MEDIA SECTION - one HTML5 video and one HTML5 audio player.
           CSS GRID puts them side by side on tablet/desktop and stacks
           them on phones.
           --------------------------------------------------------------- -->
      <section id="media">
        <h2>Watch and Listen</h2>

        <div class="media-grid">

          <!-- VIDEO inside a <figure> so it can have a caption -->
          <figure>
            <!-- controls = show play/pause/volume buttons
                 preload="metadata" = only load the length at first, not the
                 whole video, so the page loads faster
                 poster = the picture shown before the video starts -->
            <video controls preload="metadata" poster="images/webdep.jpg">
              <!-- <source> points to the video file. type tells the browser
                   the format so it can check it can play it. -->
              <source src="media/intro.mp4" type="video/mp4">
              <!-- This text only appears in very old browsers that cannot
                   play video -->
              Your browser does not support the video tag.
            </video>
            <figcaption>Video: a quick introduction to Study Corner.</figcaption>
          </figure>

          <!-- AUDIO inside a <figure> with a caption -->
          <figure>
            <div class="audio-card">
              <h3>Focus Sounds</h3>
              <p>Calm background sound to help you concentrate during a study session.</p>
              <audio controls preload="metadata">
                <!-- TWO sources: the browser plays the first one it
                     supports. MP3 works almost everywhere; OGG is a backup. -->
                <source src="media/focus.mp3" type="audio/mpeg">
                <source src="media/focus.ogg" type="audio/ogg">
                Your browser does not support the audio element.
              </audio>
            </div>
            <figcaption>Audio: 30-second focus soundtrack.</figcaption>
          </figure>
        </div>
      </section>

      <!-- ---------------------------------------------------------------
           STUDY TIPS SECTION - an ordered (numbered) list.
           <ol> = numbered list, <ul> = bullet list.
           --------------------------------------------------------------- -->
      <section id="tips">
        <h2>Study Tips</h2>
        <ol class="tips-list">
          <!-- <strong> makes text bold AND marks it as important -->
          <li><strong>Work in short blocks.</strong> Study for 25 to 35 minutes, then take a 5-minute break.</li>
          <li><strong>Practise, don't just read.</strong> Build small examples to test what you learn.</li>
          <li><strong>Limit distractions.</strong> Put your phone away and stop doomscrolling.</li>
          <li><strong>Look after yourself.</strong> Drink enough water and get enough sleep.</li>
        </ol>
      </section>

    </main> <!-- end of main content -->

    <!-- =================================================================
         SIDEBAR - semantic tag <aside> = extra information related to the
         page but not the main content.
         Desktop: on the right (25% width).
         Tablet: under the main content, two boxes side by side.
         Phone: under the main content, stacked.
         ================================================================= -->
    <aside>
      <section class="side-block">
        <h2>Announcements</h2>

        <!-- Each announcement is its own <article> -->
        <article class="announcement">
          <h3>New course added</h3>
          <p>Git &amp; GitHub is now available for all students.</p>
        </article>

        <article class="announcement">
          <h3>Reminder</h3>
          <p>Stay consistent with your daily learning goals.</p>
        </article>

        <article class="announcement">
          <h3>Keep learning!</h3>
          <p>Every day is a new opportunity to learn something better.</p>
        </article>
      </section>

      <section class="side-block">
        <h2>Upcoming</h2>
        <!-- Each list item uses FLEXBOX to line up the blue week label
             and the text on one row -->
        <ul class="deadlines">
          <li><span>Week 2</span> Workshop submission</li>
          <li><span>Week 7</span> Practical exam</li>
          <li><span>Week 13</span> Final project demo</li>
        </ul>
      </section>
    </aside>

  </div> <!-- end of .layout -->
@endsection
