@extends('be.layout')

@section('title', 'Booking')

@section('content')
<div class="container py-5">

    <h3 class="fw-bold text-center mb-2">Pembayaran</h3>
    <p class="text-center text-muted mb-5">
        Kelola pembayaran service Anda
    </p>

    <div class="row g-4">

        @forelse($bookings as $b)
        <div class="col-md-6">

            <div class="card feature-card p-3 h-100">

                <div class="d-flex justify-content-between align-items-center mb-2">

                    <div>
                        <h6 class="fw-bold mb-0">
                            {{ $b->vehicle->brand }} {{ $b->vehicle->model }}
                        </h6>
                        <small class="text-muted">
                            {{ $b->booking_date }} - {{ $b->booking_time }}
                        </small>
                    </div>

                    <div>
                        @if($b->status == 'completed')
                            <span class="badge bg-success">Lunas</span>
                        @else
                            <span class="badge bg-warning">Belum Bayar</span>
                        @endif
                    </div>

                </div>

                <hr>

                <div class="d-flex justify-content-between align-items-center">

                    <span class="text-muted small">
                        Status: {{ ucfirst($b->status) }}
                    </span>

                    @if($b->transaction && $b->transaction->payments->count() > 0)
                        <span class="badge bg-success">Sudah Dibayar</span>
                    @else
                        <span class="badge bg-warning">Menunggu Pembayaran</span>
                    @endif

                </div>

            </div>

        </div>
        @empty
            <p class="text-center text-muted">Belum ada transaksi</p>
        @endforelse

    </div>

</div>

@endsection