@extends('layout')

@section('content')
<h2>Edit Transaksi</h2>
<form method="POST" action="{{ route('transaksi.update', $transaksi->id) }}">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Judul</label>
        <input type="text" name="judul" class="form-control" value="{{ $transaksi->judul }}" required>
    </div>

    <div class="mb-3">
        <label>Nominal</label>
        <input type="number" name="nominal" class="form-control" value="{{ $transaksi->nominal }}" required>
    </div>

    <div class="mb-3">
        <label>Kategori</label>
        <select name="kategori" class="form-control" required>
            <option value="MASUK" {{ $transaksi->kategori == 'MASUK' ? 'selected' : '' }}>Pemasukan</option>
            <option value="KELUAR" {{ $transaksi->kategori == 'KELUAR' ? 'selected' : '' }}>Pengeluaran</option>
        </select>
    </div>

    <button type="submit" class="btn btn-success">Update</button>
    <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
