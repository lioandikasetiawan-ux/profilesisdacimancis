@extends('admin.dashboard.main')

@section('content')
    <div class="ml-10 px-6 py-8 max-w-7xl mx-auto min-h-screen">
        {{-- Header --}}
        <div
            class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Manajemen User</h1>
                <p class="text-gray-500 mt-1">Kelola akses dan keamanan personil organisasi Anda.</p>
            </div>
        </div>

        <div class="grid lg:grid-cols-3 gap-8">
            {{-- Daftar User --}}
            <div class="lg:col-span-2 space-y-8">
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-50 bg-gray-50/50 flex items-center justify-between">
                        <h2 class="font-bold text-gray-800">Daftar User Aktif</h2>
                        <span
                            class="bg-blue-100 text-blue-700 text-xs font-bold px-3 py-1 rounded-full">{{ $users->count() }}
                            Total User</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-gray-500">
                            <thead class="text-xs text-gray-400 uppercase bg-gray-50/80">
                                <tr>
                                    <th class="px-6 py-4 font-semibold">User</th>
                                    <th class="px-6 py-4 font-semibold text-center">Role</th>
                                    <th class="px-6 py-4 font-semibold text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @forelse($users as $user)
                                    <tr class="hover:bg-blue-50/30 transition duration-200">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-10 h-10 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold text-xs shadow-inner uppercase">
                                                    {{ substr($user->name, 0, 2) }}
                                                </div>
                                                <div>
                                                    <div class="font-bold text-gray-800">{{ $user->name }}</div>
                                                    <div class="text-xs text-gray-400">{{ $user->username }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            {{-- Label Role sesuai Database --}}
                                            <span
                                                class="px-3 py-1 {{ $user->role == 2 ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }} text-[10px] font-black uppercase rounded-lg">
                                                {{ $user->role == 2 ? 'Super Admin' : 'Admin' }}
                                            </span>
                                        </td>

                                        <td class="px-6 py-4 text-right">
                                            <div class="flex justify-end gap-2">
                                                {{-- Tombol Edit tetap ada untuk semua --}}
                                                <button onclick="openEditModal({{ json_encode($user) }})"
                                                    class="p-2 text-gray-400 hover:text-blue-600 transition">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                    </svg>
                                                </button>

                                                {{-- LOGIKA BARU: Tampilkan tombol hapus HANYA jika role BUKAN 2 (Bukan Super Admin) --}}
                                                @if ($user->role != 2)
                                                    <form action="{{ route('admin.user.destroy', $user->id) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="p-2 text-gray-400 hover:text-red-600 transition">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                            </svg>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-6 py-10 text-center text-gray-400 italic">Belum ada
                                            data user.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Form Tambah User --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden sticky top-8"
                    x-data="{ showPw: false }">
                    <div class="p-6 border-b border-gray-50 bg-blue-600 text-white">
                        <h2 class="font-bold">Tambah User Baru</h2>
                    </div>
                    <form action="{{ route('admin.user.store') }}" method="POST" class="p-6 space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name') }}" required
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Username</label>
                            <input type="text" name="username" value="{{ old('username') }}" required
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        {{-- INPUT PASSWORD BARU --}}
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Password</label>
                            <div class="relative">
                                <input :type="showPw ? 'text' : 'password'" name="password" required
                                    class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl outline-none focus:ring-2 focus:ring-blue-500">
                                <button type="button" @click="showPw = !showPw"
                                    class="absolute right-3 top-3 text-gray-400 hover:text-blue-600">
                                    <svg x-show="!showPw" class="w-5 h-5" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <svg x-show="showPw" class="w-5 h-5" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a10.05 10.05 0 014.13-4.13m4.392-1.253A9.956 9.956 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21m-2.102-2.102L3 3" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Role</label>
                            <select name="role"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl font-bold text-gray-600 outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        <button type="submit"
                            class="w-full bg-blue-600 text-white font-bold py-4 rounded-2xl shadow-lg hover:bg-blue-700 transition transform active:scale-95">
                            Simpan User
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div id="modal-edit-user" class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden items-center justify-center z-50">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg mx-4 overflow-hidden">
            <div class="p-6 border-b border-gray-50 bg-indigo-600 flex justify-between items-center text-white">
                <h2 class="font-bold text-xl">Edit Data User</h2>
                <button onclick="closeEditModal()" class="text-2xl font-bold">&times;</button>
            </div>

            <form id="form-edit-user" action="" method="POST" class="p-6 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Nama Lengkap</label>
                    <input type="text" id="edit-name" name="name" required
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Username</label>
                    <input type="text" id="edit-username" name="username" required
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Password (Kosongkan jika tidak
                        diubah)</label>
                    <input type="password" name="password"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Role Akses</label>
                    <div id="edit-role-display"
                        class="w-full px-4 py-3 bg-gray-100 border border-gray-100 rounded-xl font-bold text-indigo-600 outline-none">
                    </div>
                    <input type="hidden" id="edit-role" name="role">
                </div>
                <div class="pt-4 flex gap-3">
                    <button type="button" onclick="closeEditModal()"
                        class="flex-1 bg-gray-100 text-gray-600 font-bold py-4 rounded-2xl hover:bg-gray-200 transition">Batal</button>
                    <button type="submit"
                        class="flex-1 bg-indigo-600 text-white font-bold py-4 rounded-2xl shadow-lg hover:bg-indigo-700 transition">Update
                        Data</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: @json(session('success')),
                showConfirmButton: false,
                timer: 3000
            });
        @endif

        @if ($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Gagal Simpan',
                text: @json($errors->first())
            });
        @endif


        function openEditModal(user) {
            if (!user || !user.id) return;

            const modal = document.getElementById('modal-edit-user');
            const form = document.getElementById('form-edit-user');

            form.action = `{{ url('/admin/user') }}/${user.id}`;

            document.getElementById('edit-name').value = user.name ?? '';
            document.getElementById('edit-username').value = user.username ?? '';

            const roleDisplay = document.getElementById('edit-role-display');
            const roleInput = document.getElementById('edit-role');

            if (user.role == 2) {
                roleDisplay.innerText = "Super Admin";
                roleInput.value = 2;
            } else {
                roleDisplay.innerText = "Admin Sisda";
                roleInput.value = 1;
            }

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeEditModal() {
            const modal = document.getElementById('modal-edit-user');

            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = 'auto';
        }
    </script>
@endpush
