<header id="header" class="header sticky-top">
  <div class="container d-flex align-items-center justify-content-between">

    <a href="/" class="logo d-flex align-items-center">
      <h1 class="sitename">Medilab</h1>
    </a>

    <nav id="navmenu" class="navmenu">
      <ul>
        <li><a href="/">Home</a></li>
        <li><a href="/#about">Tentang</a></li>
        <li><a href="/#services">Layanan</a></li>

        @guest
          <li><a href="{{ route('login') }}">Login</a></li>
          <li><a href="{{ route('register') }}">Register</a></li>
        @endguest

        @auth
          <li class="dropdown">
            <a href="#">
              <span>{{ Auth::user()->name }}</span>
              <i class="bi bi-chevron-down toggle-dropdown"></i>
            </a>
            <ul>
              <li>
                <form method="POST" action="{{ route('logout') }}">
                  @csrf
                  <button type="submit" class="dropdown-item">
                    Logout
                  </button>
                </form>
              </li>
            </ul>
          </li>
        @endauth
      </ul>

      <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
    </nav>

  </div>
</header>
