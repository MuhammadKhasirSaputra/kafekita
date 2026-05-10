@extends('layouts.admin')
@section('title', 'Manajemen Pengguna')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- FORM TAMBAH --}}
    <div class="bg-white rounded-2xl shadow-sm p-6">
        <h2 class="font-semibold text-stone-800 mb-4">Tambah Pengguna</h2>
        <form method="POST" action="{{ route('admin.user.store') }}">
            @csrf
            <div class="mb-3">
                <label class="block text-sm font-medium text-stone-700 mb-1">Nama</label>
                <input type="text" name="name" value="{{ old('name') }}"
                       class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
                @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium text-stone-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                       class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
                @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium text-stone-700 mb-1">Password</label>
                <input type="password" name="password"
                       class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
                @error('password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-stone-700 mb-1">Role</label>
                <select name="role" class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
                    <option value="kasir">Kasir</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <button type="submit"
                    class="w-full bg-amber-500 hover:bg-amber-600 text-stone-900 font-semibold py-2 rounded-lg transition text-sm">
                + Tambah Pengguna
            </button>
        </form>
    </div>

    {{-- TABEL --}}
    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm p-6">
        <h2 class="font-semibold text-stone-800 mb-4">Daftar Pengguna</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-stone-50 text-stone-600">
                        <th class="px-4 py-3 text-left rounded-l-lg">No</th>
                        <th class="px-4 py-3 text-left">Nama</th>
                        <th class="px-4 py-3 text-left">Email</th>
                        <th class="px-4 py-3 text-center">Role</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-center rounded-r-lg">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($users as $user)
                    <tr class="hover:bg-amber-50 transition">
                        <td class="px-4 py-3 text-stone-500">{{ $loop->iteration }}</td>
                        <td class="px-4 py-3 font-medium">{{ $user->name }}</td>
                        <td class="px-4 py-3 text-stone-500">{{ $user->email }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold
                                {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold
                                {{ $user->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex gap-2 justify-center">
                                <button onclick="openEditUser({{ $user->id }}, '{{ $user->name }}', '{{ $user->email }}', '{{ $user->role }}', {{ $user->is_active ? 1 : 0 }})"
                                        class="bg-blue-100 hover:bg-blue-200 text-blue-700 px-3 py-1 rounded-lg text-xs font-medium transition">
                                    Edit
                                </button>
                                @if($user->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.user.destroy', $user) }}"
                                      onsubmit="return confirm('Hapus pengguna ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                            class="bg-red-100 hover:bg-red-200 text-red-700 px-3 py-1 rounded-lg text-xs font-medium transition">
                                        Hapus
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-stone-400">Belum ada pengguna</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $users->links() }}</div>
    </div>
</div>

{{-- MODAL EDIT --}}
<div id="editUserModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center">
    <div class="bg-white rounded-2xl shadow-xl p-6 w-full max-w-md mx-4">
        <h3 class="font-semibold text-stone-800 mb-4">Edit Pengguna</h3>
        <form method="POST" id="editUserForm">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="block text-sm font-medium text-stone-700 mb-1">Nama</label>
                <input type="text" name="name" id="editUserName"
                       class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium text-stone-700 mb-1">Email</label>
                <input type="email" name="email" id="editUserEmail"
                       class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium text-stone-700 mb-1">Password Baru (kosongkan jika tidak diubah)</label>
                <input type="password" name="password"
                       class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium text-stone-700 mb-1">Role</label>
                <select name="role" id="editUserRole"
                        class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
                    <option value="kasir">Kasir</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div class="mb-4 flex items-center gap-2">
                <input type="checkbox" name="is_active" id="editUserActive" value="1" class="rounded">
                <label for="editUserActive" class="text-sm text-stone-700">Akun Aktif</label>
            </div>
            <div class="flex gap-3">
                <button type="submit"
                        class="flex-1 bg-amber-500 hover:bg-amber-600 text-stone-900 font-semibold py-2 rounded-lg transition text-sm">
                    Simpan
                </button>
                <button type="button" onclick="closeEditUser()"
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
function openEditUser(id, name, email, role, isActive) {
    document.getElementById('editUserForm').action = '/admin/user/' + id;
    document.getElementById('editUserName').value = name;
    document.getElementById('editUserEmail').value = email;
    document.getElementById('editUserRole').value = role;
    document.getElementById('editUserActive').checked = isActive === 1;
    document.getElementById('editUserModal').classList.remove('hidden');
}
function closeEditUser() {
    document.getElementById('editUserModal').classList.add('hidden');
}
</script>
@endpush