<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;
use App\Http\Requests\PerpanjanganRequest;

class PerpanjanganController extends Controller
{
    public function store(PerpanjanganRequest $request)
    {
        $peminjaman = Peminjaman::findOrFail($request->id_peminjaman);

        // hanya boleh diperpanjang kalau masih dipinjam
        if ($peminjaman->status !== 'dipinjam') {
            return back()->withErrors('Peminjaman sudah selesai');
        }

        // BATAS MAKSIMAL 2 KALI
        if ($peminjaman->jumlah_perpanjangan >= 2) {
            return back()->with('error', 'Perpanjangan maksimal 2 kali');
        }

        $peminjaman->update([
            'tgl_jatuh_tempo' => $request->tgl_jatuh_tempo,
            'jumlah_perpanjangan' => $peminjaman->jumlah_perpanjangan + 1,
            'status' => 'dipinjam',
        ]);

        return back()->with('success','Peminjaman berhasil diperpanjang');
    }

}

