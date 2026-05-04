@extends('be.master')

@section('Vehicles')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold text-warning">Edit Kendaraan</h2>
        <a href="{{ route('vehicles.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('vehicles.update', $vehicle->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-6">
                        <label>Pemilik</label>
                        <select name="user_id" class="form-control" required>
                            @foreach(\App\Models\User::all() as $user)
                                <option value="{{ $user->id }}"
                                    {{ $vehicle->user_id == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label>Brand</label>
                        <input type="text" name="brand" class="form-control" value="{{ $vehicle->brand }}" required>
                    </div>

                    <div class="col-md-6">
                        <label>Model</label>
                        <input type="text" name="model" class="form-control" value="{{ $vehicle->model }}" required>
                    </div>

                    <div class="col-md-6">
                        <label>Tahun</label>
                        <input type="number" name="year" class="form-control" value="{{ $vehicle->year }}" required>
                    </div>

                    <div class="col-md-6">
                        <label>Plat Nomor</label>
                        <input type="text" name="license_plate" class="form-control" value="{{ $vehicle->license_plate }}" required>
                    </div>

                    <div class="col-md-6">
                        <label>Warna</label>
                        <input type="text" name="color" class="form-control" value="{{ $vehicle->color }}" required>
                    </div>

                </div>

                <button class="btn btn-warning mt-3">Update</button>

            </form>

        </div>
    </div>

</div>

@endsection