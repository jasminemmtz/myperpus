<form action="{{ route('perpanjangan.store') }}" method="POST" class="d-inline">
    @csrf
    <input type="hidden" name="id_peminjaman" value="{{ $peminjaman->id }}">
    <input type="hidden" name="tgl_jatuh_tempo" value="{{ 
        \Carbon\Carbon::parse($peminjaman->tgl_jatuh_tempo)->addDays(7)->toDateString() 
    }}">

    <button class="btn btn-info btn-sm">
        <i class="fas fa-clock"></i> Perpanjang
    </button>
</form>

