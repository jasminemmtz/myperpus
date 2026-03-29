<?php

namespace App\Http\Controllers;
use App\Models\Jenis;
use Illuminate\Http\Request;
use App\Http\Requests\JenisRequest;

class JenisController extends Controller
{
    public function index(Request $request)
    {
        $jenis = Jenis::when($request->q, function ($query) use ($request) {
            $query->where('nama_jenis', 'like', "%{$request->q}%");
        })->paginate(10);

        return view('jenis.index', compact('jenis'));
    }


    public function create()
    {
        return view('jenis.create');
    }

    public function store(JenisRequest $request)
    {
        Jenis::create($request->all());
        return redirect()->route('jenis.index')->with('success','Data berhasil ditambahkan');
    }

    public function edit(Jenis $jeni)
    {
        return view('jenis.edit', ['jenis' => $jeni]);
    }

    public function update(JenisRequest $request, Jenis $jeni)
    {
        $jeni->update($request->all());
        return redirect()->route('jenis.index')
            ->with('success','Data berhasil diupdate');
    }

    public function destroy(Jenis $jeni)
    {
        $jeni->delete();
        return redirect()->route('jenis.index')
            ->with('success','Data berhasil dihapus');
    }

}
