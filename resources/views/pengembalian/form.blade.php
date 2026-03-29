<form action="{{ route('pengembalian.store') }}" method="POST" class="d-inline">
    @csrf
    <input type="hidden" name="id_detail_peminjaman" value="{{ $detail->id }}">
    <input type="hidden" name="tgl_kembali" value="{{ date('Y-m-d') }}">

    <button class="btn btn-success btn-sm">
        <i class="fas fa-undo"></i> Kembalikan
    </button>
</form>
