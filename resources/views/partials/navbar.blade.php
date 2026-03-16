<!-- meta tags and other links -->
<!DOCTYPE html>
<html lang="en" data-theme="light">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Wowdash - Bootstrap 5 Admin Dashboard HTML Template</title>
        <link rel="icon" type="image/png" href="{{ asset('assets/images/favicon.png') }}" sizes="16x16">
        <!-- remix icon font css -->
        <link rel="stylesheet" href="{{ asset('assets/css/remixicon.css') }}">
        <!-- BootStrap css -->
        <link rel="stylesheet" href="{{ asset('assets/css/lib/bootstrap.min.css') }}">
        <!-- Apex Chart css -->
        <link rel="stylesheet" href="{{ asset('assets/css/lib/apexcharts.css') }}">
        <!-- Data Table css -->
        <link rel="stylesheet" href="{{ asset('assets/css/lib/dataTables.min.css') }}">
        <!-- Text Editor css -->
        <link rel="stylesheet" href="{{ asset('assets/css/lib/editor-katex.min.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/lib/editor.atom-one-dark.min.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/lib/editor.quill.snow.css') }}">
        <!-- Date picker css -->
        <link rel="stylesheet" href="{{ asset('assets/css/lib/flatpickr.min.css') }}">
        <!-- Calendar css -->
        <link rel="stylesheet" href="{{ asset('assets/css/lib/full-calendar.css') }}">
        <!-- Vector Map css -->
        <link rel="stylesheet" href="{{ asset('assets/css/lib/jquery-jvectormap-2.0.5.css') }}">
        <!-- Popup css -->
        <link rel="stylesheet" href="{{ asset('assets/css/lib/magnific-popup.css') }}">
        <!-- Slick Slider css -->
        <link rel="stylesheet" href="{{ asset('assets/css/lib/slick.css') }}">
        <!-- prism css -->
        <link rel="stylesheet" href="{{ asset('assets/css/lib/prism.css') }}">
        <!-- file upload css -->
        <link rel="stylesheet" href="{{ asset('assets/css/lib/file-upload.css') }}">
        <!-- audioplayer css -->
        <link rel="stylesheet" href="{{ asset('assets/css/lib/audioplayer.css') }}">
        <!-- main css -->
        <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
      </head>
  <body>
<aside class="sidebar">
  <button type="button" class="sidebar-close-btn">
    <iconify-icon icon="radix-icons:cross-2"></iconify-icon>
  </button>
  <div>
    <a href="{{ url('/') }}" class="sidebar-logo">
        <img src="{{ asset('assets/images/logo.png') }}" alt="site logo" class="light-logo">
        <img src="{{ asset('assets/images/logo-light.png') }}" alt="site logo" class="dark-logo">
        <img src="{{ asset('assets/images/logo-icon.png') }}" alt="site logo" class="logo-icon">
    </a>
</div>
  <div class="sidebar-menu-area">
    <ul class="sidebar-menu" id="sidebar-menu">
      <li class="dropdown">
        <a href="javascript:void(0)">
          <iconify-icon icon="solar:home-smile-angle-outline" class="menu-icon"></iconify-icon>
          <span>Unidades</span>
        </a>
        <ul class="sidebar-submenu">
          <li>
            <a href="{{route('unidades_amb.index')}}"><i class="ri-circle-fill circle-icon text-primary-600 w-auto"></i>Crear nuevo registro</a>
          </li>
        </ul>
        <ul class="sidebar-submenu">
            <li>
              <a href="{{route('unidades_amb.lista')}}"><i class="ri-circle-fill circle-icon text-primary-600 w-auto"></i>Lista de Registros</a>
            </li>
          </ul>
      </li>


      <li>
        <a href="{{route('materias.index')}}">
          <i class="ri-hammer-line text-xl me-14 d-flex w-auto"></i>
          <span>Materias Primas</span>
        </a>
      </li>

      <li>
        <a href="{{route('productos.index')}}">
          <i class="ri-box-1-line text-xl me-14 d-flex w-auto"></i>
          <span>Productos y Subproductos</span>
        </a>
      </li>
    </li>

      <li>
        <a href="{{route('consumos_servicios.index')}}">
          <i class="ri-water-flash-line text-xl me-14 d-flex w-auto"></i>
          <span>Consumo de Servicios
          </span>
        </a>
      </li>
      <li>
        <a href="{{route('proviciones_aguas.index')}}">
          <i class="ri-water-percent-line text-xl me-14 d-flex w-auto"></i>
          <span>Proviciones de Aguas</span>
        </a>
      </li>
      <li>
        <a href="{{route('usuarios.index')}}">
          <i class="ri-user-line text-xl me-14 d-flex w-auto"></i>
          <span>Usuarios</span>
        </a>
      </li>
      <li>
        <a href="{{route('permisos.index')}}">
          <i class="ri-key-line text-xl me-14 d-flex w-auto"></i>
          <span>Permisos y Roles</span>
        </a>
      </li>
    </ul>
  </div>
</aside>

<main class="dashboard-main">
  <div class="navbar-header">
  <div class="row align-items-center justify-content-between">
    <div class="col-auto">
      <div class="d-flex flex-wrap align-items-center gap-4">
        <button type="button" class="sidebar-toggle">
          <iconify-icon icon="heroicons:bars-3-solid" class="icon text-2xl non-active"></iconify-icon>
          <iconify-icon icon="iconoir:arrow-right" class="icon text-2xl active"></iconify-icon>
        </button>
        <button type="button" class="sidebar-mobile-toggle">
          <iconify-icon icon="heroicons:bars-3-solid" class="icon"></iconify-icon>
        </button>
        <form class="navbar-search">
          <input type="text" name="search" placeholder="Search">
          <iconify-icon icon="ion:search-outline" class="icon"></iconify-icon>
        </form>
      </div>
    </div>
    <div class="col-auto">
      <div class="d-flex flex-wrap align-items-center gap-3">
        <button type="button" data-theme-toggle class="w-40-px h-40-px bg-neutral-200 rounded-circle d-flex justify-content-center align-items-center"></button>



        <div class="dropdown">
          <button class="d-flex justify-content-center align-items-center rounded-circle" type="button" data-bs-toggle="dropdown">
            <img src="{{ asset('assets/images/user.png') }}" alt="image" class="w-40-px h-40-px object-fit-cover rounded-circle">          </button>
          <div class="dropdown-menu to-top dropdown-menu-sm">
            <div class="py-12 px-16 radius-8 bg-primary-50 mb-16 d-flex align-items-center justify-content-between gap-2">
              <div>
                <h6 class="text-lg text-primary-light fw-semibold mb-2">{{ Auth::user()->name }}</h6>
                <span class="text-secondary-light fw-medium text-sm">Admin</span>
              </div>
              <button type="button" class="hover-text-danger">
                <iconify-icon icon="radix-icons:cross-1" class="icon text-xl"></iconify-icon>
              </button>
            </div>
            <ul class="to-top-list">
              <li>
                <a class="dropdown-item text-black px-0 py-8 hover-bg-transparent hover-text-primary d-flex align-items-center gap-3" href="view-profile.html">
                <iconify-icon icon="solar:user-linear" class="icon text-xl"></iconify-icon>Mi Perfil</a>
              </li>


              <li>
                <a class="dropdown-item text-black px-0 py-8 hover-bg-transparent hover-text-danger d-flex align-items-center gap-3" href="javascript:void(0)"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <iconify-icon icon="lucide:power" class="icon text-xl"></iconify-icon>
                    Salir
                </a>
            </li>

            <!-- Formulario de logout -->
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>

            </ul>
          </div>
        </div><!-- Profile dropdown end -->
      </div>
    </div>
  </div>
</div>

  <div class="dashboard-main-body">

    <div class="container-fluid">

        @yield('main-content')

    </div>
  </div>
  <footer class="d-footer">
    <div class="row align-items-center justify-content-between">
      <div class="col-auto">
        <p class="mb-0">© 2024 WowDash. All Rights Reserved.</p>
      </div>
      <div class="col-auto">
        <p class="mb-0">Made by <span class="text-primary-600">wowtheme7</span></p>
      </div>
    </div>
  </footer>
</main>
</body>
</html>

