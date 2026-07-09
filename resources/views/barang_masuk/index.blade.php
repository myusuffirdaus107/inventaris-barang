@extends('layouts.admin')

@section('content')

<div class="card">

    <div class="card-header">

        <h3 class="card-title">Data Barang Masuk</h3>

        <div class="card-tools">
            <a href="{{ route('barang_masuk.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah
            </a>
        </div>

    </div>

    <div class="card-body">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table table-bordered table-striped" id="tableBarangMasuk">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Barang</th>
                    <th>Jumlah</th>
                    <th>User</th>
                    <th>Keterangan</th>
                </tr>
            </thead>

            <tbody>

            @foreach($barangMasuk as $item)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $item->tanggal_masuk }}</td>

                    <td>{{ $item->barang->nama_barang }}</td>

                    <td>{{ $item->jumlah }}</td>

                    <td>{{ $item->user->name }}</td>

                    <td>{{ $item->keterangan }}</td>

                </tr>

            @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection

@push('scripts')

<script>

$(function(){

    $('#tableBarangMasuk').DataTable();

});

</script>

@endpush