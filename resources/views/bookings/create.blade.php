@extends('be.master')

@section('Bookings')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold text-primary">Tambah Booking</h2>
        <a href="{{ route('bookings.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('bookings.store') }}" method="POST">
                @csrf

                <div class="row g-3">

                    <!-- USER -->
                    <div class="col-md-6">
                        <label>Customer</label>
                        <select name="user_id" class="form-control" required>
                            <option value="">-- pilih user --</option>
                            @foreach(\App\Models\User::all() as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- VEHICLE -->
                    <div class="col-md-6">
                        <label>Kendaraan</label>
                        <select name="vehicle_id" class="form-control" required>
                            <option value="">-- pilih kendaraan --</option>
                            @foreach(\App\Models\Vehicle::all() as $v)
                                <option value="{{ $v->id }}">
                                    {{ $v->brand }} {{ $v->model }} ({{ $v->license_plate }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- DATE -->
                    <div class="col-md-6">
                        <label>Tanggal Booking</label>
                        <input type="date" name="booking_date" class="form-control" required>
                    </div>

                    <!-- TIME -->
                    <div class="col-md-6">
                        <label>Jam Booking</label>
                        <input type="time" name="booking_time" class="form-control" required>
                    </div>

                    <!-- STATUS -->
                    <div class="col-md-6">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="pending">Pending</option>
                            <option value="in_progress">In Progress</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>

                    <!-- COMPLAINT -->
                    <div class="col-md-12">
                        <label>Keluhan</label>
                        <textarea name="complaint" class="form-control"></textarea>
                    </div>

                    <!-- SERVICES -->
                    <div class="col-md-12">
                        <label>Service</label><br>
                        @foreach(\App\Models\Service::all() as $s)
                            <label>
                                <input type="checkbox" name="services[]" value="{{ $s->id }}">
                                {{ $s->service_name }} (Rp {{ $s->price }})
                            </label><br>
                        @endforeach
                    </div>

                </div>

                <button class="btn btn-primary mt-3">Simpan Booking</button>

            </form>

        </div>
    </div>

</div>

@endsection