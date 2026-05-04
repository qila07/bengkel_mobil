@extends('be.master')

@section('Bookings')

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="mb-0" style="font-weight: bold; color: #007bff">Bookings</h2>
        </div>
    </div>
    <!-- 📊 STAT -->
    <div class="row g-3">

        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <span class="text-muted">Total Booking</span>
                    <h4 class="fw-bold">20</h4>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <span class="text-muted">Pending</span>
                    <h4 class="fw-bold text-warning">5</h4>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <span class="text-muted">In Progress</span>
                    <h4 class="fw-bold text-info">7</h4>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <span class="text-muted">Completed</span>
                    <h4 class="fw-bold text-success">8</h4>
                </div>
            </div>
        </div>

    </div>

    <!-- 📋 TABLE -->
    <div class="card mt-3">
        <div class="card-body">

            <div class="d-flex justify-content-between mb-3">
                <h5 class="fw-semibold">Data Booking</h5>
                <a href="{{ route('bookings.create') }}" class="btn btn-primary">
                    + Tambah Booking
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Customer</th>
                            <th>Kendaraan</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Status</th>
                            <th>Keluhan</th>
                            <th>Service</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    @foreach($bookings as $i => $b)
                    <tr>
                        <td>{{ $i+1 }}</td>

                        <!-- USER -->
                        <td>{{ $b->user->name ?? '-' }}</td>

                        <!-- VEHICLE -->
                        <td>
                            {{ $b->vehicle->brand ?? '-' }}
                            {{ $b->vehicle->model ?? '' }}
                            ({{ $b->vehicle->license_plate ?? '-' }})
                        </td>

                        <!-- DATE -->
                        <td>{{ $b->booking_date }}</td>

                        <!-- TIME -->
                        <td>{{ $b->booking_time }}</td>

                        <!-- STATUS -->
                        <td>
                            @if($b->status == 'pending')
                                <span class="badge bg-warning">Pending</span>
                            @elseif($b->status == 'in_progress')
                                <span class="badge bg-info">In Progress</span>
                            @elseif($b->status == 'completed')
                                <span class="badge bg-success">Completed</span>
                            @else
                                <span class="badge bg-secondary">{{ $b->status }}</span>
                            @endif
                        </td>

                        <!-- COMPLAINT -->
                        <td>{{ $b->complaint }}</td>

                        <!-- SERVICES -->
                        <td>
                            <ul class="mb-0">
                                @foreach($b->services as $s)
                                    <li>{{ $s->service_name }}</li>
                                @endforeach
                            </ul>
                        </td>

                        <!-- AKSI -->
                        <td>
                            <form action="{{ route('bookings.destroy', $b->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

@endsection
