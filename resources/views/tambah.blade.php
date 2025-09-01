@extends('layout')

@section('content')
<h2>Tambah Transaksi</h2>
<form method="POST" action="{{ route('store') }}">
    @csrf
    <div class="mb-3">
        <label>Judul</label>
        <input type="text" name="judul" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Nominal</label>
        <input type="number" name="nominal" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Kategori</label>
        <select name="kategori" class="form-control" required>
            <option value="MASUK">Pemasukan</option>
            <option value="KELUAR">Pengeluaran</option>
        </select>
    </div>
    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
