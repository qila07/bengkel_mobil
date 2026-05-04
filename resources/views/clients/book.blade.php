@extends('be.layout')

@section('title', 'Booking')

@section('content')

<div class="container-fluid p-0">

<!-- FORM BOOKING -->
<div class="container py-5">

    <div class="booking-card mx-auto" style="max-width:700px;">

        <h3 class="fw-bold mb-4 text-center">Form Booking Service</h3>

        <form method="POST" action="#">
            @csrf

        <!-- DATA KENDARAAN -->
            <h5 class="mb-3">Data Kendaraan</h5>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Brand</label>
                    <input type="text" name="brand" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Model</label>
                    <input type="text" name="model" class="form-control" required>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Tahun</label>
                    <input type="number" name="year" class="form-control" required>
                </div>

                <div class="col-md-4 mb-3">
                    <label>No Polisi</label>
                    <input type="text" name="license_plate" class="form-control" required>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Warna</label>
                    <input type="text" name="color" class="form-control" required>
                </div>
            </div>

            <h5 class="mt-4 mb-3">Detail Booking</h5>

            <div class="mb-3">
                <label>Tanggal</label>
                <input type="date" name="booking_date" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Jam</label>
                <input type="time" name="booking_time" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Keluhan</label>
                <textarea name="complaint" class="form-control"></textarea>
            </div>

            <!-- SUBMIT -->
            <button class="btn btn-primary w-100">
                Booking Sekarang
            </button>

        </form>

    </div>

</div>

</div>
@endsection