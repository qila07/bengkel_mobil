@extends('be.master')

@section('Transactions')

<div class="container-fluid">

    <!-- 💰 HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="mb-0" style="font-weight: bold; color: #007bff">Transactions</h2>
        </div>
    </div>

    <!-- 📊 STAT -->
    <div class="row g-3">

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <span class="text-muted">Total Transaksi</span>
                    <h4 class="fw-bold">15</h4>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <span class="text-muted">Pendapatan Hari Ini</span>
                    <h4 class="fw-bold text-success">Rp 2.500.000</h4>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <span class="text-muted">Pendapatan Bulan Ini</span>
                    <h4 class="fw-bold text-primary">Rp 15.000.000</h4>
                </div>
            </div>
        </div>

    </div>

    <!-- 📋 TABLE -->
    <div class="card mt-3">
        <div class="card-body">

            <div class="d-flex justify-content-between mb-3">
                <h5 class="fw-semibold">Data Transaksi</h5>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Customer</th>
                            <th>Kendaraan</th>
                            <th>Mekanik</th>
                            <th>Kasir</th>
                            <th>Total Service</th>
                            <th>Total Sparepart</th>
                            <th>Grand Total</th>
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
                            <td>Joko</td>
                            <td>Sari</td>
                            <td>Rp 300.000</td>
                            <td>Rp 150.000</td>
                            <td><strong>Rp 450.000</strong></td>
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
                            <td>Andi</td>
                            <td>Dewi</td>
                            <td>Rp 200.000</td>
                            <td>Rp 0</td>
                            <td><strong>Rp 200.000</strong></td>
                            <td>2026-04-24</td>
                            <td>
                                <button class="btn btn-sm btn-info">Detail</button>
                            </td>
                        </tr>

                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

@endsection