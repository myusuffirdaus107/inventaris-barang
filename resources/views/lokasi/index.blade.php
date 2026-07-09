@extends('layouts.admin')

@section('content')

<div class="card">

    <div class="card-header">

        <h3 class="card-title">
            Data Lokasi
        </h3>

        <div class="card-tools">

            <a href="{{ route('lokasi.create') }}"
                class="btn btn-primary">

                <i class="fas fa-plus"></i>

                Tambah

            </a>

        </div>

    </div>

    <div class="card-body">

        <table class="table table-bordered table-striped" id="tableKategori">

            <thead>

            <tr>

                <th>No</th>

                <th>Kode Lokasi</th>

                <th>Nama Lokasi</th>

                <th>Keterangan</th>

                <th width="150">Aksi</th>

            </tr>

            </thead>

            <tbody>

            @foreach($lokasi as $item)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>{{ $item->kode_lokasi }}</td>

                <td>{{ $item->nama_lokasi }}</td>

                <td>{{ $item->keterangan }}</td>

                <td>

                    <a href="{{ route('lokasi.edit',$item->id) }}"
                        class="btn btn-warning btn-sm">

                        Edit

                    </a>

                    <form
                        action="{{ route('lokasi.destroy',$item->id) }}"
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

    $('#tableKategori').DataTable();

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