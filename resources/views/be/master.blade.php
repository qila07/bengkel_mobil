<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Bengkel Mobil Aqila</title>
  <link rel="shortcut icon" type="image/png" href="{{asset('be/assets/images/logos/logo_bengkel.png')}}" />
  <link rel="stylesheet" href="{{asset('be/assets/css/styles.min.css')}}" />
</head>

<body>
  <!--  Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">

    <!--  App Topstrip -->
    <div class="app-topstrip bg-dark py-3 px-4 w-100 d-lg-flex align-items-center justify-content-between">
      <div class="d-none d-sm-flex align-items-center justify-content-center gap-9 mb-3 mb-lg-0">
        <h3 class="text-linear-gradient text-center fw-SEMIbold">WELCOME
        </h3>

        <div class="d-none d-xl-flex align-items-center gap-3 border-start border-white border-opacity-25 ps-9">

        </div>
      </div>



    </div>
    <!-- Sidebar Start -->
    <aside class="left-sidebar">
      <!-- Sidebar scroll-->
      <div>
        <div class="brand-logo d-flex align-items-center justify-content-between">
          <a href="./index.html" class="text-nowrap logo-img">
            <h3 style="font-weight: bold; color: #007bff">Admin Dashboard</h3>
          </a>
          <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
            <i class="ti ti-x fs-6"></i>
          </div>
        </div>
        <!-- Sidebar navigation-->
        <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
          @php
              $role = auth()->user()->role ?? null;
          @endphp
          <ul id="sidebarnav">
          @if(in_array($role, ['admin', 'owner']))
          <li class="sidebar-item">
            <a class="sidebar-link @if ($title === 'Dashboard') active @endif"
              href="{{route('admin.index')}}">
              <i class="ti ti-atom"></i>
              <span class="hide-menu">Dashboard</span>
            </a>
          </li>
          @endif

          @if($role === 'admin')
          <li class="sidebar-item">
            <a class="sidebar-link @if ($title === 'Carousel') active @endif"
              href="{{route('carousel.index')}}">
              <i class="ti ti-atom"></i>
              <span class="hide-menu">Carousel</span>
            </a>
          </li>
          @endif

          @if($role === 'admin')
          <li class="sidebar-item">
            <a class="sidebar-link @if ($title === 'Vehicles') active @endif"
              href="{{ route('vehicles.index') }}">
              <i class="ti ti-aperture"></i>
              <span class="hide-menu">Vehicles</span>
            </a>
          </li>
          @endif

          @if(in_array($role, ['admin', 'owner']))
          <li class="sidebar-item">
            <a class="sidebar-link @if ($title === 'Bookings') active @endif"
              href="{{ route('bookings.index') }}">
              <i class="ti ti-file-text"></i>
              <span class="hide-menu">Bookings</span>
            </a>
          </li>
          @endif

          @if($role === 'admin')
          <li class="sidebar-item">
            <a class="sidebar-link @if ($title === 'Services') active @endif"
              href="{{ route('services.index') }}">
              <i class="ti ti-phone"></i>
              <span class="hide-menu">Services</span>
            </a>
          </li>
          @endif

          @if($role === 'admin')
          <li class="sidebar-item">
            <a class="sidebar-link @if ($title === 'Spareparts') active @endif"
              href="{{ route('spareparts.index') }}">
              <i class="ti ti-layout-kanban"></i>
              <span class="hide-menu">Spareparts</span>
            </a>
          </li>
          @endif

          @if(in_array($role, ['admin', 'owner']))
          <li class="sidebar-item">
            <a class="sidebar-link @if ($title === 'Transactions') active @endif"
              href="{{ route('transactions.index') }}">
              <i class="ti ti-notes"></i>
              <span class="hide-menu">Transaction</span>
            </a>
          </li>
          @endif

          @if(in_array($role, ['kasir', 'owner']))
          <li class="sidebar-item">
            <a class="sidebar-link @if ($title === 'Payments') active @endif"
              href="{{ route('payments.index') }}">
              <i class="ti ti-cards"></i>
              <span class="hide-menu">Payments</span>
            </a>
          </li>
          @endif
          </ul>
        </nav>
        <!-- End Sidebar navigation -->
      </div>
      <!-- End Sidebar scroll-->
    </aside>
    <!--  Sidebar End -->



    <!--  Main wrapper -->
    <div class="body-wrapper">
      <!--  Header Start -->
      <header class="app-header">
        <nav class="navbar navbar-expand-lg navbar-light">
          <ul class="navbar-nav">
            <li class="nav-item d-block d-xl-none">
              <a class="nav-link sidebartoggler " id="headerCollapse" href="javascript:void(0)">
                <i class="ti ti-menu-2"></i>
              </a>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link " href="javascript:void(0)" id="drop1" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="ti ti-bell"></i>
                <div class="notification bg-primary rounded-circle"></div>
              </a>
              <div class="dropdown-menu dropdown-menu-animate-up" aria-labelledby="drop1">
                <div class="message-body">
                  <a href="javascript:void(0)" class="dropdown-item">
                    Item 1
                  </a>
                  <a href="javascript:void(0)" class="dropdown-item">
                    Item 2
                  </a>
                </div>
              </div>
            </li>
          </ul>
          <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
            <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
              <li class="nav-item dropdown">
                <a class="nav-link " href="javascript:void(0)" id="drop2" data-bs-toggle="dropdown"
                  aria-expanded="false">
                  <img src="{{asset('be/assets/images/profile/user-1.jpg')}}" alt="" width="35" height="35" class="rounded-circle">
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop2">
                  <div class="message-body">
                    <a href="javascript:void(0)" class="d-flex align-items-center gap-2 dropdown-item">
                      <i class="ti ti-user fs-6"></i>
                      <p class="mb-0 fs-3">My Profile</p>
                    </a>
                    <a href="javascript:void(0)" class="d-flex align-items-center gap-2 dropdown-item">
                      <i class="ti ti-mail fs-6"></i>
                      <p class="mb-0 fs-3">My Account</p>
                    </a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-primary mx-3 mt-2 d-block w-100">
                            Logout
                        </button>
                    </form>
                  </div>
                </div>
              </li>
            </ul>
          </div>
        </nav>
      </header>
      <!--  Header End -->

      <div class="body-wrapper-inner">

          @if ($title === 'Dashboard')
            @yield('Dashboard')
          @endif

          @if ($title === 'Carousel')
            @yield('Carousel')
          @endif

          @if ($title === 'Vehicles')
            @yield('Vehicles')
          @endif

          @if ($title === 'Bookings')
            @yield('Bookings')
          @endif

          @if ($title === 'Services')
            @yield('Services')
          @endif

          @if ($title === 'Spareparts')
            @yield('Spareparts')
          @endif

          @if ($title === 'Transactions')
            @yield('Transactions')
          @endif

          @if ($title === 'Payments')
            @yield('Payments')
          @endif

      </div>


      <div class="body-wrapper-inner">
          <div class="py-6 px-6 text-center">
            <p class="mb-0 fs-4">Design and Developed by Aqila Imtiyaz</p>
          </div>
      </div>
    </div>
  </div>
  <script src="{{asset('be/assets/libs/jquery/dist/jquery.min.js')}}"></script>
  <script src="{{asset('be/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js')}}"></script>
  <script src="{{asset('be/assets/js/sidebarmenu.js')}}"></script>
  <script src="{{asset('be/assets/js/app.min.js')}}"></script>
  <script src="{{asset('be/assets/libs/apexcharts/dist/apexcharts.min.js')}}"></script>
  <script src="{{asset('be/assets/libs/simplebar/dist/simplebar.js')}}"></script>
  <script src="{{asset('be/assets/js/dashboard.js')}}"></script>
  <!-- solar icons -->
</body>

</html>
