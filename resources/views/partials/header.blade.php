<nav class="navbar navbar-expand-lg sticky-top shadow-sm">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
      <div class="logo-circle">🍦</div>
      <span class="ms-2">Frosty Delights</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link {{ Request::routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ Request::routeIs('menu') ? 'active' : '' }}" href="{{ route('menu') }}">Menu</a>
        </li>

        <li class="nav-item">
          @php
              $totalCartItems = 0;
              if(session('cart')) {
                  foreach(session('cart') as $item) {
                      $totalCartItems += $item['quantity'];
                  }
              }
          @endphp
          <a class="nav-link {{ Request::routeIs('cart.index') ? 'active' : '' }}" href="{{ route('cart.index') }}">
            Cart
            @if($totalCartItems > 0)
              <span class="badge ms-1" style="background-color:#D63384;">{{ $totalCartItems }}</span>
            @endif
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ Request::routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ Request::routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a>
        </li>

        <!-- 🌟 Login Button Added -->
        <li class="nav-item ms-2">
          <a class="btn login-btn" href="{{ route('login') }}">Login</a>
        </li>

      </ul>
    </div>
  </div>
</nav>

<style>
  .navbar {
    background-color: #FDECEF;
  }

  .navbar .navbar-brand {
    font-weight: 600;
    color: #5C3D46;
  }

  .navbar .nav-link {
    color: #5C3D46;
    transition: 0.3s;
  }

  .navbar .nav-link:hover {
    color: #D63384;
  }

  .navbar .nav-link.active {
    color: #D63384;
    font-weight: 600;
  }

  .logo-circle {
    background-color: #d63384;
    color: white;
    font-weight: bold;
    border-radius: 50%;
    width: 35px;
    height: 35px;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .badge {
    font-size: 0.75rem;
    vertical-align: middle;
  }

  /* 🌟 Login Button Styling */
  .login-btn {
    background-color: #D63384;
    color: white !important;
    padding: 6px 14px;
    border-radius: 20px;
    transition: 0.3s;
  }

  .login-btn:hover {
    background-color: #b8256c;
    color: white !important;
  }
</style>
