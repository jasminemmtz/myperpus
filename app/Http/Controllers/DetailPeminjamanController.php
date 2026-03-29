<?php

namespace App\Http\Controllers;

use App\Models\DetailPeminjaman;
use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Http\Request;
use App\Http\Requests\DetailPeminjamanRequest;

class DetailPeminjamanController extends Controller
{
    public function store(DetailPeminjamanRequest $request)
    {
        $request->validate([
            'id_peminjaman' => 'required|exists:peminjaman,id',
            'id_buku' => 'required|exists:buku,id',
            'jumlah' => 'required|integer|min:1',
        ]);

        $buku = Buku::findOrFail($request->id_buku);

        // cek stok
        if ($buku->stok < $request->jumlah) {
            return back()->withErrors(['jumlah' => 'Stok buku tidak mencukupi']);
        }

        DetailPeminjaman::create([
            'id_peminjaman' => $request->id_peminjaman,
            'id_buku' => $request->id_buku,
            'jumlah' => $request->jumlah,
        ]);

        // kurangi stok buku
        $buku->decrement('stok', $request->jumlah);

        return back()->with('success','Buku berhasil ditambahkan ke peminjaman');
    }

    public function destroy(DetailPeminjaman $detailPeminjaman)
    {
        // kembalikan stok
        $detailPeminjaman->buku->increment('stok', $detailPeminjaman->jumlah);

        $detailPeminjaman->delete();

        return back()->with('success','Detail peminjaman dihapus');
    }
}
