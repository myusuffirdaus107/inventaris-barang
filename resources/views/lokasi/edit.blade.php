@extends('layouts.admin')

@section('content')

<div class="card">

    <div class="card-header">
        <h3 class="card-title">Edit Lokasi</h3>
    </div>

    <form action="{{ route('lokasi.update', $lokasi->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="form-group mb-3">
                    <label>Kode Lokasi</label>
                    <input
                        type="text"
                        name="kode_lokasi"
                        class="form-control"
                        value="{{ old('kode_lokasi', $lokasi->kode_lokasi) }}"
                        required>
            </div>

            <div class="form-group mb-3">
                <label>Nama Lokasi</label>
                <input
                    type="text"
                    name="nama_lokasi"
                    class="form-control"
                    value="{{ old('nama_lokasi', $lokasi->nama_lokasi) }}"
                    required>
            </div>

            <div class="form-group mb-3">
                <label>Keterangan</label>
                <textarea
                    name="keterangan"
                    class="form-control"
                    rows="4">{{ old('keterangan', $lokasi->keterangan) }}</textarea>
            </div>

        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> Update
            </button>

            <a href="{{ route('lokasi.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

    </form>

</div>

@endsection