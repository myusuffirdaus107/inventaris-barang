@extends('layouts.admin')

@section('content')

<div class="row">

    <!-- Total Barang -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $barang }}</h3>
                <p>Total Barang</p>
            </div>
            <div class="icon">
                <i class="fas fa-box"></i>
            </div>
        </div>
    </div>

    <!-- Kategori -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $kategori }}</h3>
                <p>Kategori</p>
            </div>
            <div class="icon">
                <i class="fas fa-tags"></i>
            </div>
        </div>
    </div>

    <!-- Supplier -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $supplier }}</h3>
                <p>Supplier</p>
            </div>
            <div class="icon">
                <i class="fas fa-truck"></i>
            </div>
        </div>
    </div>

    <!-- Lokasi -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>{{ $lokasi }}</h3>
                <p>Lokasi</p>
            </div>
            <div class="icon">
                <i class="fas fa-map-marker-alt"></i>
            </div>
        </div>
    </div>

    <!-- Barang Masuk -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3>{{ $barangMasuk }}</h3>
                <p>Barang Masuk</p>
            </div>
            <div class="icon">
                <i class="fas fa-arrow-down"></i>
            </div>
        </div>
    </div>

    <!-- Barang Keluar -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-secondary">
            <div class="inner">
                <h3>{{ $barangKeluar }}</h3>
                <p>Barang Keluar</p>
            </div>
            <div class="icon">
                <i class="fas fa-arrow-up"></i>
            </div>
        </div>
    </div>

</div>

<div class="row">

    <div class="col-md-12">

        <div class="card">

            <div class="card-header">
                <h3 class="card-title">
                    Statistik Inventaris Barang
                </h3>
            </div>

            <div class="card-body">
                <canvas id="myChart" height="100"></canvas>
            </div>

        </div>

    </div>

</div>

@endsection

@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx = document.getElementById('myChart');

new Chart(ctx, {

    type: 'bar',

    data: {

        labels: [
            'Barang',
            'Kategori',
            'Supplier',
            'Lokasi',
            'Barang Masuk',
            'Barang Keluar'
        ],

        datasets: [{

            label: 'Jumlah Data',

            data: [
                {{ $barang }},
                {{ $kategori }},
                {{ $supplier }},
                {{ $lokasi }},
                {{ $barangMasuk }},
                {{ $barangKeluar }}
            ],

            backgroundColor: [
                '#17a2b8',
                '#28a745',
                '#ffc107',
                '#dc3545',
                '#007bff',
                '#6c757d'
            ],

            borderWidth: 1

        }]

    },

    options: {

        responsive: true,

        plugins: {

            legend: {
                display: true
            }

        },

        scales: {

            y: {
                beginAtZero: true
            }

        }

    }

});

</script>

@endpush