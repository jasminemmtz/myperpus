@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <h1 class="h3 mb-3 text-gray-800">Detail Peminjaman</h1>

    <div class="card shadow mb-4">
        <div class="card-body">
            <p><b>Anggota:</b> {{ $peminjaman->anggota->nama }}</p>
            <p><b>Tgl Pinjam:</b> {{ $peminjaman->tgl_pinjam }}</p>
            <p><b>Jatuh Tempo:</b> {{ $peminjaman->tgl_jatuh_tempo }}</p>
            <p><b>Status:</b> {{ $peminjaman->status }}</p>
        </div>
    </div>

    {{-- form tambah buku --}}
    <div class="card shadow mb-3">
        <div class="card-body">
            <h5>Tambah Buku</h5>

            <form action="{{ route('detail-peminjaman.store') }}" method="POST">
                @csrf

                <input type="hidden" name="id_peminjaman" value="{{ $peminjaman->id }}">

                <div class="form-row">
                    <div class="col-md-6">
                        <select name="id_buku" class="form-control" required>
                            <option value="">-- Pilih Buku --</option>
                            @foreach(\App\Models\Buku::where('stok','>',0)->get() as $b)
                                <option value="{{ $b->id }}">
                                    {{ $b->judul }} (stok: {{ $b->stok }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <input type="number" name="jumlah" class="form-control"
                            min="1" placeholder="Jumlah" required>
                    </div>

                    <div class="col-md-3">
                        <button class="btn btn-success">
                            <i class="fas fa-plus"></i> Tambah
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>


    {{-- daftar buku --}}
    <div class="card shadow">
        <div class="card-body">
            <h5>Daftar Buku</h5>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Buku</th>
                        <th>Jumlah</th>
                        <th>Denda</th>
                        <th width="220">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($peminjaman->detailPeminjaman as $d)
                    <tr>
                        <td>{{ $d->buku->judul }}</td>
                        <td>{{ $d->jumlah }}</td>

                        {{-- Denda --}}
                        <td>
                            @if($d->pengembalian)
                                Rp {{ number_format($d->pengembalian->denda) }}
                            @else
                                -
                            @endif
                        </td>

                        {{-- Aksi --}}
                        <td>
                            {{-- JIKA BUKU BELUM DIKEMBALIKAN --}}
                            @if(!$d->pengembalian)

                                {{-- tombol kembalikan --}}
                                @include('pengembalian.form', ['detail' => $d])

                                <!-- {{-- tombol perpanjang (sekali per peminjaman) --}}
                                @if($peminjaman->status == 'dipinjam')
                                    @include('perpanjangan.form', ['peminjaman' => $peminjaman])
                                @endif -->

                            {{-- JIKA SUDAH DIKEMBALIKAN --}}
                            @else
                                <span class="badge badge-success">
                                    Dikembalikan
                                </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>


</div>
@endsection
