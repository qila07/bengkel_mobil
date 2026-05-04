<!doctype html>
<html lang="en">

<head>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>@yield('title', 'Go Speed')</title>

  <link rel="shortcut icon" href="{{asset('be/assets/images/logos/favicon.png')}}" />
  <link rel="stylesheet" href="{{asset('be/assets/css/styles.min.css')}}" />

  <style>
    .dropdown-menu {
        border-radius: 12px;
        border: none;
    }

    .dropdown-item {
        transition: 0.2s;
    }

    .dropdown-item:hover {
        background: #f1f5ff;
        transform: translateX(5px);
    }

.carousel-bg {
    height: 85vh;
    background-size: cover;
    background-position: center;
    position: relative;
}

.overlay {
    position: absolute;
    width: 100%;
    height: 100%;
    background: linear-gradient(to right, rgba(0,0,0,0.7), rgba(0,0,0,0.2));
}

.carousel-content {
    position: relative;
    z-index: 2;
    height: 100%;
    display: flex;
    align-items: center;
}

.car-animate {
    animation: carMove 1.5s ease;
}

@keyframes carMove {
    from {
        transform: translateX(100px);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

/* reusable card */
.card-modern {
    border-radius: 16px;
    border: none;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
}
  </style>
</head>

<body>

{{-- SUCCESS MODAL --}}
@if(session('success'))
<div class="modal fade" id="successModal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-center p-4">
            <i class="ti ti-circle-check text-success mb-3" style="font-size:60px;"></i>
            <h4>Success</h4>
            <p class="text-muted">{{ session('success') }}</p>
            <button class="btn btn-primary" data-bs-dismiss="modal">OK</button>
        </div>
    </div>
</div>
@endif

{{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg bg-white shadow-sm px-4">
  <a class="navbar-brand fw-bold text-primary" href="{{ route('clients.index') }}">
    Go Speed
  </a>

  <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarNav">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
    <ul class="navbar-nav">

      <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('clients.index') ? 'active' : '' }}"
           href="{{ route('clients.index') }}">Home</a>
      </li>

      <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('clients.book') ? 'active' : '' }}"
           href="{{ route('clients.book') }}">Booking</a>
      </li>

      <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('clients.payments') ? 'active' : '' }}"
           href="{{ route('clients.payments') }}">Payments</a>
      </li>

      <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('clients.status') ? 'active' : '' }}"
           href="{{ route('clients.status') }}">Status</a>
      </li>

      @auth
      <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
              {{ auth()->user()->name }}
          </a>

          <ul class="dropdown-menu dropdown-menu-end">
              <li>
                  <a href="#" class="dropdown-item text-danger"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    Logout
                  </a>

                  <form id="logout-form" method="POST" action="{{ route('logout') }}">
                      @csrf
                  </form>
              </li>
          </ul>
      </li>
      @endauth

    </ul>
  </div>
</nav>

{{-- CAROUSEL --}}
<div id="carouselExample" class="carousel slide carousel-fade" data-bs-ride="carousel">

    <div class="carousel-inner">
        @foreach($carousel as $i => $c)
        <div class="carousel-item {{ $i == 0 ? 'active' : '' }}">

            <div class="carousel-bg"
                 style="background-image: url('{{ asset('storage/'.$c->image_url) }}')">

                <div class="overlay"></div>

                <div class="carousel-content container">
                    <div class="row align-items-center">

                        <div class="col-lg-6 text-white">
                            <span class="fw-bold">{{ $c->tag }}</span>

                            <h1 class="fw-bold text-white">
                                {{ $c->title }}
                            </h1>

                            @auth
                                <a href="{{ route('clients.book') }}" class="btn btn-primary text-white">
                                    Book Now
                                </a>
                            @endauth
                        </div>

                        <div class="col-lg-6 text-center">
                            <img src="{{ asset('storage/'.$c->image_car) }}"
                                 class="img-fluid car-animate">
                        </div>

                    </div>
                </div>

            </div>

        </div>
        @endforeach
    </div>

</div>

{{-- CONTENT --}}
<div class="container py-5">
    @yield('content')
</div>

{{-- LOGIN MODAL --}}
<div class="modal fade" id="loginModal">
    <div class="modal-dialog">
        <div class="modal-content p-3">

            <h5 class="text-center">Login First!</h5>

            <form method="POST" action="{{ route('login.store') }}">
                @csrf

                <input type="email" name="email" class="form-control mb-2" placeholder="Email">
                <input type="password" name="password" class="form-control mb-3" placeholder="Password">

                <button class="btn btn-primary w-100">Login</button>
            </form>

        </div>
    </div>
</div>

@if(session('success'))
<script>
document.addEventListener("DOMContentLoaded", function () {
    new bootstrap.Modal(document.getElementById('successModal')).show();
});
</script>
@endif

<script src="{{asset('be/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js')}}"></script>

</body>
</html>