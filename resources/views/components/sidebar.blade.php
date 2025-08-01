<!-- Sidebar -->
<aside class="w-64 bg-white shadow-md min-h-screen">
    <div class="p-6">
        @php
            use App\Models\PengaturanModel;
            $namaAplikasi = PengaturanModel::first()->nama_aplikasi ?? 'Manajemen Kafe';
        @endphp
        <h1 class="text-2xl font-bold text-blue-600">☕{{ $namaAplikasi }}</h1>
    </div>
    <nav class="mt-4 space-y-1 px-4">
        <a href="{{ route('dashboard.index') }}"
           class="block py-2 px-3 rounded hover:bg-blue-100 {{ Route::is('dashboard.index') ? 'bg-blue-100 font-semibold text-blue-700' : '' }}">
            Dashboard
        </a>
        <a href="{{ route('pesanan.index') }}"
           class="block py-2 px-3 rounded hover:bg-blue-100 {{ Route::is('pesanan.index') ? 'bg-blue-100 font-semibold text-blue-700' : '' }}">
            Pesanan
        </a>
        <a href="{{ route('menu.index') }}"
           class="block py-2 px-3 rounded hover:bg-blue-100 {{ Route::is('menu.index') ? 'bg-blue-100 font-semibold text-blue-700' : '' }}">
            Menu
        </a>
        <a href="{{ route('karyawan.index') }}"
           class="block py-2 px-3 rounded hover:bg-blue-100 {{ Route::is('karyawan.index') ? 'bg-blue-100 font-semibold text-blue-700' : '' }}">
            Karyawan
        </a>
        <a href="{{ route('laporan.index') }}"
           class="block py-2 px-3 rounded hover:bg-blue-100 {{ Route::is('laporan.index') ? 'bg-blue-100 font-semibold text-blue-700' : '' }}">
            Laporan
        </a>
        <a href="{{ route('pengaturan.index') }}"
           class="block py-2 px-3 rounded hover:bg-blue-100 {{ Route::is('pengaturan.index') ? 'bg-blue-100 font-semibold text-blue-700' : '' }}">
            Pengaturan
        </a>
    </nav>
</aside>
