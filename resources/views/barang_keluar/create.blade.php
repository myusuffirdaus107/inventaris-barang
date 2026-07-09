@extends('layouts.admin')

@section('content')

<div class="card">

    <div class="card-header">
        <h3 class="card-title">Tambah Barang Keluar</h3>
    </div>

    <form action="{{ route('barang_keluar.store') }}" method="POST">
        @csrf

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
                <label>Barang</label>
                <select name="barang_id" class="form-control" required>
                    <option value="">-- Pilih Barang --</option>
                    @foreach($barang as $b)
                        <option value="{{ $b->id }}">
                            {{ $b->kode_barang }} - {{ $b->nama_barang }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group mb-3">
                <label>Tanggal Keluar</label>
                <input type="date"
                    name="tanggal_keluar"
                    class="form-control"
                    value="{{ old('tanggal_keluar') }}"
                    required>
            </div>

            <div class="form-group mb-3">
                <label>Jumlah</label>
                <input type="number"
                    name="jumlah"
                    class="form-control"
                    min="1"
                    value="{{ old('jumlah') }}"
                    required>
            </div>

            <div class="form-group mb-3">
                <label>Tujuan</label>
                <input type="text"
                    name="tujuan"
                    class="form-control"
                    value="{{ old('tujuan') }}"
                    required>
            </div>

            <div class="form-group mb-3">
                <label>Keterangan</label>
                <textarea
                    name="keterangan"
                    class="form-control"
                    rows="3">{{ old('keterangan') }}</textarea>
            </div>

        </div>

        <div class="card-footer">

            <button class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan
            </button>

            <a href="{{ route('barang_keluar.index') }}"
                class="btn btn-secondary">
                Kembali
            </a>

        </div>

    </form>

</div>

@endsection