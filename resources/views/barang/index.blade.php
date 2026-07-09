@extends('layouts.admin')

@section('content')

<div class="card">

    <div class="card-header">

        <h3 class="card-title">
            Data Barang
        </h3>

        <div class="card-tools">

            <a href="{{ route('barang.create') }}"
                class="btn btn-primary">

                <i class="fas fa-plus"></i>

                Tambah

            </a>

            <a href="{{ route('barang.pdf') }}"
                class="btn btn-danger">
                <i class="fas fa-file-pdf"></i>
                PDF
            </a>

            <a href="{{ route('barang.excel') }}" class="btn btn-success">
                <i class="fas fa-file-excel"></i> 
                Export Excel
            </a>

        </div>


    </div>

    <div class="card-body">
        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif
        <table class="table table-bordered table-striped" id="tableBarang">

            <thead>

            <tr>

                <th>No</th>

                <th>Kode Barang</th>

                <th>Nama Barang</th>

                <th>Kategori</th>

                <th>Supplier</th>

                <th>Stok</th>

                <th>Harga</th>

                <th>Satuan</th>

                <th width="150">Aksi</th>

            </tr>

            </thead>

            <tbody>

            @foreach($barang as $item)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>{{ $item->kode_barang }}</td>

                <td>{{ $item->nama_barang }}</td>

                <td>{{ $item->kategori->nama_kategori }}</td>

                <td>{{ $item->supplier->nama_supplier }}</td>

                <td>{{ $item->stok }}</td>

                <td>Rp {{ number_format($item->harga,0,',','.') }}</td>

                <td>

                    <a href="{{ route('barang.edit',$item->id) }}"
                        class="btn btn-warning btn-sm">

                        Edit

                    </a>

                    <form
                        action="{{ route('barang.destroy',$item->id) }}"
                        method="POST"
                        class="d-inline form-delete">

                        @csrf
                        @method('DELETE')

                        <button
                            class="btn btn-danger btn-sm">

                            Hapus

                        </button>

                    </form>

                </td>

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

    $('#tableBarang').DataTable();

});

$('.form-delete').submit(function(e){

    e.preventDefault();

    let form=this;

    Swal.fire({

        title:'Hapus Data?',

        text:'Data tidak bisa dikembalikan',

        icon:'warning',

        showCancelButton:true,

        confirmButtonText:'Ya',

        cancelButtonText:'Batal'

    }).then((result)=>{

        if(result.isConfirmed){

            form.submit();

        }

    });

});

</script>

@endpush