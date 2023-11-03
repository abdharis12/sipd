  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">

      <!-- Notifications Dropdown Menu -->
      <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#">
          <i class="far fa-bell"></i>
          <span class="badge badge-warning navbar-badge">15</span>
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <span class="dropdown-item dropdown-header">15 Notifications</span>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item">
            <i class="fas fa-envelope mr-2"></i> 4 new messages
            <span class="float-right text-muted text-sm">3 mins</span>
          </a>
        </div>
      </li>
      <!-- End Notifications Dropdown Menu -->

      <!-- Fullscreen -->
      <li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
          <i class="fas fa-expand-arrows-alt"></i>
        </a>
      </li>
      <!-- End Fullscreen -->

      {{-- Autentification Login --}}
      @auth
        <li class="nav-item dropdown">
          <a class="nav-link" data-toggle="dropdown" href="#">Hallo, {{ auth()->user()->name }}</a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
              <span class="dropdown-item dropdown-header">Welcome Back</span>
              <div class="dropdown-divider"></div>
              <a href="/profile" class="dropdown-item">
                <i class="bi bi-person-hearts mr-2"></i> Profile
              </a>

              <div class="dropdown-divider"></div>
              <form action="/logout" method="post">
                @csrf
                <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-left mr-2"></i> Logout</button>
              </form>
        </li>
        @else
        <li class="nav-item">
            <a href="/login" class="nav-link"><i class="bi bi-box-arrow-in-right pr-2"></i>Login</a>
        </li>
      @endauth
      {{-- Autentification Login --}}

    </ul>
  </nav>
  <!-- /.navbar -->

  {{-- Developed with ❤️ by Abdul Haris --}}