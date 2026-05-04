@extends('be.master')

@section('Spareparts')

<div class="container-fluid">

    <!-- 🔧 HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="mb-0" style="font-weight: bold; color: #007bff">Spareparts</h2>
        </div>
    </div>

    <!-- 📊 STAT -->
    <div class="row g-3">

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <span class="text-muted">Total Item</span>
                    <h4 class="fw-bold">{{ $total }}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <span class="text-muted">Stok Menipis</span>
                    <h4 class="fw-bold text-warning">{{ $lowStock }} Item</h4>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <span class="text-muted">Stok Habis</span>
                    <h4 class="fw-bold text-danger">{{ $outStock }} Item</h4>
                </div>
            </div>
        </div>

    </div>

    <!-- 📋 TABLE -->
    <div class="card mt-3">
        <div class="card-body">

            <div class="d-flex justify-content-between mb-3">
                <h5 class="fw-semibold">Daftar Sparepart</h5>
                <a href="{{ route('spareparts.create') }}" class="btn btn-primary">
                    + Tambah Sparepart
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-striped align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>Brand</th>
                            <th>Stock</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    @foreach($spareparts as $i => $sp)
                    <tr>
                        <td>{{ $i+1 }}</td>
                        <td>{{ $sp->name }}</td>
                        <td>{{ $sp->brand }}</td>
                        <td>{{ $sp->stock }}</td>
                        <td>Rp {{ number_format($sp->price) }}</td>

                        <td>
                            @if($sp->stock == 0)
                                <span class="badge bg-danger">Habis</span>
                            @elseif($sp->stock <= 5)
                                <span class="badge bg-warning">Menipis</span>
                            @else
                                <span class="badge bg-success">Aman</span>
                            @endif
                        </td>

                        <td>
                            <a href="{{ route('spareparts.edit', $sp->id) }}" class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <form action="{{ route('spareparts.destroy', $sp->id) }}" method="POST" style="display:inline;">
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
<div class="modal fade" id="addModal">
    <div class="modal-dialog">
        <form action="{{ route('spareparts.store') }}" method="POST" class="modal-content">
            @csrf

            <div class="modal-header">
                <h5>Tambah Sparepart</h5>
            </div>

            <div class="modal-body">
                <input type="text" name="name" class="form-control mb-2" placeholder="Nama">
                <input type="text" name="brand" class="form-control mb-2" placeholder="Brand">
                <input type="number" name="stock" class="form-control mb-2" placeholder="Stock">
                <input type="number" name="price" class="form-control mb-2" placeholder="Harga">
            </div>

            <div class="modal-footer">
                <button class="btn btn-primary">Simpan</button>
            </div>

        </form>
    </div>
</div>
@endsection
