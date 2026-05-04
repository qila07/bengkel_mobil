@extends('be.master')

@section('Dashboard')
@if(session('success'))
<!-- MODAL -->
<div class="modal fade" id="successModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-center p-4">

            <div class="mb-3">
                <i class="ti ti-circle-check text-success" style="font-size:60px;"></i>
            </div>

            <h4 class="mb-2">Berhasil Login!</h4>
            <p class="text-muted">{{ session('success') }}</p>

            <button class="btn btn-primary mt-3" data-bs-dismiss="modal">
                OK
            </button>

        </div>
    </div>
</div>
@endif

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="mb-0" style="font-weight: bold; color: #007bff">Dashboard</h2>
        </div>
    </div>
    <!-- 🔢 STAT CARDS -->
    <div class="row g-3">

        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body d-flex align-items-center justify-content-between py-3">
                    <div>
                        <span class="text-muted fs-3">Total Booking</span>
                        <h4 class="mb-0 fw-bold">{{ $totalBooking }}</h4>
                    </div>
                    <div class="bg-light-primary text-primary rounded p-2">
                        <i class="ti ti-calendar-event fs-6"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body d-flex align-items-center justify-content-between py-3">
                    <div>
                        <span class="text-muted fs-3">Transaksi</span>
                        <h4 class="mb-0 fw-bold">{{ $totalTransaction }}</h4>
                    </div>
                    <div class="bg-light-success text-success rounded p-2">
                        <i class="ti ti-receipt fs-6"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body d-flex align-items-center justify-content-between py-3">
                    <div>
                        <span class="text-muted fs-3">Pendapatan</span>
                        <h4 class="mb-0 fw-bold">
                            Rp {{ number_format($totalRevenue) }}
                        </h4>
                    </div>
                    <div class="bg-light-warning text-warning rounded p-2">
                        <i class="ti ti-cash fs-6"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body d-flex align-items-center justify-content-between py-3">
                    <div>
                        <span class="text-muted fs-3">Customer</span>
                        <h4 class="mb-0 fw-bold">{{ $totalCustomer }}</h4>
                    </div>
                    <div class="bg-light-danger text-danger rounded p-2">
                        <i class="ti ti-users fs-6"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- 📊 CHART + BOOKING -->
    <div class="row mt-3 g-3">

        <!-- Chart -->
        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-body py-3">
                    <h5 class="card-title fw-semibold mb-3">Grafik Pendapatan</h5>

                    <div class="d-flex align-items-center justify-content-center rounded"
                        style="height:260px; background:#f5f5f5;">
                        <span class="text-muted">Chart Placeholder</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Booking terbaru -->
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-body py-3">
                    <h5 class="card-title fw-semibold mb-3">Booking Terbaru</h5>

                    <ul class="list-group list-group-flush">
                        @forelse($latestBookings as $b)
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <span>
                                {{ $b->vehicle->brand ?? '-' }} {{ $b->vehicle->model ?? '' }}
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
                        </li>
                        @empty
                        <p class="text-muted">Belum ada booking</p>
                        @endforelse>
                    </ul>

                </div>
            </div>
        </div>

    </div>

    <!-- 🔧 SECTION BAWAH -->
    <div class="row mt-3 g-3">

        <!-- Antrian -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body py-3">
                    <h5 class="card-title fw-semibold mb-3">Antrian Servis</h5>

                    <ul class="list-group list-group-flush">
                        @forelse($queue as $q)
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <span>
                                {{ $q->vehicle->brand ?? '-' }} {{ $q->vehicle->model ?? '' }}
                            </span>

                            <span class="badge 
                                @if($q->status == 'pending') bg-warning
                                @elseif($q->status == 'in_progress') bg-info
                                @endif
                            ">
                                {{ ucfirst($q->status) }}
                            </span>
                        </li>
                        @empty
                        <p class="text-muted">Tidak ada antrian</p>
                        @endforelse
                    </ul>

                </div>
            </div>
        </div>

        <!-- Sparepart -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body py-3">
                    <h5 class="card-title fw-semibold mb-3">Stok Menipis</h5>

                    <ul class="list-group list-group-flush">
                        @forelse($lowStock as $s)
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <span>{{ $s->name }}</span>
                            <span class="badge bg-danger">{{ $s->stock }} pcs</span>
                        </li>
                        @empty
                        <p class="text-muted">Semua stok aman</p>
                        @endforelse
                    </ul>

                </div>
            </div>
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

@endsection
