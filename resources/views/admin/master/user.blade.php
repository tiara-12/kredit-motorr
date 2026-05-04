@extends('layouts.app')
@section('title', 'Manajemen User')
@section('page-title', 'Manajemen User')

@section('content')
    <div class="w-full space-y-4 animate-fade-in-up">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <form method="GET" class="relative w-full md:w-96">
                <div class="absolute inset-y-0 start-0 flex items-center ps-4 pointer-events-none">
                    <i data-lucide="search" class="w-4 h-4 text-gray-400"></i>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" class="rp-input ps-11"
                    placeholder="Cari nama atau email...">
            </form>

            <x-button data-modal-target="modal-create-user" data-modal-toggle="modal-create-user" icon="user-plus">
                Tambah User
            </x-button>
        </div>

        <x-card padding="0">
            <div class="relative overflow-x-auto rounded-b-2xl">
                <table class="w-full text-sm text-left rtl:text-right text-gray-500 ">
                    <thead class="text-xs text-gray-700 bg-gray-50 ">
                        <tr>
                            <th scope="col" class="px-6 py-4">User</th>
                            <th scope="col" class="px-6 py-4">Kontak</th>
                            <th scope="col" class="px-6 py-4">Role</th>
                            <th scope="col" class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 ">
                        @forelse($users as $u)
                            <tr class="bg-white hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <x-avatar :name="$u->name" size="md" :variant="$u->role === 'admin' ? 'navy' : ($u->role === 'ceo' ? 'purple' : 'emerald')" rounded="xl" />
                                        <div>
                                            <div class="text-sm font-bold text-gray-900 flex items-center gap-2">
                                                {{ $u->name }}
                                                @if ($u->id === auth()->id())
                                                    <x-badge variant="steel" size="xs">Anda</x-badge>
                                                @endif
                                            </div>
                                            <div class="text-xs text-gray-500 ">{{ $u->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-2 text-gray-600">
                                        <i data-lucide="phone" class="w-3.5 h-3.5"></i>
                                        <span class="text-sm font-medium">{{ $u->phone ?? '-' }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $roleVariants = [
                                            'admin' => 'primary',
                                            'ceo' => 'purple',
                                            'marketing' => 'success',
                                            'kurir' => 'navy',
                                        ];
                                        $variant = $roleVariants[$u->role] ?? 'default';
                                    @endphp
                                    <x-badge :variant="$variant" size="md">
                                        {{ ucfirst($u->role) }}
                                    </x-badge>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        @if ($u->id !== auth()->id())
                                            <button
                                                onclick="editUser({{ $u->id }},'{{ addslashes($u->name) }}','{{ $u->email }}','{{ $u->role }}','{{ $u->phone }}')"
                                                class="p-2 text-gray-500 text-rp-steel hover:text-rp-steel/80 transition-all hover:bg-blue-50 rounded-lg transition-colors">
                                                <i data-lucide="pencil" class="w-4 h-4"></i>
                                            </button>
                                            <form method="POST" action="{{ route('admin.master.user.destroy', $u) }}"
                                                class="inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" data-confirm="Hapus user {{ $u->name }}?"
                                                    class="p-2 text-gray-500 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-xs text-gray-400 italic">Tidak ada aksi</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-12 text-center">
                                    <i data-lucide="users" class="w-12 h-12 mx-auto text-gray-200 mb-3"></i>
                                    <p class="text-gray-500">Belum ada data user</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>
    </div>

    {{-- Modal Create --}}
    <x-modal id="modal-create-user" title="Tambah User Baru">
        <form action="{{ route('admin.master.user.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" class="rp-input"
                    placeholder="Nama lengkap user" required>
                @error('name')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="rp-input"
                    placeholder="email@contoh.com" required>
                @error('email')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <x-select name="role" label="Role" :options="[
                    ['id' => 'admin', 'nama' => 'Admin'],
                    ['id' => 'marketing', 'nama' => 'Marketing'],
                    ['id' => 'ceo', 'nama' => 'CEO'],
                    ['id' => 'kurir', 'nama' => 'Kurir'],
                ]" selected="admin" required="true" />
            </div>
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">Nomor Telepon <span class="text-xs font-normal text-gray-400 italic">(Wajib bagi Kurir)</span></label>
                <input type="text" name="phone" value="{{ old('phone') }}" class="rp-input"
                    placeholder="0812xxxxxxxx">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block mb-2 text-sm font-bold text-gray-700">Password</label>
                    <div class="relative">
                        <input type="password" name="password" class="rp-input pr-11" required>
                        <button type="button"
                            class="toggle-password absolute inset-y-0 right-0 flex items-center pr-3.5 text-gray-400 hover:text-rp-navy transition-colors">
                            <i data-lucide="eye" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>
                <div>
                    <label class="block mb-2 text-sm font-bold text-gray-700">Konfirmasi Password</label>
                    <div class="relative">
                        <input type="password" name="password_confirmation" class="rp-input pr-11" required>
                        <button type="button"
                            class="toggle-password absolute inset-y-0 right-0 flex items-center pr-3.5 text-gray-400 hover:text-rp-navy transition-colors">
                            <i data-lucide="eye" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="pt-4">
                <x-button type="submit" class="w-full" size="lg">Simpan User</x-button>
            </div>
        </form>
    </x-modal>

    {{-- Modal Edit --}}
    <x-modal id="modal-edit-user" title="Edit Data User">
        <form id="form-edit-user" method="POST" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">Nama Lengkap</label>
                <input type="text" name="name" id="eu-name" class="rp-input" required>
            </div>
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">Email</label>
                <input type="email" name="email" id="eu-email" class="rp-input" required>
            </div>
            <div>
                <x-select name="role" id="eu-role" label="Role" :options="[
                    ['id' => 'admin', 'nama' => 'Admin'],
                    ['id' => 'marketing', 'nama' => 'Marketing'],
                    ['id' => 'ceo', 'nama' => 'CEO'],
                    ['id' => 'kurir', 'nama' => 'Kurir'],
                ]" required="true" />
            </div>
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">Nomor Telepon <span class="text-xs font-normal text-gray-400 italic">(Wajib bagi Kurir)</span></label>
                <input type="text" name="phone" id="eu-phone" class="rp-input" placeholder="0812xxxxxxxx">
            </div>
            <div class="p-4 bg-gray-50 rounded-xl border border-gray-100 space-y-3">
                <p class="text-sm font-bold text-gray-700">Ubah Password (Opsional)</p>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block mb-1 text-xs font-bold text-gray-600">Password Baru</label>
                        <div class="relative">
                            <input type="password" name="password" class="rp-input h-10 text-xs pr-9" minlength="6">
                            <button type="button"
                                class="toggle-password absolute inset-y-0 right-0 flex items-center pr-2.5 text-gray-400 hover:text-rp-navy transition-colors">
                                <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                            </button>
                        </div>
                    </div>
                    <div>
                        <label class="block mb-1 text-xs font-bold text-gray-600">Konfirmasi</label>
                        <div class="relative">
                            <input type="password" name="password_confirmation"
                                class="rp-input h-10 text-xs pr-9">
                            <button type="button"
                                class="toggle-password absolute inset-y-0 right-0 flex items-center pr-2.5 text-gray-400 hover:text-rp-navy transition-colors">
                                <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="pt-4">
                <x-button type="submit" class="w-full" size="lg">Update Akun</x-button>
            </div>
        </form>
    </x-modal>

    <script>
        function editUser(id, name, email, role, phone) {
            document.getElementById('form-edit-user').action = `/admin/master/user/${id}`;
            document.getElementById('eu-name').value = name;
            document.getElementById('eu-email').value = email;
            document.getElementById('eu-phone').value = phone || '';

            const roleLabels = {
                'admin': 'Admin',
                'marketing': 'Marketing',
                'ceo': 'CEO',
                'kurir': 'Kurir'
            };

            if (typeof selectOption === 'function') {
                selectOption('eu-role', role, roleLabels[role] || role);
            }

            const $targetEl = document.getElementById('modal-edit-user');
            let modal = null;

            if (typeof FlowbiteInstances !== 'undefined') {
                modal = FlowbiteInstances.getInstance('Modal', 'modal-edit-user');
            }

            if (!modal) {
                modal = new Modal($targetEl);
            }

            modal.show();
        }
    </script>
@endsection
