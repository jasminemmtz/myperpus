@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Tambah Penerbit</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Tambah Penerbit</h6>
        </div>
        <div class="card-body">

            <form action="{{ route('penerbit.store') }}" method="POST" id="form-store">
                @csrf

                <div class="form-group">
                    <label class="font-weight-bold">Nama Penerbit</label>
                    <input type="text"
                           name="nama_penerbit"
                           class="form-control @error('nama_penerbit') is-invalid @enderror"
                           value="{{ old('nama_penerbit') }}">
                    @error('nama_penerbit')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('penerbit.index') }}" class="btn btn-secondary mr-2">
                        <i class="fas fa-arrow-left"></i> Batal
                    </a>
                    <button type="button" id="btn-store" class="btn btn-success">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                </div>

            </form>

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
document.getElementById('btn-store').addEventListener('click', function () {
    Swal.fire({
        title: 'Simpan data?',
        text: 'Data penerbit akan ditambahkan',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, simpan',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('form-store').submit();
        }
    });
});
</script>
@endpush
