@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <h1 class="h3 mb-3 text-gray-800">Data Peminjaman</h1>

    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Peminjaman Baru
    </a>
    <a href="{{ route('peminjaman.export.excel') }}" class="btn btn-success mb-3 ml-2">
        <i class="fas fa-file-excel"></i> Export to Excel
    </a>


    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Anggota</th>
                            <th>Tgl Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Status</th>
                            <th>Perpanjangan</th>
                            <th width="180">Aksi</th>
                        </tr>
                    </thead>

                <tbody>
                        @forelse($peminjaman as $p)
                        <tr>
                            <td>{{ $p->anggota->nama }}</td>
                            <td>{{ $p->tgl_pinjam }}</td>
                            <td>{{ $p->tgl_jatuh_tempo }}</td>

                            <td>
                                <span class="badge badge-{{ $p->status=='dipinjam'?'warning':'success' }}">
                                    {{ $p->status }}
                                </span>
                            </td>

                            {{-- kolom perpanjangan --}}
                            <td>
                                <span class="badge badge-info">
                                    {{ $p->jumlah_perpanjangan }}/2
                                </span>
                            </td>

                            {{-- kolom aksi --}}
                            <td>
                                <div class="d-flex align-items-center gap-1">
                                    <a href="{{ route('peminjaman.show',$p) }}"
                                    class="btn btn-warning btn-sm mr-2">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    {{-- tombol perpanjang (maks 2x) --}}
                                    @if(
                                        $p->status == 'dipinjam'
                                        && $p->jumlah_perpanjangan < 2
                                    )
                                        @include('perpanjangan.form', ['peminjaman' => $p])
                                    @endif
                                </div>
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">Belum ada data</td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
            

            {{ $peminjaman->links() }}
        </div>
    </div>

</div>
@endsection
