@extends('layouts.admin')

@section('content')

<div class="card">

    <div class="card-header">

        <h3 class="card-title">Data Barang Keluar</h3>

        <div class="card-tools">
            <a href="{{ route('barang_keluar.create') }}" class="btn btn-primary">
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

        <table class="table table-bordered table-striped" id="tableBarangKeluar">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Barang</th>
                    <th>Jumlah</th>
                    <th>Tujuan</th>
                    <th>User</th>
                    <th>Keterangan</th>
                </tr>
            </thead>

            <tbody>

            @foreach($barangKeluar as $item)

                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->tanggal_keluar }}</td>
                    <td>{{ $item->barang->nama_barang }}</td>
                    <td>{{ $item->jumlah }}</td>
                    <td>{{ $item->tujuan }}</td>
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

    $('#tableBarangKeluar').DataTable();

});

</script>

@endpush