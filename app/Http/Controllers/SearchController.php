<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SearchController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $q = $request->q;
        $context = $request->context;

        return match ($context) {
            'users'      => redirect()->route('users.index', ['q' => $q]),
            'anggota'    => redirect()->route('anggota.index', ['q' => $q]),
            'buku'       => redirect()->route('buku.index', ['q' => $q]),
            'penerbit'   => redirect()->route('penerbit.index', ['q' => $q]),
            'kategori'   => redirect()->route('kategori.index', ['q' => $q]),
            'jenis'      => redirect()->route('jenis.index', ['q' => $q]),
            'peminjaman' => redirect()->route('peminjaman.index', ['q' => $q]),
            default      => redirect()->route('dashboard'),
        };
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
