@extends('be.master')

@section('Spareparts')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold text-warning">Edit Sparepart</h2>
        <a href="{{ route('spareparts.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('spareparts.update', $sparepart->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-6">
                        <label>Nama Sparepart</label>
                        <input type="text" name="name" class="form-control"
                               value="{{ $sparepart->name }}" required>
                    </div>

                    <div class="col-md-6">
                        <label>Brand</label>
                        <input type="text" name="brand" class="form-control"
                               value="{{ $sparepart->brand }}" required>
                    </div>

                    <div class="col-md-6">
                        <label>Stock</label>
                        <input type="number" name="stock" class="form-control"
                               value="{{ $sparepart->stock }}" required>
                    </div>

                    <div class="col-md-6">
                        <label>Harga</label>
                        <input type="number" name="price" class="form-control"
                               value="{{ $sparepart->price }}" required>
                    </div>

                </div>

                <button class="btn btn-warning mt-3">Update</button>

            </form>

        </div>
    </div>

</div>

@endsection