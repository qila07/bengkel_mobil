@extends('be.master')

@section('Spareparts')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold text-primary">Tambah Sparepart</h2>
        <a href="{{ route('spareparts.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('spareparts.store') }}" method="POST">
                @csrf

                <div class="row g-3">

                    <div class="col-md-6">
                        <label>Nama Sparepart</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label>Brand</label>
                        <input type="text" name="brand" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label>Stock</label>
                        <input type="number" name="stock" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label>Harga</label>
                        <input type="number" name="price" class="form-control" required>
                    </div>

                </div>

                <button class="btn btn-primary mt-3">Simpan</button>

            </form>

        </div>
    </div>

</div>

@endsection