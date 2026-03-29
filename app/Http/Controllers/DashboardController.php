<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;


class DashboardController extends Controller
{
    public function index()
    {
        // Peminjaman bulanan
        
        $peminjaman = Peminjaman::selectRaw('MONTH(tgl_pinjam) as bulan, COUNT(*) as total')
            ->whereYear('tgl_pinjam', date('Y'))
            ->groupBy('bulan')
            ->pluck('total', 'bulan')
            ->toArray();

        // Pastikan semua bulan ada, default 0 jika tidak ada data
        $peminjamanBulanan = [];
        for ($i = 1; $i <= 12; $i++) {
            $peminjamanBulanan[$i] = $peminjaman[$i] ?? 0;
        }
        // Jumlah buku per kategori (pakai join)
        $kategoriBuku = DB::table('buku')
            ->join('kategori', 'buku.id_kategori', '=', 'kategori.id')
            ->select('kategori.nama_kategori as kategori', DB::raw('COUNT(*) as total'))
            ->groupBy('kategori.nama_kategori')
            ->pluck('total', 'kategori') // hasil: Collection key=kategori, value=total
            ->toArray();

        return view('dashboard.new', [
            'totalAnggota' => Anggota::count(),
            'totalBuku' => Buku::count(),
            'bukuTersedia' => Buku::where('stok','>',0)->sum('stok'),
            'peminjamanHariIni' => Peminjaman::whereDate('created_at', Carbon::today())->count(),
            'peminjamanBulanan' => $peminjamanBulanan,
            'kategoriBuku' => $kategoriBuku,
        ]);
    }
    
    public function exportPdf()
    {
        // ===== PEMINJAMAN BULANAN (SAMA DENGAN INDEX) =====
        $peminjaman = Peminjaman::selectRaw('MONTH(tgl_pinjam) as bulan, COUNT(*) as total')
            ->whereYear('tgl_pinjam', date('Y'))
            ->groupBy('bulan')
            ->pluck('total', 'bulan')
            ->toArray();

        // pastikan bulan 1–12 ada
        $peminjamanBulanan = [];
        for ($i = 1; $i <= 12; $i++) {
            $peminjamanBulanan[$i] = $peminjaman[$i] ?? 0;
        }

        // ===== KATEGORI BUKU (SAMA DENGAN INDEX) =====
        $kategoriBuku = DB::table('buku')
            ->join('kategori', 'buku.id_kategori', '=', 'kategori.id')
            ->select('kategori.nama_kategori as kategori', DB::raw('COUNT(*) as total'))
            ->groupBy('kategori.nama_kategori')
            ->pluck('total', 'kategori')
            ->toArray();

        // ===== DATA RINGKASAN (SAMA DENGAN INDEX) =====
        $data = [
            'totalAnggota' => Anggota::count(),
            'totalBuku' => Buku::count(),
            'bukuTersedia' => Buku::where('stok','>',0)->sum('stok'),
            'peminjamanHariIni' => Peminjaman::whereDate('created_at', Carbon::today())->count(),
            'peminjamanBulanan' => $peminjamanBulanan,
            'kategoriBuku' => $kategoriBuku,
        ];

        // ===== GENERATE PDF =====
        $pdf = Pdf::loadView('dashboard.export-pdf', $data)
            ->setPaper('A4', 'portrait');

        return $pdf->download('dashboard-perpustakaan.pdf');
    }


}
