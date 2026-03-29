<?php

namespace App\Http\Controllers;
use App\Models\Penerbit;
use Illuminate\Http\Request;
use App\Http\Requests\PenerbitRequest;

class PenerbitController extends Controller
{
    public function index(Request $request)
    {
        $penerbit = Penerbit::when($request->q, function ($query) use ($request) {
            $query->where('nama_penerbit', 'like', "%{$request->q}%");
        })->paginate(10);

        return view('penerbit.index', compact('penerbit'));
    }


    public function create()
    {
        return view('penerbit.create');
    }

    public function store(PenerbitRequest $request)
    {
        Penerbit::create($request->all());
        return redirect()->route('penerbit.index')->with('success','Data berhasil ditambahkan');
    }

    public function edit(Penerbit $penerbit)
    {
        return view('penerbit.edit', compact('penerbit'));
    }

    public function update(PenerbitRequest $request, Penerbit $penerbit)
    {
        $penerbit->update($request->all());
        return redirect()->route('penerbit.index')->with('success','Data berhasil diupdate');
    }

    public function destroy(Penerbit $penerbit)
    {
        $penerbit->delete();
        return redirect()->route('penerbit.index')->with('success','Data berhasil dihapus');
    }
}
