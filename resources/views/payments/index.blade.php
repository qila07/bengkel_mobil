@extends('be.master')

@section('Payments')

<div class="container-fluid">

    <!-- 💰 HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="mb-0" style="font-weight: bold; color: #007bff">Payments</h2>
        </div>
    </div>

    <!-- 📊 STAT -->
    <div class="row g-3">

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <span class="text-muted">Total Pembayaran</span>
                    <h4 class="fw-bold">12</h4>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <span class="text-muted">Sudah Dibayar</span>
                    <h4 class="fw-bold text-success">8</h4>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <span class="text-muted">Belum Lunas</span>
                    <h4 class="fw-bold text-danger">4</h4>
                </div>
            </div>
        </div>

    </div>

    <!-- 📋 TABLE -->
    <div class="card mt-3">
        <div class="card-body">

            <div class="d-flex justify-content-between mb-3">
                <h5 class="fw-semibold">Data Pembayaran</h5>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Customer</th>
                            <th>Kendaraan</th>
                            <th>Total Tagihan</th>
                            <th>Dibayar</th>
                            <th>Metode</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <!-- Dummy 1 -->
                        <tr>
                            <td>1</td>
                            <td>Budi</td>
                            <td>Toyota Avanza</td>
                            <td>Rp 450.000</td>
                            <td>Rp 450.000</td>
                            <td><span class="badge bg-success">Cash</span></td>
                            <td><span class="badge bg-success">Paid</span></td>
                            <td>2026-04-25</td>
                            <td>
                                <button class="btn btn-sm btn-info">Detail</button>
                            </td>
                        </tr>

                        <!-- Dummy 2 -->
                        <tr>
                            <td>2</td>
                            <td>Siti</td>
                            <td>Honda Brio</td>
                            <td>Rp 300.000</td>
                            <td>Rp 150.000</td>
                            <td><span class="badge bg-primary">Transfer</span></td>
                            <td><span class="badge bg-warning">Partial</span></td>
                            <td>2026-04-24</td>
                            <td>
                                <button class="btn btn-sm btn-info">Detail</button>
                            </td>
                        </tr>

                        <!-- Dummy 3 -->
                        <tr>
                            <td>3</td>
                            <td>Andi</td>
                            <td>Yamaha NMAX</td>
                            <td>Rp 200.000</td>
                            <td>Rp 0</td>
                            <td><span class="badge bg-dark">QRIS</span></td>
                            <td><span class="badge bg-danger">Unpaid</span></td>
                            <td>-</td>
                            <td>
                                <button class="btn btn-sm btn-warning">Bayar</button>
                            </td>
                        </tr>

                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

@endsection