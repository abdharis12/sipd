  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">

      {{-- Autentification Login --}}
      @auth
        <li class="nav-item dropdown">
          <a class="nav-link" data-toggle="dropdown" href="#">Hallo, {{ auth()->user()->name }}</a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
              <span class="dropdown-item dropdown-header">Selamat Datang Kembali</span>
              <div class="dropdown-divider"></div>
                <a href="{{ route('profile') }}" class="dropdown-item">
                    <i class="bi bi-person-hearts mr-2"></i> Profil
                </a>
                <a href="{{ route('changepass') }}" class="dropdown-item">
                    <i class="bi bi-key-fill mr-2"></i> Ganti Password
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

        <!-- Fullscreen -->
        <li class="nav-item">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button">
              <i class="fas fa-expand-arrows-alt"></i>
            </a>
        </li>
        <!-- End Fullscreen -->

    </ul>
  </nav>
  <!-- /.navbar -->

  {{-- Developed with ❤️ by Abdul Haris --}}
