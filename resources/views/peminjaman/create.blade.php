@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Peminjaman Baru</h1>

    <div class="card shadow">
        <div class="card-body">

            <form action="{{ route('peminjaman.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Anggota</label>
                    <select name="id_anggota" class="form-control">
                        <option value="">-- Pilih Anggota --</option>
                        @foreach($anggota as $a)
                        <option value="{{ $a->id }}">{{ $a->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Tanggal Pinjam</label>
                    <input type="date" name="tgl_pinjam" class="form-control">
                </div>

                <div class="form-group">
                    <label>Tanggal Jatuh Tempo</label>
                    <input type="date" name="tgl_jatuh_tempo" class="form-control">
                </div>

                <button class="btn btn-success">
                    <i class="fas fa-save"></i> Simpan
                </button>

            </form>

        </div>
    </div>

</div>
@endsection
