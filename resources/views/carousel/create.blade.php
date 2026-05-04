@extends('be.master')

@section('Carousel')

<div class="container-fluid">

    <h2 class="mb-3" style="color:#007bff;font-weight:bold">
        Tambah Carousel
    </h2>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('carousel.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label>Tag</label>
                    <input type="text" name="tag" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Title</label>
                    <input type="text" name="title" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Image Background URL</label>
                    <input type="file" name="image_url" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Image Car URL</label>
                    <input type="file" name="image_car" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>

                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('carousel.index') }}" class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>

</div>

@endsection