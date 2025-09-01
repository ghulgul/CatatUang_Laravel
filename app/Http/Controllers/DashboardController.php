<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
{
    $bulan = now()->format('Y-m');
    $start = Carbon::parse($bulan . '-01')->startOfMonth();
    $end = Carbon::parse($bulan . '-01')->endOfMonth();

    $transaksis = Transaksi::whereBetween('tanggal', [$start, $end])->get();
    $masuk = $transaksis->where('kategori', 'MASUK')->sum('nominal');
    $keluar = $transaksis->where('kategori', 'KELUAR')->sum('nominal');
    
    // Data untuk chart harian
    $chartData = $transaksis->groupBy('tanggal')->map(function ($row) {
        return [
            'masuk' => $row->where('kategori', 'MASUK')->sum('nominal'),
            'keluar' => $row->where('kategori', 'KELUAR')->sum('nominal')
        ];
    });

    return view('dashboard', compact('masuk', 'keluar', 'chartData'));
}

}
