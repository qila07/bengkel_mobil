@extends('be.layout')

@section('title', 'Booking')

@section('content')

<div class="container py-5">

    <h3 class="fw-bold text-center mb-2">Status Servis</h3>
    <p class="text-center text-muted mb-5">
        Pantau progres kendaraan Anda
    </p>

    <div class="row g-4">

        @forelse($bookings as $b)
        <div class="col-md-6">

            <div class="card feature-card p-3 h-100">

                <h6 class="fw-bold">
                    {{ $b->vehicle->brand }} {{ $b->vehicle->model }}
                </h6>

                <small class="text-muted">
                    {{ $b->booking_date }} - {{ $b->booking_time }}
                </small>

                <hr>

                <!-- STATUS BADGE -->
                <div class="mb-2">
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

                <!-- PROGRESS BAR -->
                <div class="progress" style="height:8px;">
                    <div class="progress-bar 
                        @if($b->status == 'pending') bg-warning
                        @elseif($b->status == 'confirmed') bg-primary
                        @elseif($b->status == 'in_progress') bg-info
                        @elseif($b->status == 'completed') bg-success
                        @endif
                    "
                    style="
                        width:
                        @if($b->status == 'pending') 25%
                        @elseif($b->status == 'confirmed') 50%
                        @elseif($b->status == 'in_progress') 75%
                        @elseif($b->status == 'completed') 100%
                        @endif
                    ">
                    </div>
                </div>

                <small class="text-muted mt-2">
                    Progress servis kendaraan
                </small>

            </div>

        </div>
        @empty
            <p class="text-center text-muted">Belum ada servis berjalan</p>
        @endforelse

    </div>

</div>

@endsection