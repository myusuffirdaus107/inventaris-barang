@extends('layouts.admin')

@section('content')

<div class="card">

<div class="card-header">

<h3>Edit Kategori</h3>

</div>

<form
action="{{ route('kategori.update',$kategori->id) }}"
method="POST">

@csrf
@method('PUT')

<div class="card-body">

<div class="form-group">

<label>Nama</label>

<input
type="text"
name="nama_kategori"
value="{{ $kategori->nama_kategori }}"
class="form-control">

</div>

<div class="form-group">

<label>Deskripsi</label>

<textarea
name="deskripsi"
class="form-control">{{ $kategori->deskripsi }}</textarea>

</div>

</div>

<div class="card-footer">

<button class="btn btn-success">

Update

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