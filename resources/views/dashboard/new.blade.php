@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard Perpustakaan</h1>
        <a href="{{ route('dashboard.export.pdf') }}"  class="btn btn-sm btn-danger shadow-sm">
            <i class="fas fa-file-pdf"></i> Export to PDF
        </a>

    </div>

    <!-- Content Row -->
    <div class="row">

        <!-- Jumlah Anggota -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Anggota
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $totalAnggota }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Jumlah Buku -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Buku
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $totalBuku }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-book fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Peminjaman Hari Ini -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Peminjaman Hari Ini
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $peminjamanHariIni }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-folder-open fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Buku Tersedia -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Buku Tersedia
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $bukuTersedia }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-book-open fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Content Row -->
    <div class="row">

        <!-- Area Chart: Peminjaman Bulanan -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Peminjaman Bulanan</h6>
                </div>
                <div class="card-body">
                    <div class="chart-area">
                        <canvas id="myRealAreaChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pie Chart: Distribusi Kategori Buku -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4" style="height: 410px;">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Distribusi Kategori Buku</h6>
                </div>
                <div class="card-body">
                    <div class="chart-pie pt-4 pb-2">
                        <canvas id="myRealPieChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection

@php
$namaBulan = [
    1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
    5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
    9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
];

// Konversi bulan angka ke nama
$areaLabels = array_map(fn($m) => $namaBulan[$m], array_keys($peminjamanBulanan));
@endphp

@push('after-scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    // === AREA CHART PEMINJAMAN BULANAN ===
    const ctxArea = document.getElementById('myRealAreaChart').getContext('2d');

    

    const areaLabels =  @json($areaLabels);
    const areaData = @json(array_values($peminjamanBulanan));

    // Hapus chart lama jika ada
    let existingAreaChart = Chart.getChart("myRealAreaChart");
    if (existingAreaChart) existingAreaChart.destroy();

    new Chart(ctxArea, {
        type: 'line',
        data: {
            labels: areaLabels,
            datasets: [{
                label: "Peminjaman",
                data: areaData,
                backgroundColor: "rgba(78, 115, 223, 0.05)",
                borderColor: "#4e73df",
                pointBackgroundColor: "#4e73df",
                pointBorderColor: "#4e73df",
                pointHoverBackgroundColor: "#4e73df",
                pointHoverBorderColor: "#4e73df",
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            maintainAspectRatio: false,
            responsive: true,
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { color: "#858796" }
                },
                y: {
                    beginAtZero: true,
                    ticks: {
                        color: "#858796",
                        stepSize: 1  // <- paksa increment 1
                    },
                    grid: { color: "rgba(234, 236, 244, 1)", zeroLineColor: "rgba(234, 236, 244, 1)" },
                }
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: "rgb(255,255,255)",
                    titleColor: "#6e707e",
                    bodyColor: "#858796",
                    borderColor: '#dddfeb',
                    borderWidth: 1,
                    displayColors: false,
                    padding: 10
                }
            }
        }
    });

    // === PIE CHART DISTRIBUSI KATEGORI BUKU ===
    const ctxPie = document.getElementById('myRealPieChart'); // ID canvas
    
    // Data dari Laravel
    const pieLabels = @json(array_keys($kategoriBuku));
    const pieData = @json(array_values($kategoriBuku));
    const pieColors = ['#4e73df','#1cc88a','#36b9cc','#f6c23e','#e74a3b','#858796','#343a40','#adb5bd'].slice(0, pieData.length);
    const pieHoverColors = ['#2e59d9','#17a673','#2c9faf','#f4b619','#be2617','#6c757d','#1c1c1c','#6c757d'].slice(0, pieData.length);

    // Hapus chart lama jika ada
    let existingChart = Chart.getChart("myRealPieChart");
    if (existingChart) existingChart.destroy();

    new Chart(ctxPie, {
        type: 'doughnut',
        data: {
            labels: pieLabels,
            datasets: [{
                data: pieData,
                backgroundColor: pieColors,
                hoverBackgroundColor: pieHoverColors,
                hoverBorderColor: "rgba(234, 236, 244, 1)",
                borderWidth: 1
            }]
        },
        options: {
            maintainAspectRatio: false,
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    display: true
                },
                tooltip: {   // desain tooltip mirip template lama
                    backgroundColor: "rgb(255,255,255)",
                    titleColor: "#6e707e",
                    bodyColor: "#858796",
                    borderColor: '#dddfeb',
                    borderWidth: 1,
                    padding: 10,
                    displayColors: false
                }
            },
            cutout: '80%'  // sama seperti cutoutPercentage lama
        }
    });
});
</script>
@endpush
