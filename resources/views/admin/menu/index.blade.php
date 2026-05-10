@extends('layouts.admin')
@section('title', 'Manajemen Menu')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- FORM TAMBAH --}}
    <div class="bg-white rounded-2xl shadow-sm p-6">
        <h2 class="font-semibold text-stone-800 mb-4">Tambah Menu</h2>
        <form method="POST" action="{{ route('admin.menu.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="block text-sm font-medium text-stone-700 mb-1">Nama Menu</label>
                <input type="text" name="nama" value="{{ old('nama') }}"
                       class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400"
                       placeholder="Contoh: Cappuccino">
                @error('nama')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium text-stone-700 mb-1">Kategori</label>
                <select name="kategori_id" class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategoris as $k)
                    <option value="{{ $k->id }}" {{ old('kategori_id') == $k->id ? 'selected' : '' }}>
                        {{ $k->nama }}
                    </option>
                    @endforeach
                </select>
                @error('kategori_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium text-stone-700 mb-1">Harga (Rp)</label>
                <input type="number" name="harga" value="{{ old('harga') }}"
                       class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400"
                       placeholder="25000">
                @error('harga')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium text-stone-700 mb-1">Deskripsi</label>
                <textarea name="deskripsi" rows="3"
                          class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400"
                          placeholder="Deskripsi menu...">{{ old('deskripsi') }}</textarea>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium text-stone-700 mb-1">Gambar</label>
                <input type="file" name="gambar" accept="image/*"
                       class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
                @error('gambar')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="mb-4 flex items-center gap-2">
                <input type="checkbox" name="tersedia" id="tersedia" value="1" checked class="rounded">
                <label for="tersedia" class="text-sm text-stone-700">Tersedia</label>
            </div>
            <button type="submit"
                    class="w-full bg-amber-500 hover:bg-amber-600 text-stone-900 font-semibold py-2 rounded-lg transition text-sm">
                + Tambah Menu
            </button>
        </form>
    </div>

    {{-- TABEL --}}
    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm p-6">
        <h2 class="font-semibold text-stone-800 mb-4">Daftar Menu</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-stone-50 text-stone-600">
                        <th class="px-4 py-3 text-left rounded-l-lg">Gambar</th>
                        <th class="px-4 py-3 text-left">Nama</th>
                        <th class="px-4 py-3 text-left">Kategori</th>
                        <th class="px-4 py-3 text-right">Harga</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-center rounded-r-lg">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($menus as $menu)
                    <tr class="hover:bg-amber-50 transition">
                        <td class="px-4 py-3">
                            <div class="w-12 h-12 rounded-lg overflow-hidden bg-amber-100 flex items-center justify-center">
                                @if($menu->gambar)
                                    <img src="{{ Storage::url($menu->gambar) }}" class="w-full h-full object-cover">
                                @else
                                    <span class="text-xl">☕</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-3 font-medium">{{ $menu->nama }}</td>
                        <td class="px-4 py-3 text-stone-500">{{ $menu->kategori->nama }}</td>
                        <td class="px-4 py-3 text-right font-semibold text-amber-600">
                            Rp {{ number_format($menu->harga, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold
                                {{ $menu->tersedia ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $menu->tersedia ? 'Tersedia' : 'Habis' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex gap-2 justify-center">
                                <button onclick="openEditMenu(
                                    {{ $menu->id }},
                                    '{{ addslashes($menu->nama) }}',
                                    {{ $menu->kategori_id }},
                                    {{ $menu->harga }},
                                    '{{ addslashes($menu->deskripsi) }}',
                                    {{ $menu->tersedia ? 1 : 0 }})"
                                        class="bg-blue-100 hover:bg-blue-200 text-blue-700 px-3 py-1 rounded-lg text-xs font-medium transition">
                                    Edit
                                </button>
                                <form method="POST" action="{{ route('admin.menu.destroy', $menu) }}"
                                      onsubmit="return confirm('Hapus menu ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                            class="bg-red-100 hover:bg-red-200 text-red-700 px-3 py-1 rounded-lg text-xs font-medium transition">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-stone-400">Belum ada menu</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $menus->links() }}</div>
    </div>
</div>

{{-- MODAL EDIT --}}
<div id="editMenuModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center">
    <div class="bg-white rounded-2xl shadow-xl p-6 w-full max-w-md mx-4 max-h-screen overflow-y-auto">
        <h3 class="font-semibold text-stone-800 mb-4">Edit Menu</h3>
        <form method="POST" id="editMenuForm" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="block text-sm font-medium text-stone-700 mb-1">Nama Menu</label>
                <input type="text" name="nama" id="editMenuNama"
                       class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium text-stone-700 mb-1">Kategori</label>
                <select name="kategori_id" id="editMenuKategori"
                        class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
                    @foreach($kategoris as $k)
                    <option value="{{ $k->id }}">{{ $k->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium text-stone-700 mb-1">Harga (Rp)</label>
                <input type="number" name="harga" id="editMenuHarga"
                       class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium text-stone-700 mb-1">Deskripsi</label>
                <textarea name="deskripsi" id="editMenuDeskripsi" rows="3"
                          class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400"></textarea>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium text-stone-700 mb-1">Gambar Baru (opsional)</label>
                <input type="file" name="gambar" accept="image/*"
                       class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div class="mb-4 flex items-center gap-2">
                <input type="checkbox" name="tersedia" id="editMenuTersedia" value="1" class="rounded">
                <label for="editMenuTersedia" class="text-sm text-stone-700">Tersedia</label>
            </div>
            <div class="flex gap-3">
                <button type="submit"
                        class="flex-1 bg-amber-500 hover:bg-amber-600 text-stone-900 font-semibold py-2 rounded-lg transition text-sm">
                    Simpan
                </button>
                <button type="button" onclick="closeEditMenu()"
                        class="flex-1 bg-stone-100 hover:bg-stone-200 text-stone-700 font-semibold py-2 rounded-lg transition text-sm">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openEditMenu(id, nama, kategoriId, harga, deskripsi, tersedia) {
    document.getElementById('editMenuForm').action = '/admin/menu/' + id;
    document.getElementById('editMenuNama').value = nama;
    document.getElementById('editMenuKategori').value = kategoriId;
    document.getElementById('editMenuHarga').value = harga;
    document.getElementById('editMenuDeskripsi').value = deskripsi;
    document.getElementById('editMenuTersedia').checked = tersedia === 1;
    document.getElementById('editMenuModal').classList.remove('hidden');
}
function closeEditMenu() {
    document.getElementById('editMenuModal').classList.add('hidden');
}
</script>
@endpush