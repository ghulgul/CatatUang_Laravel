@extends('layout')

@section('content')
<h2>Pencatatan</h2>
    <p><strong>Saldo:</strong> 
        <span class="{{ $saldo >= 0 ? 'text-success' : 'text-danger' }}">
            Rp {{ number_format($saldo, 0, ',', '.') }}
        </span>
    </p>
    <p>Pemasukan: Rp {{ number_format($masuk, 0, ',', '.') }} | Pengeluaran: Rp {{ number_format($keluar, 0, ',', '.') }}</p>
    <a href="{{ route('tambah') }}" class="btn btn-primary mb-3">Tambah Transaksi</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Judul</th>
                <th>Nominal</th>
                <th>Kategori</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transaksis as $t)
                <tr>
                    <td>{{ $t->judul }}</td>
                    <td>Rp {{ number_format($t->nominal, 0, ',', '.') }}</td>
                    <td>{{ $t->kategori }}</td>
                    <td>{{ $t->tanggal }}</td>
                    <td>
                        <a href="{{ route('transaksi.edit', $t->id) }}" class="btn btn-warning btn-sm">Update</a>
                        
                        <!-- Tombol Delete -->
                        <form action="{{ route('transaksi.destroy', $t->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus transaksi ini?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
