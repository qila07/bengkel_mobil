@extends('be.master')

@section('Services')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold text-warning">Edit Service</h2>
        <a href="{{ route('services.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('services.update', $service->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-6">
                        <label>Nama Service</label>
                        <input type="text" name="service_name" class="form-control"
                               value="{{ $service->service_name }}" required>
                    </div>

                    <div class="col-md-6">
                        <label>Harga</label>
                        <input type="number" name="price" class="form-control"
                               value="{{ $service->price }}" required>
                    </div>

                    <div class="col-md-6">
                        <label>Estimasi Waktu</label>
                        <input type="number" name="estimated_time" class="form-control"
                               value="{{ $service->estimated_time }}" required>
                    </div>

                    <div class="col-md-12">
                        <label>Deskripsi</label>
                        <textarea name="description" class="form-control">{{ $service->description }}</textarea>
                    </div>

                </div>

                <button class="btn btn-warning mt-3">Update</button>

            </form>

        </div>
    </div>

</div>

@endsection