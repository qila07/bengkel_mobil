@extends('be.master')

@section('Services')

<div class="container-fluid">

    <!-- 🧾 HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="mb-0" style="font-weight: bold; color: #007bff">Services</h2>
        </div>
    </div>

    <!-- 📊 STAT -->
    <div class="row g-3">

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <span class="text-muted">Total Service</span>
                    <h4 class="fw-bold">{{ $total }}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <span class="text-muted">Service Termahal</span>
                    <h4 class="fw-bold text-danger">Rp {{ number_format($maxPrice) }}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <span class="text-muted">Rata-rata Durasi</span>
                    <h4 class="fw-bold text-info">{{ round($avgTime) }} Menit</h4>
                </div>
            </div>
        </div>

    </div>

    <!-- 📋 TABLE -->
    <div class="card mt-3">
        <div class="card-body">

            <div class="d-flex justify-content-between mb-3">
                <h5 class="fw-semibold">Daftar Service</h5>
                <a href="{{ route('services.create') }}" class="btn btn-primary">
                    + Tambah Service
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-striped align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Nama Service</th>
                            <th>Deskripsi</th>
                            <th>Harga</th>
                            <th>Estimasi Waktu</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    @foreach($services as $i => $s)
                    <tr>
                        <td>{{ $i+1 }}</td>
                        <td>{{ $s->service_name }}</td>
                        <td>{{ $s->description }}</td>
                        <td>Rp {{ number_format($s->price) }}</td>
                        <td>{{ $s->estimated_time }} menit</td>
                        <td>
                            <a href="{{ route('services.edit', $s->id) }}" class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <form action="{{ route('services.destroy', $s->id) }}" method="POST" style="display:inline;">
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
