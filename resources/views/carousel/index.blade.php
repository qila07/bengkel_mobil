@extends('be.master')

@section('Carousel')

<div class="container-fluid">

    <!-- TITLE -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 style="font-weight: bold; color: #007bff">Carousel</h2>
        <a href="{{ route('carousel.create') }}" class="btn btn-primary">+ Tambah Carousel</a>
    </div>

    <!-- ALERT -->
    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- TABLE -->
    <div class="card">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Tag</th>
                            <th>Title</th>
                            <th>Image BG</th>
                            <th>Image Car</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($carousel as $i => $item)
                        <tr>
                            <td>{{ $i+1 }}</td>
                            <td>{{ $item->tag }}</td>
                            <td>{{ $item->title }}</td>

                            <td>
                                <img src="{{ asset('storage/' . $item->image_url) }}" width="80">
                            </td>

                            <td>
                                <img src="{{ asset('storage/' . $item->image_car) }}" width="80">
                            </td>

                            <td>
                                <span class="badge {{ $item->status == 'active' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $item->status }}
                                </span>
                            </td>

                            <td>
                                <!-- EDIT -->
                                <a href="{{ route('carousel.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>

                                <!-- DELETE -->
                                <form action="{{ route('carousel.destroy', $item->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger"
                                        onclick="return confirm('Yakin hapus?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>

                </table>

                @foreach($carousel as $item)
                <div class="modal fade" id="editModal{{ $item->id }}">
                    <div class="modal-dialog">
                        <form action="{{ route('carousel.update', $item->id) }}" method="POST" class="modal-content">
                            @csrf
                            @method('PUT')

                            <div class="modal-header">
                                <h5>Edit Carousel</h5>
                            </div>

                            <div class="modal-body">

                                <input type="text" name="tag" class="form-control mb-2"
                                    value="{{ $item->tag }}">

                                <input type="text" name="title" class="form-control mb-2"
                                    value="{{ $item->title }}">

                                <input type="text" name="image_url" class="form-control mb-2"
                                    value="{{ $item->image_url }}">

                                <input type="text" name="image_car" class="form-control mb-2"
                                    value="{{ $item->image_car }}">

                                <select name="status" class="form-control">
                                    <option value="active" {{ $item->status == 'active' ? 'selected' : '' }}>
                                        Active
                                    </option>
                                    <option value="inactive" {{ $item->status == 'inactive' ? 'selected' : '' }}>
                                        Inactive
                                    </option>
                                </select>

                            </div>

                            <div class="modal-footer">
                                <button class="btn btn-primary">Update</button>
                            </div>

                        </form>
                    </div>
                </div>
                @endforeach

            </div>

        </div>
    </div>

</div>

<!-- MODAL TAMBAH -->
<div class="modal fade" id="addModal">
    <div class="modal-dialog">
        <form action="{{ route('carousel.store') }}" method="POST" class="modal-content">
            @csrf

            <div class="modal-header">
                <h5>Tambah Carousel</h5>
            </div>

            <div class="modal-body">
                <input type="text" name="tag" class="form-control mb-2" placeholder="Tag">
                <input type="text" name="title" class="form-control mb-2" placeholder="Title">
                <input type="text" name="image_url" class="form-control mb-2" placeholder="Image Background URL">
                <input type="text" name="image_car" class="form-control mb-2" placeholder="Image Car URL">

                <select name="status" class="form-control">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>

            <div class="modal-footer">
                <button class="btn btn-primary">Simpan</button>
            </div>

        </form>
    </div>
</div>

@endsection
