<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Anggota;
use Illuminate\Http\Request;
use App\Http\Requests\PeminjamanRequest;
use App\Exports\PeminjamanExport;
use Maatwebsite\Excel\Facades\Excel;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $peminjaman = Peminjaman::with('anggota')
            ->when($request->q, function ($query) use ($request) {
                $query->whereHas('anggota', function ($q) use ($request) {
                    $q->where('nama', 'like', "%{$request->q}%");
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('peminjaman.index', compact('peminjaman'));
    }


    public function create()
    {
        return view('peminjaman.create', [
            'anggota' => Anggota::all(),
        ]);
    }

    public function store(PeminjamanRequest $request)
    {
        $request->validate([
            'id_anggota' => 'required|exists:anggotas,id',
            'tgl_pinjam' => 'required|date',
            'tgl_jatuh_tempo' => 'required|date|after_or_equal:tgl_pinjam',
        ]);

        Peminjaman::create([
            'id_anggota' => $request->id_anggota,
            'tgl_pinjam' => $request->tgl_pinjam,
            'tgl_jatuh_tempo' => $request->tgl_jatuh_tempo,
            'status' => 'dipinjam',
        ]);

        return redirect()->route('peminjaman.index')
            ->with('success','Peminjaman berhasil dibuat');
    }

    public function show(Peminjaman $peminjaman)
    {
        $peminjaman->load(['anggota','detailPeminjaman.buku']);
        return view('peminjaman.show', compact('peminjaman'));
    }

    public function destroy(Peminjaman $peminjaman)
    {
        $peminjaman->delete();

        return redirect()->route('peminjaman.index')
            ->with('success','Data peminjaman berhasil dihapus');
    }
    
    public function exportExcel()
    {
        return Excel::download(
            new PeminjamanExport,
            'data-peminjaman.xlsx'
        );
    }

}
