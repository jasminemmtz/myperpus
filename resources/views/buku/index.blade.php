@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <h1 class="h3 mb-2 text-gray-800">Daftar Buku</h1>
    <p class="mb-4">Manajemen data buku perpustakaan.</p>

    <a href="{{ route('buku.create') }}" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Tambah Buku
    </a>
    <a href="{{ route('buku.export.excel') }}" class="btn btn-success mb-3 ml-2">
        <i class="fas fa-file-excel"></i> Export to Excel
    </a>


    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Tabel Buku</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Cover</th>
                            <th>Penulis</th>
                            <th>Penerbit</th>
                            <th>Tahun Terbit</th>
                            <th>Kategori</th>
                            <th>Jenis</th>
                            <th>Stok</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($buku as $item)
                        <tr>
                            <td>{{ $item->judul }}</td>
                            <td class="text-center">
                                @if($item->gambar)
                                    <img src="{{ asset('storage/'.$item->gambar) }}"
                                        width="60"
                                        class="img-thumbnail">
                                @else
                                    <span>-</span>
                                @endif
                            </td>

                            <td>{{ $item->penulis }}</td>
                            <td>{{ $item->penerbit->nama_penerbit ?? '-' }}</td>
                            <td>{{ $item->tahun_terbit ?? '-' }}</td> 
                            <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                            <td>{{ $item->jenis->nama_jenis ?? '-' }}</td>
                            <td>{{ $item->stok }}</td>
                            <td>
                                <a href="{{ route('buku.edit', $item) }}"
                                   class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="{{ route('buku.destroy', $item) }}"
                                      method="POST"
                                      class="d-inline delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button"
                                            class="btn btn-danger btn-sm btn-delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center">Data buku belum ada</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-3">
                    {{ $buku->links() }}
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('after-scripts')
@if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: "{{ session('success') }}",
            timer: 2000,
            showConfirmButton: false
        });
    </script>
@endif

<script>
document.querySelectorAll('.btn-delete').forEach(button => {
    button.addEventListener('click', function () {
        const form = this.closest('form');

        Swal.fire({
            title: 'Yakin hapus?',
            text: 'Data buku akan dihapus!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});
</script>
@endpush
