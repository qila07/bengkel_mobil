@extends('be.master')

@section('Vehicles')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold text-primary">Tambah Kendaraan</h2>
        <a href="{{ route('vehicles.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('vehicles.store') }}" method="POST">
                @csrf

                <div class="row g-3">

                    <div class="col-md-6">
                        <label>Pemilik</label>
                        <select name="user_id" class="form-control" required>
                            <option value="">-- Pilih User --</option>
                            @foreach(\App\Models\User::all() as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label>Brand</label>
                        <input type="text" name="brand" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label>Model</label>
                        <input type="text" name="model" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label>Tahun</label>
                        <input type="number" name="year" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label>Plat Nomor</label>
                        <input type="text" name="license_plate" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label>Warna</label>
                        <input type="text" name="color" class="form-control" required>
                    </div>

                </div>

                <button class="btn btn-primary mt-3">Simpan</button>

            </form>

        </div>
    </div>

</div>

@endsection