{{--
  layout.blade.php - the page skeleton shared by EVERY page (Week 6).
  This is the ONLY file in the site with <html> and <head>.

  @yield('title')   -> each page puts its own title here
  @yield('content') -> each page puts its own content here
  @include(...)     -> pulls in a partial from views/partials/
  (Blade comments like this one never appear in the page source.)
--}}
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Study Corner: a student learning resource platform with courses, study materials, videos and study tips.">
  <title>@yield('title', 'Study Corner') | Study Corner</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  @include('partials.header')

  @yield('content')

  @include('partials.footer')

</body>
</html>
