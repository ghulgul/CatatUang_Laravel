@extends('layout')

@section('content')
<h2>History Bulanan</h2>

<form method="GET" action="{{ route('history') }}" class="mb-3">
    <label for="bulan">Pilih Bulan:</label>
    <input type="month" id="bulan" name="bulan" value="{{ $bulan }}" class="form-control" onchange="this.form.action='/history/' + this.value; this.form.submit();">
</form>

<div class="mb-3">
    <strong>Bulan:</strong> {{ \Carbon\Carbon::parse($bulan)->translatedFormat('F Y') }}<br>

    <strong>Pemasukan:</strong> 
    <span class="text-success">Rp {{ number_format($masuk, 0, ',', '.') }}</span><br>

    <strong>Pengeluaran:</strong> 
    <span class="text-danger">Rp {{ number_format($keluar, 0, ',', '.') }}</span><br>

    <strong>Saldo Bulan Ini:</strong> 
    <span class="{{ $saldo >= 0 ? 'text-success' : 'text-danger' }}">
        Rp {{ number_format($saldo, 0, ',', '.') }}
    </span>
</div>

<table class="table table-bordered">
    <thead>
        <tr><th>Judul</th><th>Nominal</th><th>Kategori</th><th>Tanggal</th></tr>
    </thead>
    <tbody>
        @forelse ($transaksis as $t)
        <tr>
            <td>{{ $t->judul }}</td>
            <td>Rp {{ number_format($t->nominal, 0, ',', '.') }}</td>
            <td>{{ $t->kategori }}</td>
            <td>{{ $t->tanggal }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="4" class="text-center">Tidak ada transaksi bulan ini.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
