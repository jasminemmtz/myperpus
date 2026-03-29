<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Dashboard Perpustakaan</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #333;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        /* ==== CARD ==== */
        .row {
            width: 100%;
            margin-bottom: 15px;
        }

        .card {
            display: inline-block;
            width: 21%;
            border: 1px solid #ddd;
            padding: 10px;
            margin-right: 3px;
            vertical-align: top;
        }

        .card-title {
            font-size: 10px;
            text-transform: uppercase;
            color: #666;
        }

        .card-value {
            font-size: 18px;
            font-weight: bold;
        }

        /* ==== TABLE ==== */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 6px;
            text-align: center;
        }

        th {
            background: #f2f2f2;
        }

        .section-title {
            margin-top: 20px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<h2>Laporan Dashboard Perpustakaan</h2>

<!-- ===== SUMMARY CARDS ===== -->
<div class="row">
    <div class="card">
        <div class="card-title">Total Anggota</div>
        <div class="card-value">{{ $totalAnggota }}</div>
    </div>

    <div class="card">
        <div class="card-title">Total Buku</div>
        <div class="card-value">{{ $totalBuku }}</div>
    </div>

    <div class="card">
        <div class="card-title">Peminjaman Hari Ini</div>
        <div class="card-value">{{ $peminjamanHariIni }}</div>
    </div>

    <div class="card">
        <div class="card-title">Buku Tersedia</div>
        <div class="card-value">{{ $bukuTersedia }}</div>
    </div>
</div>

<!-- ===== PEMINJAMAN BULANAN ===== -->
<div class="section-title">Peminjaman Bulanan</div>
<table>
    <tr>
        <th>Bulan</th>
        <th>Total Peminjaman</th>
    </tr>
    @foreach($peminjamanBulanan as $bulan => $total)
    <tr>
        <td>{{ $bulan }}</td>
        <td>{{ $total }}</td>
    </tr>
    @endforeach
</table>

<!-- ===== KATEGORI BUKU ===== -->
<div class="section-title">Distribusi Kategori Buku</div>
<table>
    <tr>
        <th>Kategori</th>
        <th>Jumlah Buku</th>
    </tr>
    @foreach($kategoriBuku as $kategori => $total)
    <tr>
        <td>{{ $kategori }}</td>
        <td>{{ $total }}</td>
    </tr>
    @endforeach
</table>

</body>
</html>
