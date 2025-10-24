<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Frosty Delights')</title>

  {{-- Bootstrap CSS --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  {{-- Google Font --}}
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

  {{-- Custom CSS --}}
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">

  <style>
    html, body {
      height: 100%;
      margin: 0;
    }

    body {
      display: flex;
      flex-direction: column;
      font-family: 'Inter', sans-serif;
      background-color: #fff;
      color: #333;
      min-height: 100vh;
    }

    main {
      flex: 1; /* pushes footer down */
    }

    /* Buttons */
    .btn-primary {
      background-color: #e63946;
      border: none;
    }
    .btn-primary:hover {
      background-color: #d62828;
    }

    .logo-circle {
      width: 40px;
      height: 40px;
      background-color: #e63946;
      color: #fff;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 700;
    }
  </style>
</head>
<body>

  {{-- Include Header (Navbar) --}}
  @include('partials.header')

  {{-- Main Page Content --}}
  <main class="py-5">
    @yield('content')
  </main>

  {{-- Include Footer --}}
  @include('partials.footer')

  {{-- Scripts --}}
  <script>
    document.getElementById('year')?.textContent = new Date().getFullYear();
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('assets/js/script.js') }}"></script>
</body>
</html>
