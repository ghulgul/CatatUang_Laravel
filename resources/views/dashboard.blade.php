@extends('layout')

@section('content')
<h2>Dashboard</h2>

<div class="m-2">
    <h4 class="mt-5">Bulan ini</h4>
    <canvas id="laporanChart" height="100"></canvas>
</div>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const chartData = @json($chartData);
    const labels = Object.keys(chartData);
    const dataMasuk = Object.values(chartData).map(item => item.masuk);
    const dataKeluar = Object.values(chartData).map(item => item.keluar);

    const ctx = document.getElementById('laporanChart');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Pemasukan',
                    data: dataMasuk,
                    backgroundColor: 'rgba(75, 192, 192, 0.6)'
                },
                {
                    label: 'Pengeluaran',
                    data: dataKeluar,
                    backgroundColor: 'rgba(255, 99, 132, 0.6)'
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                },
                title: {
                    display: true,
                    text: 'Laporan Keuangan Bulan Ini'
                }
            }
        }
    });
</script>
@endsection
