@extends('layouts.admin')

@section('content')

<div class="card">

<div class="card-header">

<h3>Tambah Kategori</h3>

</div>

<form action="{{ route('kategori.store') }}" method="POST">

@csrf

<div class="card-body">

<div class="form-group">

<label>Nama Kategori</label>

<input
type="text"
name="nama_kategori"
class="form-control"
required>

</div>

<div class="form-group">

<label>Deskripsi</label>

<textarea
name="deskripsi"
class="form-control"></textarea>

</div>

</div>

<div class="card-footer">

<button class="btn btn-primary">

Simpan

</button>

<a
href="{{ route('kategori.index') }}"
class="btn btn-secondary">

Kembali

</a>

</div>

</form>

</div>

@endsection