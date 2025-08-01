@extends('layouts.appCafe')

@section('main')
<h2 class="text-4xl font-bold mb-8 text-gray-800">Laporan</h2>

<!-- Filter -->
<section class="mb-8">
    <form method="GET">
        <label for="filter" class="text-xl text-gray-700">Filter Laporan:</label>
        <select name="filter" id="filter" onchange="this.form.submit()" class="border px-4 py-2 rounded">
            <option value="harian" {{ $filter == 'harian' ? 'selected' : '' }}>Harian</option>
            <option value="mingguan" {{ $filter == 'mingguan' ? 'selected' : '' }}>Mingguan</option>
            <option value="bulanan" {{ $filter == 'bulanan' ? 'selected' : '' }}>Bulanan</option>
        </select>
    </form>
</section>

<!-- Grafik -->
<section class="mb-8">
    <canvas id="laporanChart" height="100"></canvas>
</section>

<!-- Tabel -->
<section>
    <h2 class="text-2xl font-semibold mb-4 text-gray-700">Data Pesanan Berdasarkan Filter</h2>
    <div class="overflow-x-auto bg-white rounded-xl shadow-md">
        <table class="min-w-full">
            <thead class="bg-gray-200">
                <tr>
                    <th class="py-3 px-4 text-left">Tanggal</th>
                    <th class="py-3 px-4 text-left">Jumlah Pesanan</th>
                    <th class="py-3 px-4 text-left">Total Penghasilan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $item)
                    <tr>
                        <td class="py-2 px-4">
                            @if ($filter === 'harian')
                            {{ \Carbon\Carbon::parse($item->label)->translatedFormat('d F Y') }}
                            @elseif ($filter === 'mingguan') 
                            Minggu ke  {{ substr($item->label, -2) }} - {{ substr($item->label, 0, 4) }}
                            @else
                            {{ \Carbon\Carbon::createFromFormat('Y-m', $item->label)->translatedFormat('F Y') }}
                            @endif
                        </td>
                        <td class="py-2 px-4">{{ $item->jumlah_pesanan }}</td>
                        <td class="py-2 px-4">Rp{{ number_format($item->total_penghasilan, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center py-4 text-gray-500">Tidak ada data</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection

{{-- BAGIAN SCRIPT AMAN TANPA ERROR --}}
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const labels = JSON.parse('@json($data->pluck("label"))');
    const jumlah = JSON.parse('@json($data->pluck("jumlah_pesanan"))');
    const penghasilan = JSON.parse('@json($data->pluck("total_penghasilan"))');

    const ctx = document.getElementById('laporanChart');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Jumlah Pesanan',
                    backgroundColor: '#3b82f6',
                    data: jumlah,
                },
                {
                    label: 'Total Penghasilan',
                    backgroundColor: '#10b981',
                    data: penghasilan,
                }
            ]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'top' } },
            scales: { y: { beginAtZero: true } }
        }
    });
</script>
@endpush
