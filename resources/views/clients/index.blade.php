<!doctype html>
<html lang="en">

<head>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Go Speed- Client</title>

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
    .car-wrapper {
        position: relative;
        display: inline-block;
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

/* ANIMASI MOBIL */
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

    /* CARD FITUR MODERN */
    .feature-card {
        border: none;
        border-radius: 16px;
        transition: all 0.3s ease;
        cursor: pointer;
        background: #ffffff;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }

    /* HOVER EFFECT */
    .feature-card:hover {
        transform: translateY(-10px) scale(1.05);
        box-shadow: 0 12px 30px rgba(0,0,0,0.15);
    }

    /* ICON STYLE */
    .feature-icon {
        font-size: 40px;
        transition: 0.3s;
    }

    /* ICON IKUT NAIK */
    .feature-card:hover .feature-icon {
        transform: scale(1.2) rotate(5deg);
    }

    /* TEXT */
    .feature-title {
        font-weight: 600;
        margin-top: 10px;
    }

    /* BACKGROUND SECTION */
    .feature-section {
        background: linear-gradient(135deg, #f5f7ff, #ffffff);
        padding: 40px;
        border-radius: 20px;
    }

    /* BUTTON HERO */
    .btn-primary {
        border-radius: 30px;
        padding: 10px 25px;
    }

    /* HERO TEXT ANIMATION */
    .hero-text {
        animation: fadeUp 1s ease;
    }

    @keyframes fadeUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
  </style>
</head>

<body>
@if(session('success'))
<!-- MODAL -->
<div class="modal fade" id="successModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-center p-4">

            <div class="mb-3">
                <i class="ti ti-circle-check text-success" style="font-size:60px;"></i>
            </div>

            <h4 class="mb-2">Success</h4>
            <p class="text-muted">{{ session('success') }}</p>

            <button class="btn btn-primary mt-3" data-bs-dismiss="modal">
                OK
            </button>

        </div>
    </div>
</div>
@endif

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-white shadow-sm px-4">
  <a class="navbar-brand" style="font-weight: bold; color: #007bff" href="#">Go Speed</a>

  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
    <ul class="navbar-nav">
      <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
      <li class="nav-item"><a class="nav-link" href="#">Booking</a></li>
      <li class="nav-item"><a class="nav-link" href="#">Vehicles</a></li>
      <li class="nav-item"><a class="nav-link" href="#">Payments</a></li>

      @auth
      <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
              {{ auth()->user()->name }}
          </a>

          <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="#">Dashboard</a></li>

              <li>
                  <a href="#" class="dropdown-item text-danger"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    Logout
                    </a>

                    <form id="logout-form" method="POST" action="{{ route('logout') }}" class="d-none">
                        @csrf
                    </form>
              </li>
          </ul>
      </li>
      @else
      <li class="nav-item">
          <a class="nav-link" data-bs-toggle="modal" data-bs-target="#loginModal">
              Login
          </a>
      </li>
      @endauth
    </ul>
  </div>
</nav>

<!-- CAROUSEL -->
 <div id="carouselExample" class="carousel slide carousel-fade" data-bs-ride="carousel">

    <div class="carousel-inner">

        @foreach($carousel as $i => $c)
        <div class="carousel-item {{ $i == 0 ? 'active' : '' }}">

            <!-- BACKGROUND -->
            <div class="carousel-bg"
                 style="background-image: url('{{ asset('storage/'.$c->image_url) }}')">

                <!-- OVERLAY -->
                <div class="overlay"></div>

                <!-- CONTENT -->
                <div class="carousel-content container">

                    <div class="row align-items-center">

                        <div class="col-lg-6 text-white">
                            <span class="text-uppercase fw-bold mb-2">{{ $c->tag }}</span>

                            <h1 class="fw-bold text-white mb-3">
                                {{ $c->title }}
                            </h1>

                            @auth
                                <a href="{{ route('clients.book') }}" class="btn btn-light px-4">
                                    Book Now
                                </a>
                            @else
                                <button class="btn btn-light px-4"
                                        data-bs-toggle="modal"
                                        data-bs-target="#loginModal">
                                    Book Now
                                </button>
                            @endauth
                        </div>

                        <!-- MOBIL -->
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

    <!-- CONTROL -->
    <button class="carousel-control-prev" data-bs-target="#carouselExample" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>

    <button class="carousel-control-next" data-bs-target="#carouselExample" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>

</div>


<div class="container py-5">

    <h3 class="fw-bold text-center mb-2">Layanan Kami</h3>
    <p class="text-center text-muted mb-5">
        Pilih layanan terbaik untuk kendaraan Anda
    </p>

    <div class="row g-4">

        @foreach($services as $s)
        <div class="col-lg-4 col-md-6">

            <div class="service-card h-100">

                <!-- ICON -->
                <div class="service-icon mb-3">
                    <i class="ti ti-tools"></i>
                </div>

                <!-- TITLE -->
                <h5 class="fw-bold">{{ $s->name }}</h5>

                <!-- DESC -->
                <p class="text-muted small">
                    {{ $s->description }}
                </p>

                <!-- INFO -->
                <div class="d-flex justify-content-between align-items-center mt-3">

                    <span class="price">
                        Rp {{ number_format($s->price) }}
                    </span>

                    <span class="time">
                        ⏱ {{ $s->estimated_time ?? '60 menit' }}
                    </span>

                </div>

                <!-- BUTTON -->
                <div class="mt-4">

                    @auth
                        <a href="{{ route('clients.book') }}"
                           class="btn btn-primary w-100">
                           Booking Sekarang
                        </a>
                    @else
                        <button class="btn btn-primary w-100"
                                data-bs-toggle="modal"
                                data-bs-target="#loginModal">
                            Booking Sekarang
                        </button>
                    @endauth

                </div>

            </div>

        </div>
        @endforeach

    </div>

</div>

<!-- FITUR -->
<div class="container pb-5">

  <div class="feature-section">

    <h4 class="fw-bold mb-4 text-center">Fitur Utama</h4>

    <div class="row g-4">

      <div class="col-md-3">
        <a href="{{ route('clients.book') }}" class="text-decoration-none text-dark">
            <div class="card feature-card text-center h-100">
            <div class="card-body">
                <i class="ti ti-calendar-event feature-icon text-primary"></i>
                <h6 class="feature-title">Booking Service</h6>
                <small class="text-muted">Buat jadwal servis kendaraan</small>
            </div>
            </div>
        </a>
    </div>

      <div class="col-md-3">
        <a href="{{ route('clients.payments') }}" class="text-decoration-none text-dark">
        <div class="card feature-card text-center h-100">
          <div class="card-body">
            <i class="ti ti-cash feature-icon text-warning"></i>
            <h6 class="feature-title">Pembayaran</h6>
            <small class="text-muted">Bayar tagihan online</small>
          </div>
        </div>
        </a>
      </div>

      <div class="col-md-3">
        <a href="{{ route('clients.status') }}" class="text-decoration-none text-dark">
          <div class="card feature-card text-center h-100">
            <div class="card-body">
              <i class="ti ti-tools feature-icon text-danger"></i>
              <h6 class="feature-title">Status Servis</h6>
              <small class="text-muted">Pantau progres kendaraan</small>
            </div>
          </div>
        </a>
      </div>

    </div>

  </div>

</div>

<!-- BOOKING TERBARU -->
@auth
<div class="container pb-5">

  <h4 class="fw-bold mb-4">Booking Terbaru</h4>

  <div class="card">
    <div class="card-body">

      @forelse($bookings as $b)
      <div class="d-flex justify-content-between mb-2">
        <span>
            Booking #{{ $b->id }} - 
            {{ $b->vehicle->brand }} {{ $b->vehicle->model }}
        </span>

        <span class="badge 
            @if($b->status == 'pending') bg-warning
            @elseif($b->status == 'confirmed') bg-primary
            @elseif($b->status == 'in_progress') bg-info
            @elseif($b->status == 'completed') bg-success
            @else bg-danger
            @endif
        ">
            {{ ucfirst($b->status) }}
        </span>
      </div>
      @empty
        <p class="text-muted">Belum ada booking</p>
      @endforelse

    </div>
  </div>

</div>
@endauth

<div class="modal fade" id="loginModal">
    <div class="modal-dialog">
        <div class="modal-content p-3">

            <h5 class="mb-3 text-center">Login First!</h5>

            <form method="POST" action="{{ route('login.store') }}">
                @csrf

                <input type="email" name="email" class="form-control mb-2" placeholder="Email">
                <input type="password" name="password" class="form-control mb-3" placeholder="Password">

                <button class="btn btn-primary w-100">Login</button>

                <div class="text-center mt-2">
                    Belum punya akun?
                    <a href="{{ route('auth.register') }}">Register</a>
                </div>
            </form>

        </div>
    </div>
</div>

@if(session('success'))
<script>
    document.addEventListener("DOMContentLoaded", function () {
        var myModal = new bootstrap.Modal(document.getElementById('successModal'));
        myModal.show();
    });
</script>
@endif

<script src="{{asset('be/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js')}}"></script>

</body>
</html>
