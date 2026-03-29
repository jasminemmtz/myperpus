<?php

namespace App\Http\Controllers;

use App\Models\Pengembalian;
use App\Models\DetailPeminjaman;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Http\Requests\PengembalianRequest;

class PengembalianController extends Controller
{
    public function store(PengembalianRequest $request)
    {
        $request->validate([
            'id_detail_peminjaman' => 'required|exists:detail_peminjaman,id',
            'tgl_kembali' => 'required|date',
        ]);

        $detail = DetailPeminjaman::with('peminjaman')->findOrFail($request->id_detail_peminjaman);

        // hitung denda
        $denda = 0;
        if ($request->tgl_kembali > $detail->peminjaman->tgl_jatuh_tempo) {
            $hari = Carbon::parse($detail->peminjaman->tgl_jatuh_tempo)
                ->diffInDays($request->tgl_kembali);
            $denda = $hari * 1000; // contoh: 1000 / hari
        }

        Pengembalian::create([
            'id_detail_peminjaman' => $detail->id,
            'tgl_kembali' => $request->tgl_kembali,
            'denda' => $denda,
        ]);

        // kembalikan stok buku
        $detail->buku->increment('stok', $detail->jumlah);

        // cek apakah masih ada detail yang belum dikembalikan
        $belumDikembalikan = DetailPeminjaman::where('id_peminjaman', $detail->id_peminjaman)
            ->whereDoesntHave('pengembalian')
            ->exists();

        if (!$belumDikembalikan) {
            $detail->peminjaman->update([
                'status' => 'dikembalikan'
            ]);
        }


        return back()->with('success','Buku berhasil dikembalikan');
    }
}
