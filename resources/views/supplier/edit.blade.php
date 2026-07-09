@extends('layouts.admin')

@section('content')

<div class="card">

    <div class="card-header">
        <h3 class="card-title">Edit Supplier</h3>
    </div>

    <form action="{{ route('supplier.update', $supplier->id) }}" method="POST">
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
                <label>Nama Supplier</label>
                <input
                    type="text"
                    name="nama_supplier"
                    class="form-control"
                    value="{{ old('nama_supplier', $supplier->nama_supplier) }}"
                    required>
            </div>

            <div class="form-group mb-3">
                <label>Alamat</label>
                <textarea
                    name="alamat"
                    class="form-control"
                    rows="3">{{ old('alamat', $supplier->alamat) }}</textarea>
            </div>

            <div class="form-group mb-3">
                <label>Telepon</label>
                <input
                    type="text"
                    name="telepon"
                    class="form-control"
                    value="{{ old('telepon', $supplier->telepon) }}">
            </div>

            <div class="form-group mb-3">
                <label>Email</label>
                <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="{{ old('email', $supplier->email) }}">
            </div>

        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> Update
            </button>

            <a href="{{ route('supplier.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

    </form>

</div>

@endsection