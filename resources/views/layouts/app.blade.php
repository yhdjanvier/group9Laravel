<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  @yield('meta')
  <title>@yield('title') | Group 9</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <script src="{{ asset('js/transitions.js') }}"></script>
</head>
<body class="@yield('body_class')">
  @yield('content')

  @yield('scripts')
</body>
</html>
