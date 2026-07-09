@extends('layouts.admin')

@section('content')

<div class="card">

    <div class="card-header">
        <h3 class="card-title">Edit Barang</h3>
    </div>

    <form action="{{ route('barang.update', $barang->id) }}" method="POST">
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
                <label>Kode Barang</label>
                <input type="text"
                    name="kode_barang"
                    class="form-control"
                    value="{{ old('kode_barang', $barang->kode_barang) }}"
                    required>
            </div>

            <div class="form-group mb-3">
                <label>Nama Barang</label>
                <input type="text"
                    name="nama_barang"
                    class="form-control"
                    value="{{ old('nama_barang', $barang->nama_barang) }}"
                    required>
            </div>

            <div class="form-group mb-3">
                <label>Kategori</label>
                <select name="kategori_id" class="form-control" required>
                    <option value="">-- Pilih Kategori --</option>

                    @foreach($kategori as $k)
                        <option value="{{ $k->id }}"
                            {{ old('kategori_id', $barang->kategori_id) == $k->id ? 'selected' : '' }}>
                            {{ $k->nama_kategori }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="form-group mb-3">
                <label>Supplier</label>
                <select name="supplier_id" class="form-control" required>
                    <option value="">-- Pilih Supplier --</option>

                    @foreach($supplier as $s)
                        <option value="{{ $s->id }}"
                            {{ old('supplier_id', $barang->supplier_id) == $s->id ? 'selected' : '' }}>
                            {{ $s->nama_supplier }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="form-group mb-3">
                <label>Stok</label>
                <input type="number"
                    name="stok"
                    class="form-control"
                    value="{{ old('stok', $barang->stok) }}"
                    required>
            </div>

            <div class="form-group mb-3">
                <label>Harga</label>
                <input type="number"
                    name="harga"
                    class="form-control"
                    value="{{ old('harga', $barang->harga) }}"
                    required>
            </div>

            <div class="form-group mb-3">
                <label>Satuan</label>
                <input type="text"
                    name="satuan"
                    class="form-control"
                    value="{{ old('satuan', $barang->satuan) }}"
                    required>
            </div>

        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> Update
            </button>

            <a href="{{ route('barang.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

    </form>

</div>

@endsection