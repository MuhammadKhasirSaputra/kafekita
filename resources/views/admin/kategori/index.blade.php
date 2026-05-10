@extends('layouts.admin')
@section('title', 'Manajemen Kategori')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- FORM TAMBAH --}}
    <div class="bg-white rounded-2xl shadow-sm p-6">
        <h2 class="font-semibold text-stone-800 mb-4">Tambah Kategori</h2>
        <form method="POST" action="{{ route('admin.kategori.store') }}">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-stone-700 mb-1">Nama Kategori</label>
                <input type="text" name="nama" value="{{ old('nama') }}"
                       class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400"
                       placeholder="Contoh: Kopi Panas">
                @error('nama')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-stone-700 mb-1">Deskripsi</label>
                <textarea name="deskripsi" rows="3"
                          class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400"
                          placeholder="Deskripsi kategori...">{{ old('deskripsi') }}</textarea>
            </div>
            <button type="submit"
                    class="w-full bg-amber-500 hover:bg-amber-600 text-stone-900 font-semibold py-2 rounded-lg transition text-sm">
                + Tambah Kategori
            </button>
        </form>
    </div>

    {{-- TABEL --}}
    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm p-6">
        <h2 class="font-semibold text-stone-800 mb-4">Daftar Kategori</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-stone-50 text-stone-600">
                        <th class="px-4 py-3 text-left rounded-l-lg">No</th>
                        <th class="px-4 py-3 text-left">Nama</th>
                        <th class="px-4 py-3 text-left">Deskripsi</th>
                        <th class="px-4 py-3 text-center">Jumlah Menu</th>
                        <th class="px-4 py-3 text-center rounded-r-lg">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($kategoris as $kategori)
                    <tr class="hover:bg-amber-50 transition">
                        <td class="px-4 py-3 text-stone-500">{{ $loop->iteration }}</td>
                        <td class="px-4 py-3 font-medium">{{ $kategori->nama }}</td>
                        <td class="px-4 py-3 text-stone-500">{{ $kategori->deskripsi ?? '-' }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="bg-amber-100 text-amber-700 px-2 py-0.5 rounded-full text-xs font-semibold">
                                {{ $kategori->menus_count }} menu
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex gap-2 justify-center">
                                {{-- Edit Button --}}
                                <button onclick="openEdit({{ $kategori->id }}, '{{ $kategori->nama }}', '{{ $kategori->deskripsi }}')"
                                        class="bg-blue-100 hover:bg-blue-200 text-blue-700 px-3 py-1 rounded-lg text-xs font-medium transition">
                                    Edit
                                </button>
                                {{-- Delete --}}
                                <form method="POST" action="{{ route('admin.kategori.destroy', $kategori) }}"
                                      onsubmit="return confirm('Hapus kategori ini?')">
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
                        <td colspan="5" class="px-4 py-8 text-center text-stone-400">Belum ada kategori</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $kategoris->links() }}</div>
    </div>
</div>

{{-- MODAL EDIT --}}
<div id="editModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center">
    <div class="bg-white rounded-2xl shadow-xl p-6 w-full max-w-md mx-4">
        <h3 class="font-semibold text-stone-800 mb-4">Edit Kategori</h3>
        <form method="POST" id="editForm">
            @csrf @method('PUT')
            <div class="mb-4">
                <label class="block text-sm font-medium text-stone-700 mb-1">Nama Kategori</label>
                <input type="text" name="nama" id="editNama"
                       class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-stone-700 mb-1">Deskripsi</label>
                <textarea name="deskripsi" id="editDeskripsi" rows="3"
                          class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400"></textarea>
            </div>
            <div class="flex gap-3">
                <button type="submit"
                        class="flex-1 bg-amber-500 hover:bg-amber-600 text-stone-900 font-semibold py-2 rounded-lg transition text-sm">
                    Simpan
                </button>
                <button type="button" onclick="closeEdit()"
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
function openEdit(id, nama, deskripsi) {
    document.getElementById('editForm').action = '/admin/kategori/' + id;
    document.getElementById('editNama').value = nama;
    document.getElementById('editDeskripsi').value = deskripsi ?? '';
    document.getElementById('editModal').classList.remove('hidden');
}
function closeEdit() {
    document.getElementById('editModal').classList.add('hidden');
}
</script>
@endpush