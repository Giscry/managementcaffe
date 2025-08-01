@extends('layouts.appCafe')

@section('main')
<main class="flex-1 p-8">
  <h2 class="text-4xl font-bold mb-8 text-gray-800">Daftar Karyawan</h2>

  @if (session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
      {{ session('success') }}
    </div>
  @endif

  <!-- Tombol Tambah Karyawan -->
  <section class="mb-6">
    <button id="tambahKaryawanBtn" class="bg-blue-600 text-white px-6 py-2 rounded-md">Tambah Karyawan</button>
  </section>

  <!-- Tabel Karyawan -->
  <section>
    <div class="overflow-x-auto bg-white rounded-xl shadow-md">
      <table class="min-w-full">
        <thead class="bg-gray-200">
          <tr>
            <th class="py-3 px-4 text-left">Foto</th>
            <th class="py-3 px-4 text-left">Nama</th>
            <th class="py-3 px-4 text-left">Jenis Kelamin</th>
            <th class="py-3 px-4 text-left">Alamat</th>
            <th class="py-3 px-4 text-left">No HP</th>
            <th class="py-3 px-4 text-left">Jabatan</th>
            <th class="py-3 px-4 text-left">Gaji</th>
            <th class="py-3 px-4 text-left">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($data as $dat)
          <tr>
            <td class="py-3 px-4 text-left">
              <img width="80" src="{{ asset('images/' . $dat->foto) }}" alt="Foto">
            </td>
            <td class="py-3 px-4 text-left">{{ $dat->nama }}</td>
            <td class="py-3 px-4 text-left">{{ $dat->jenis_kelamin }}</td>
            <td class="py-3 px-4 text-left">{{ $dat->alamat }}</td>
            <td class="py-3 px-4 text-left">{{ $dat->no_hp }}</td>
            <td class="py-3 px-4 text-left">{{ $dat->jabatan }}</td>
            <td class="py-3 px-4 text-left">Rp {{ number_format($dat->gaji, 0, ',', '.') }}</td>
            <td class="py-3 px-4 text-left">
              <form action="{{ route('karyawan.destroy', $dat->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                @csrf
                @method('DELETE')
                <a href="{{ route('karyawan.show', $dat->id) }}" class="bg-gray-600 text-white px-3 py-1 rounded">View</a>
                <a href="{{ route('karyawan.edit', $dat->id) }}" class="bg-blue-600 text-white px-3 py-1 rounded">Edit</a>
                <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded">Delete</button>
              </form>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>

  <!-- Modal Tambah Karyawan -->
  <div id="modalKaryawan" class="fixed inset-0 bg-black bg-opacity-50 hidden justify-center items-center z-50">
    <div class="bg-white p-6 rounded-xl w-96 shadow-xl">
      <h2 class="text-xl font-bold mb-4 text-gray-700">Form Tambah Karyawan</h2>
      <form method="POST" action="{{ route('karyawan.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="mb-4">
          <label class="block text-gray-600 mb-1">Foto</label>
          <input type="file" name="foto" accept="image/*" class="w-full border px-3 py-2 rounded" required />
        </div>
        <div class="mb-4">
          <label class="block text-gray-600 mb-1">Nama</label>
          <input type="text" name="nama" class="w-full border px-3 py-2 rounded" required />
        </div>
        <div class="mb-4">
          <label class="block text-gray-600 mb-1">Jenis Kelamin</label>
          <select name="jenis_kelamin" class="w-full border px-3 py-2 rounded" required>
            <option value="">-- Pilih --</option>
            <option value="L">Laki-laki</option>
            <option value="P">Perempuan</option>
          </select>
        </div>
        <div class="mb-4">
          <label class="block text-gray-600 mb-1">Alamat</label>
          <textarea name="alamat" class="w-full border px-3 py-2 rounded" required></textarea>
        </div>
        <div class="mb-4">
          <label class="block text-gray-600 mb-1">No HP</label>
          <input type="text" name="no_hp" class="w-full border px-3 py-2 rounded" required />
        </div>
        <div class="mb-4">
          <label class="block text-gray-600 mb-1">Jabatan</label>
          <input type="text" name="jabatan" class="w-full border px-3 py-2 rounded" required />
        </div>
        <div class="mb-4">
          <label class="block text-gray-600 mb-1">Gaji</label>
          <input type="number" name="gaji" class="w-full border px-3 py-2 rounded" required />
        </div>
        <div class="flex justify-end gap-2">
          <button type="button" id="cancelBtn" class="bg-gray-300 px-4 py-2 rounded">Batal</button>
          <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</main>

<script>
  const modalKaryawan = document.getElementById('modalKaryawan');
  document.getElementById('tambahKaryawanBtn').onclick = () => {
    modalKaryawan.classList.remove('hidden');
    modalKaryawan.classList.add('flex');
  };
  document.getElementById('cancelBtn').onclick = () => {
    modalKaryawan.classList.add('hidden');
    modalKaryawan.classList.remove('flex');
  };
</script>
@endsection