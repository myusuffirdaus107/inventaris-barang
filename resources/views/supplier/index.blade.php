@extends('layouts.admin')

@section('content')

<div class="card">

    <div class="card-header">

        <h3 class="card-title">
            Data Supplier
        </h3>

        <div class="card-tools">

            <a href="{{ route('supplier.create') }}"
                class="btn btn-primary">

                <i class="fas fa-plus"></i>

                Tambah

            </a>

        </div>

    </div>

    <div class="card-body">

        <table class="table table-bordered table-striped" id="tableSupplier">

            <thead>

            <tr>

                <th>No</th>

                <th>Nama Supplier</th>

                <th>Alamat</th>

                <th>Telepon</th>

                <th>Email</th>

                <th width="150">Aksi</th>

            </tr>

            </thead>

            <tbody>

            @foreach($supplier as $item)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>{{ $item->nama_supplier }}</td>

                <td>{{ $item->alamat }}</td>

                <td>{{ $item->telepon }}</td>

                <td>{{ $item->email }}</td>

                <td>

                    <a href="{{ route('supplier.edit',$item->id) }}"
                        class="btn btn-warning btn-sm">

                        Edit

                    </a>

                    <form
                        action="{{ route('supplier.destroy',$item->id) }}"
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

    $('#tableSupplier').DataTable();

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