<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'App')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav>
      <a href="/">Home</a>
      <a href="/a"> A</a>
      <a href="/b"> B</a>
      <a href="/a-and-b"> A + B</a>
    </nav>
    @yield('content')
</body>
</html>
