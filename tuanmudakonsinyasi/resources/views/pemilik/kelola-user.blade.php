<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-[#3a291d] tracking-tight">Kelola User</h2>
    </x-slot>

    <div class="space-y-6">

        {{-- TAB NAVIGATION --}}
        <div class="flex border-b border-[#d8bfa8]">
            <a href="{{ route('pemilik.users.index', ['tab' => 'staf']) }}"
               class="px-6 py-3 text-sm font-semibold border-b-2 transition {{ $tab === 'staf' ? 'border-[#4d3422] text-[#3a291d]' : 'border-transparent text-[#8f6c4f] hover:text-[#3a291d] hover:border-[#d8bfa8]' }}">
                Staf Kedai
            </a>
            <a href="{{ route('pemilik.users.index', ['tab' => 'penitip']) }}"
               class="px-6 py-3 text-sm font-semibold border-b-2 transition {{ $tab === 'penitip' ? 'border-[#4d3422] text-[#3a291d]' : 'border-transparent text-[#8f6c4f] hover:text-[#3a291d] hover:border-[#d8bfa8]' }}">
                Penitip
            </a>
        </div>

        {{-- FORM TAMBAH USER --}}
        <section class="coffee-shell p-6 sm:p-8">
            <h3 class="text-lg font-semibold text-[#3a291d]">
                {{ $tab === 'staf' ? 'Tambah Staf Kedai' : 'Tambah Penitip' }}
            </h3>

            <form action="{{ route('pemilik.users.store') }}" method="POST" class="mt-5">
                @csrf
                <input type="hidden" name="role" value="{{ $tab === 'staf' ? 'kasir' : 'penitip' }}">

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    <div class="space-y-1">
                        <label class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Nama Lengkap</label>
                        <input type="text" name="name" placeholder="John Doe"
                            class="coffee-input" required>
                    </div>

                    <div class="space-y-1">
                        <label class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Email</label>
                        <input type="email" name="email" placeholder="john@example.com"
                            class="coffee-input" required>
                    </div>

                    <div class="space-y-1">
                        <label class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Password Awal</label>
                        <input type="password" name="password" placeholder="••••••••"
                            class="coffee-input" required>
                    </div>

                    <div class="space-y-1">
                        <label class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">No. HP</label>
                        <input type="text" name="no_hp" placeholder="08xxxxxxxxxx"
                            class="coffee-input">
                    </div>

                    <div class="space-y-1 md:col-span-2">
                        <label class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Alamat</label>
                        <input type="text" name="alamat" placeholder="Jl. Contoh No. 123, Kota"
                            class="coffee-input">
                    </div>
                </div>

                <button type="submit"
                    class="coffee-btn mt-5 w-full px-6 py-2.5 text-sm md:w-auto">
                    {{ $tab === 'staf' ? 'Simpan Staf Kedai' : 'Simpan Penitip' }}
                </button>
            </form>
        </section>

        {{-- TABEL DAFTAR USER --}}
        <section class="coffee-shell p-4 sm:p-6">
            <h3 class="mb-4 text-lg font-semibold text-[#3a291d]">
                {{ $tab === 'staf' ? 'Daftar Staf Kedai' : 'Daftar Penitip' }}
            </h3>

            @php
                $users = $tab === 'staf' ? $stafUsers : $penitipUsers;
            @endphp

            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-[#ead9c8] text-xs uppercase tracking-wider text-[#8f6c4f]">
                            <th class="px-3 py-3 text-center">Inisial</th>
                            <th class="px-3 py-3">Nama Lengkap</th>
                            <th class="px-3 py-3">No. HP</th>
                            <th class="px-3 py-3">Alamat</th>
                            <th class="px-3 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#f1e5d8]">
                        @forelse($users as $user)
                        <tr class="hover:bg-[#fcf7f1]">
                            <td class="px-3 py-3 text-center">
                                <div class="mx-auto flex h-9 w-9 items-center justify-center rounded-lg bg-[#f1e3d4] text-sm font-semibold text-[#3a291d]">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                            </td>
                            <td class="px-3 py-3">
                                <p class="font-semibold text-[#3a291d]">{{ $user->name }}</p>
                                <p class="text-xs text-[#8f6c4f]">{{ $user->email }}</p>
                            </td>
                            <td class="px-3 py-3 text-sm text-[#6b4b34]">
                                @if($user->no_hp)
                                    <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $user->no_hp)) }}"
                                       target="_blank"
                                       class="inline-flex items-center gap-1 text-green-600 hover:text-green-800 font-medium">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                                        {{ $user->no_hp }}
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-3 py-3 text-sm text-[#6b4b34] max-w-[200px] truncate">{{ $user->alamat ?? '-' }}</td>
                            <td class="px-3 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <button
                                        type="button"
                                        onclick="openEditModal(this)"
                                        data-update-url="{{ route('pemilik.users.update', $user) }}"
                                        data-name="{{ $user->name }}"
                                        data-email="{{ $user->email }}"
                                        data-role="{{ $user->role }}"
                                        data-no-hp="{{ $user->no_hp }}"
                                        data-alamat="{{ $user->alamat }}"
                                        class="rounded-md border border-[#d8c2ab] px-3 py-1.5 text-xs font-semibold uppercase tracking-wider text-[#6b4b34] hover:bg-[#f6eee6]">
                                        Edit
                                    </button>

                                    <form id="delete-form-{{ $user->id }}" action="{{ route('pemilik.users.destroy', $user) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button"
                                            onclick="confirmDelete('{{ $user->id }}', '{{ $user->name }}')"
                                            class="rounded-md border border-red-200 px-3 py-1.5 text-xs font-semibold uppercase tracking-wider text-red-500 hover:bg-red-50">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-sm text-[#8f6c4f]">
                                {{ $tab === 'staf' ? 'Belum ada staf kedai.' : 'Belum ada penitip.' }}
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    {{-- EDIT MODAL --}}
    <div id="editModal" class="fixed inset-0 z-50 hidden bg-black/60 backdrop-blur-sm p-4">
        <div class="mx-auto mt-16 w-full max-w-2xl overflow-hidden rounded-2xl border border-[#e2cfba] bg-white shadow-2xl">
            <form method="POST" id="editForm" class="bg-white">
                @csrf
                @method('PATCH')

                <div class="border-b border-[#ead9c8] bg-[#f6eee6] px-6 py-5">
                    <h2 class="text-xl font-semibold text-[#3a291d]">Edit User</h2>
                </div>

                <div class="space-y-6 px-6 py-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="space-y-2">
                            <label class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Nama Lengkap</label>
                            <input type="text" name="name" id="edit_name" class="coffee-input" required>
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Email</label>
                            <input type="email" name="email" id="edit_email" class="coffee-input" required>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="space-y-2">
                            <label class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">No. HP</label>
                            <input type="text" name="no_hp" id="edit_no_hp" placeholder="08xxxxxxxxxx" class="coffee-input">
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Alamat</label>
                            <input type="text" name="alamat" id="edit_alamat" placeholder="Alamat lengkap" class="coffee-input">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="space-y-2">
                            <label class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Role</label>
                            <select name="role" id="edit_role" class="coffee-input" required>
                                <option value="kasir">Staf Kedai</option>
                                <option value="penitip">Penitip</option>
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Password Baru (Opsional)</label>
                            <input type="password" name="password" id="edit_password" placeholder="Kosongkan jika tidak diubah" class="coffee-input">
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-[#ead9c8] bg-[#fcf7f1] px-6 py-4">
                    <button type="button" onclick="closeEditModal()" class="rounded-md border border-[#d8c2ab] px-4 py-2 text-sm font-medium text-[#6b4b34]">Batal</button>
                    <button type="submit" class="coffee-btn px-5 py-2 text-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditModal(button) {
            const modal = document.getElementById('editModal');
            const form = document.getElementById('editForm');

            form.action = button.dataset.updateUrl;
            document.getElementById('edit_name').value = button.dataset.name || '';
            document.getElementById('edit_email').value = button.dataset.email || '';
            document.getElementById('edit_role').value = button.dataset.role || 'kasir';
            document.getElementById('edit_no_hp').value = button.dataset.noHp || '';
            document.getElementById('edit_alamat').value = button.dataset.alamat || '';
            document.getElementById('edit_password').value = '';

            modal.classList.remove('hidden');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }

        document.addEventListener('click', function (event) {
            const modal = document.getElementById('editModal');
            if (!modal || modal.classList.contains('hidden')) return;
            if (event.target === modal) {
                closeEditModal();
            }
        });

        function confirmDelete(id, name) {
            Swal.fire({
                title: 'Hapus User?',
                text: "User " + name + " akan dihapus permanen.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#2D2727',
                cancelButtonColor: '#EF4444',
                confirmButtonText: 'YA, HAPUS 🗑️',
                cancelButtonText: 'BATAL',
                reverseButtons: true,
                customClass: {
                    popup: 'rounded-[2.5rem]',
                    confirmButton: 'rounded-xl font-black px-6 py-3 text-xs tracking-widest',
                    cancelButton: 'rounded-xl font-black px-6 py-3 text-xs tracking-widest'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            })
        }
    </script>

    @if (session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil! 🎉',
            text: "{{ session('success') }}",
            showConfirmButton: false,
            timer: 2500,
            customClass: {
                popup: 'rounded-[2.5rem]',
                title: 'font-black text-[#2D2727]'
            }
        });
    </script>
    @endif
</x-app-layout>
