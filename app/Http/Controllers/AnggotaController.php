<?php

namespace App\Http\Controllers;
use App\Models\Anggota;
use Illuminate\Http\Request;
use App\Http\Requests\AnggotaRequest;
use App\Exports\AnggotaExport;
use Maatwebsite\Excel\Facades\Excel;

class AnggotaController extends Controller
{
    public function index(Request $request)
    {
        $anggota = Anggota::when($request->q, function ($query) use ($request) {
            $query->where('nama', 'like', "%{$request->q}%");
        })->paginate(10);

        return view('anggota.index', compact('anggota'));
    }


    public function create()
    {
        return view('anggota.create');
    }

    public function store(AnggotaRequest $request)
    {
        Anggota::create($request->all());
        return redirect()->route('anggota.index')
            ->with('success','Anggota berhasil ditambahkan');
    }

    public function edit(Anggota $anggotum)
    {
        return view('anggota.edit', ['anggota' => $anggotum]);
    }

    public function update(AnggotaRequest $request, Anggota $anggotum)
    {
        $anggotum->update($request->all());
        return redirect()->route('anggota.index')
            ->with('success','Anggota berhasil diupdate');
    }

    public function destroy(Anggota $anggotum)
    {
        $anggotum->delete();
        return redirect()->route('anggota.index')
            ->with('success','Anggota berhasil dihapus');
    }
    public function exportExcel()
    {
        return Excel::download(
            new AnggotaExport,
            'data-anggota.xlsx'
        );
    }

}