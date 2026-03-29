<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Penerbit;
use App\Models\Kategori;
use App\Models\Jenis;
use Illuminate\Http\Request;
use App\Http\Requests\BukuRequest;
use Illuminate\Support\Facades\Storage;
use App\Exports\BukuExport;
use Maatwebsite\Excel\Facades\Excel;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $buku = Buku::with(['penerbit','kategori','jenis'])
            ->when($request->q, function ($query) use ($request) {

                $search = $request->q;

                $query->where(function ($q) use ($search) {

                    $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('penulis', 'like', "%{$search}%")
                    ->orWhere('tahun_terbit', 'like', "%{$search}%")

                    ->orWhereHas('penerbit', function ($q) use ($search) {
                        $q->where('nama_penerbit', 'like', "%{$search}%");
                    })
                    ->orWhereHas('kategori', function ($q) use ($search) {
                        $q->where('nama_kategori', 'like', "%{$search}%");
                    })
                    ->orWhereHas('jenis', function ($q) use ($search) {
                        $q->where('nama_jenis', 'like', "%{$search}%");
                    });

                });
            })
            ->paginate(10)
            ->withQueryString(); // ⬅ supaya search tidak hilang saat pindah halaman

        return view('buku.index', compact('buku'));
    }



    public function create()
    {
        return view('buku.create', [
            'penerbit' => Penerbit::all(),
            'kategori' => Kategori::all(),
            'jenis' => Jenis::all(),
        ]);
    }

    public function store(BukuRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('buku', 'public');
        }

        Buku::create($data);

        return redirect()->route('buku.index')
            ->with('success', 'Buku berhasil ditambahkan');
    }


    public function edit(Buku $buku)
    {
        return view('buku.edit', [
            'buku' => $buku,
            'penerbit' => Penerbit::all(),
            'kategori' => Kategori::all(),
            'jenis' => Jenis::all(),
        ]);
    }

    public function update(BukuRequest $request, Buku $buku)
    {
        $data = $request->validated();

        if ($request->hasFile('gambar')) {

            // hapus gambar lama
            if ($buku->gambar && Storage::disk('public')->exists($buku->gambar)) {
                Storage::disk('public')->delete($buku->gambar);
            }

            // upload gambar baru
            $data['gambar'] = $request->file('gambar')->store('buku', 'public');
        }

        $buku->update($data);

        return redirect()->route('buku.index')
            ->with('success', 'Buku berhasil diupdate');
    }


    public function destroy(Buku $buku)
    {
        if ($buku->gambar && Storage::disk('public')->exists($buku->gambar)) {
            Storage::disk('public')->delete($buku->gambar);
        }

        $buku->delete();

        return redirect()->route('buku.index')
            ->with('success', 'Buku berhasil dihapus');
    }

    public function exportExcel()
    {
        return Excel::download(new BukuExport, 'data-buku.xlsx');
    }

}