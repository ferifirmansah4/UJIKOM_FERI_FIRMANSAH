@extends('layouts.master')
@section('content')

<style>

    .stats-card-mini {
        height: 200px;
    }
</style>

<div class="content-wrapper">

    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-primary text-white me-2">
                <i class="mdi mdi-home"></i>
            </span> Dashboard
        </h3>
    </div>

    {{-- ===================== BAGIAN ATAS ===================== --}}
    <div class="row">

        {{-- Total Pelanggan --}}
        <div class="col-md-3 stretch-card grid-margin">
            <div class="card bg-gradient-info card-img-holder text-white stats-card-mini">
                <div class="card-body">
                    <img src="assets/images/dashboard/circle.svg" class="card-img-absolute" alt="circle-image" />
                    <h4 class="font-weight-normal mb-3">Total Pelanggan
                        <i class="mdi mdi-account-multiple mdi-24px float-end"></i>
                    </h4>
                    <h2 class="mb-3">{{ $totalPelanggan }}</h2>
                </div>
            </div>
        </div>

        {{-- Total Produk --}}
        <div class="col-md-3 stretch-card grid-margin">
            <div class="card bg-gradient-success card-img-holder text-white stats-card-mini">
                <div class="card-body">
                    <img src="assets/images/dashboard/circle.svg" class="card-img-absolute" alt="circle-image" />
                    <h4 class="font-weight-normal mb-3">Total Produk
                        <i class="mdi mdi-package-variant mdi-24px float-end"></i>
                    </h4>
                    <h2 class="mb-3">{{ $totalProduk }}</h2>
                </div>
            </div>
        </div>

        {{-- Total Stok --}}
        <div class="col-md-3 stretch-card grid-margin">
            <div class="card bg-gradient-warning card-img-holder text-white stats-card-mini">
                <div class="card-body">
                    <img src="assets/images/dashboard/circle.svg" class="card-img-absolute" alt="circle-image" />
                    <h4 class="font-weight-normal mb-3">Total Stok Produk
                        <i class="mdi mdi-cube-outline mdi-24px float-end"></i>
                    </h4>
                    <h2 class="mb-3">{{ $totalStok - $totaljumlah}}</h2>
                </div>
            </div>
        </div>

        {{-- Total Penjualan --}}
        <div class="col-md-3 stretch-card grid-margin">
            <div class="card bg-gradient-danger card-img-holder text-white stats-card-mini">
                <div class="card-body">
                    <img src="assets/images/dashboard/circle.svg" class="card-img-absolute" alt="circle-image" />
                    <h4 class="font-weight-normal mb-3">Total Penjualan
                        <i class="mdi mdi-cart-outline mdi-24px float-end"></i>
                    </h4>
                    <h2 class="mb-3">{{ $totalPenjualan }}</h2>
                </div>
            </div>
        </div>

    </div>

    {{-- ===================== BAGIAN STATISTIK BAWAH ===================== --}}
    <div class="row">

        {{-- Grafik Kunjungan / Penjualan --}}
        <div class="col-md-7 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Statistik Penjualan Mingguan</h4>
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>

        {{-- Donut Chart Produk --}}
        <div class="col-md-5 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Kategori Produk</h4>
                    <canvas id="productChart"></canvas>
                </div>
            </div>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

    const ctxSales = document.getElementById('salesChart').getContext('2d');
    new Chart(ctxSales, {
        type: 'line',
        data: {
            labels: ["Sen", "Sel", "Rab", "Kam", "Jum", "Sab", "Min"],
            datasets: [{
                label: 'Penjualan',
                data: [{{ $totalPenjualan }} * 2, 109, 276, {{ $totalPenjualan }} *8,108, {{ $totalPenjualan }} *3, 200],
                borderColor: '#ff5722',
                backgroundColor: 'rgba(255,87,34,0.2)',
                borderWidth: 3
            }]
        },
    });

    // Chart Donut Produk
    const ctxProduct = document.getElementById('productChart').getContext('2d');
    new Chart(ctxProduct, {
        type: 'doughnut',
        data: {
            labels: ["Stok Ada", "Stok Menipis", "Stok Habis"],
            datasets: [{
                data: [{{ $totalStok }}, 2000, 200],
                backgroundColor: ['#4caf50', '#ffc107', '#f44336']
            }]
        }
    });
</script>

@endsection
