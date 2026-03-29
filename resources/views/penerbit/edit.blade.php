@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Edit Penerbit</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Edit Penerbit</h6>
        </div>
        <div class="card-body">

            <form action="{{ route('penerbit.update', $penerbit) }}" method="POST" id="form-update">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="font-weight-bold">Nama Penerbit</label>
                    <input type="text"
                           name="nama_penerbit"
                           class="form-control @error('nama_penerbit') is-invalid @enderror"
                           value="{{ old('nama_penerbit', $penerbit->nama_penerbit) }}">
                    @error('nama_penerbit')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('penerbit.index') }}" class="btn btn-secondary mr-2">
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
document.getElementById('btn-update').addEventListener('click', function () {
    Swal.fire({
        title: 'Simpan perubahan?',
        text: 'Data penerbit akan diperbarui',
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
