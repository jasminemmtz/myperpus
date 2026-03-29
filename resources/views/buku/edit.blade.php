@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Edit Buku</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Edit Buku</h6>
        </div>
        <div class="card-body">

            <form action="{{ route('buku.update', $buku) }}" method="POST" id="form-update" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="font-weight-bold">Judul Buku</label>
                    <input type="text"
                           name="judul"
                           class="form-control @error('judul') is-invalid @enderror"
                           value="{{ old('judul', $buku->judul) }}">
                    @error('judul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="font-weight-bold">Penulis</label>
                    <input type="text"
                           name="penulis"
                           class="form-control @error('penulis') is-invalid @enderror"
                           value="{{ old('penulis', $buku->penulis) }}">
                    @error('penulis')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="font-weight-bold">Penerbit</label>
                    <select name="id_penerbit" class="form-control @error('id_penerbit') is-invalid @enderror">
                        <option value="">-- Pilih Penerbit --</option>
                        @foreach($penerbit as $p)
                        <option value="{{ $p->id }}" {{ old('id_penerbit', $buku->id_penerbit)==$p->id ? 'selected' : '' }}>
                            {{ $p->nama_penerbit }}
                        </option>
                        @endforeach
                    </select>
                    @error('id_penerbit')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label class="font-weight-bold">Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" class="form-control @error('tahun_terbit') is-invalid @enderror" 
                        value="{{ old('tahun_terbit', $buku->tahun_terbit ?? '') }}" min="1900" max="{{ date('Y') }}">
                    @error('tahun_terbit')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="font-weight-bold">Kategori</label>
                    <select name="id_kategori" class="form-control @error('id_kategori') is-invalid @enderror">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategori as $k)
                        <option value="{{ $k->id }}" {{ old('id_kategori', $buku->id_kategori)==$k->id ? 'selected' : '' }}>
                            {{ $k->nama_kategori }}
                        </option>
                        @endforeach
                    </select>
                    @error('id_kategori')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="font-weight-bold">Jenis</label>
                    <select name="id_jenis" class="form-control @error('id_jenis') is-invalid @enderror">
                        <option value="">-- Pilih Jenis --</option>
                        @foreach($jenis as $j)
                        <option value="{{ $j->id }}" {{ old('id_jenis', $buku->id_jenis)==$j->id ? 'selected' : '' }}>
                            {{ $j->nama_jenis }}
                        </option>
                        @endforeach
                    </select>
                    @error('id_jenis')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="font-weight-bold">Stok</label>
                    <input type="number"
                           name="stok"
                           class="form-control @error('stok') is-invalid @enderror"
                           value="{{ old('stok', $buku->stok) }}">
                    @error('stok')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label class="font-weight-bold">Cover Buku</label>

                    @if($buku->gambar)
                        <div class="mb-2">
                            <img src="{{ asset('storage/'.$buku->gambar) }}"
                                width="120"
                                class="img-thumbnail">
                        </div>
                    @endif

                    <input type="file"
                        name="gambar"
                        class="form-control @error('gambar') is-invalid @enderror"
                        accept="image/*">

                    <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar</small>

                    @error('gambar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>


                <div class="d-flex justify-content-end">
                    <a href="{{ route('buku.index') }}" class="btn btn-secondary mr-2">
                        <i class="fas fa-arrow-left"></i> Batal
                    </a>
                    <button type="button" id="btn-update" class="btn btn-warning">
                        <i class="fas fa-save"></i> Update
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection

@push('after-scripts')
<script>
document.getElementById('btn-update').addEventListener('click', function () {
    Swal.fire({
        title: 'Simpan perubahan?',
        text: 'Data buku akan diperbarui',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, update',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('form-update').submit();
        }
    });
});
</script>
@endpush
