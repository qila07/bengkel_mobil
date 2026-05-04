@extends('be.master')

@section('Vehicles')

@php
    $totalVehicles = $vehicles->count();
@endphp

<div class="container-fluid">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0 fw-bold text-primary">Vehicles</h2>
    </div>

    <!-- STAT -->
    <div class="row g-3">

        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body d-flex justify-content-between">
                    <div>
                        <span class="text-muted">Total Kendaraan</span>
                        <h4 class="fw-bold mb-0">{{ $totalVehicles }}</h4>
                    </div>
                    <i class="ti ti-car-suv fs-6 text-primary"></i>
                </div>
            </div>
        </div>

    </div>

    <!-- TABLE -->
    <div class="card mt-3">
        <div class="card-body">

            <div class="d-flex justify-content-between mb-3">
                <h5 class="fw-semibold">Data Kendaraan</h5>

                <a href="{{ route('vehicles.create') }}" class="btn btn-primary">
                    + Tambah Kendaraan
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-striped align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Pemilik</th>
                            <th>Brand</th>
                            <th>Model</th>
                            <th>Tahun</th>
                            <th>Plat Nomor</th>
                            <th>Warna</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($vehicles as $i => $v)
                        <tr>
                            <td>{{ $i+1 }}</td>
                            <td>{{ $v->user->name ?? '-' }}</td>
                            <td>{{ $v->brand }}</td>
                            <td>{{ $v->model }}</td>
                            <td>{{ $v->year }}</td>
                            <td>{{ $v->license_plate }}</td>
                            <td>{{ $v->color }}</td>
                            <td>
                                <a href="{{ route('vehicles.edit', $v->id) }}" class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('vehicles.destroy', $v->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger"
                                            onclick="return confirm('Hapus kendaraan ini?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">
                                Tidak ada data kendaraan
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

@endsection