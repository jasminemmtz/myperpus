<?php

namespace App\Http\Controllers;
use App\Models\Kategori;
use Illuminate\Http\Request;
use App\Http\Requests\KategoriRequest;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $kategori = Kategori::when($request->q, function ($query) use ($request) {
            $query->where('nama_kategori', 'like', "%{$request->q}%");
        })->paginate(10);

        return view('kategori.index', compact('kategori'));
    }


    public function create()
    {
        return view('kategori.create');
    }

    public function store(KategoriRequest $request)
    {
        Kategori::create($request->all());
        return redirect()->route('kategori.index')->with('success','Data berhasil ditambahkan');
    }

    public function edit(Kategori $kategori)
    {
        return view('kategori.edit', compact('kategori'));
    }

    public function update(KategoriRequest $request, Kategori $kategori)
    {
        $kategori->update($request->all());
        return redirect()->route('kategori.index')->with('success','Data berhasil diupdate');
    }

    public function destroy(Kategori $kategori)
    {
        $kategori->delete();
        return redirect()->route('kategori.index')->with('success','Data berhasil dihapus');
    }
}
