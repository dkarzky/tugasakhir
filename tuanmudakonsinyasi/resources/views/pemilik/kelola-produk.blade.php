<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-[#3a291d]">Kelola Produk</h2>
    </x-slot>

    <div class="space-y-6">

        {{-- TAB NAVIGATION --}}
        <div class="flex border-b border-[#d8bfa8]">
            <a href="{{ route('pemilik.produks.index', ['tab' => 'kedai']) }}"
               class="px-6 py-3 text-sm font-semibold border-b-2 transition {{ $tab === 'kedai' ? 'border-[#4d3422] text-[#3a291d]' : 'border-transparent text-[#8f6c4f] hover:text-[#3a291d] hover:border-[#d8bfa8]' }}">
                Produk Kedai
            </a>
            <a href="{{ route('pemilik.produks.index', ['tab' => 'penitip']) }}"
               class="px-6 py-3 text-sm font-semibold border-b-2 transition {{ $tab === 'penitip' ? 'border-[#4d3422] text-[#3a291d]' : 'border-transparent text-[#8f6c4f] hover:text-[#3a291d] hover:border-[#d8bfa8]' }}">
                Produk Penitip
            </a>
        </div>

        {{-- FORM TAMBAH PRODUK --}}
        <section class="coffee-shell p-6 sm:p-8">
            <h3 class="text-lg font-semibold text-[#3a291d]">
                {{ $tab === 'kedai' ? 'Tambah Produk Kedai' : 'Tambah Produk Penitip' }}
            </h3>
            <form id="createForm" action="{{ route('pemilik.produks.store') }}" method="POST">
                @csrf
                <input type="hidden" name="tab" value="{{ $tab }}">

                @if($tab === 'kedai')
                {{-- FORM PRODUK KEDAI --}}
                <input type="hidden" name="user_id" value="{{ auth()->id() }}">
                <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-5">
                    <div class="space-y-1">
                        <label class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Nama Produk</label>
                        <input type="text" name="nama_produk" class="coffee-input" placeholder="Contoh: Good Day" required>
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Kategori</label>
                        <select name="kategori" class="coffee-input" required>
                            <option value="makanan">Makanan</option>
                            <option value="minuman">Minuman</option>
                            <option value="snack">Snack</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Harga Jual (Rp)</label>
                        <div class="flex h-10 items-center rounded-lg border border-[#d8bfa8] bg-white">
                            <span class="px-2 text-sm font-semibold text-[#8f6c4f]">Rp</span>
                            <input type="text" name="harga" inputmode="numeric" class="rupiah-input h-full w-full border-0 bg-transparent text-sm text-[#3a291d] focus:ring-0" placeholder="6000" required>
                        </div>
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Modal Produk (Rp)</label>
                        <div class="flex h-10 items-center rounded-lg border border-[#d8bfa8] bg-white">
                            <span class="px-2 text-sm font-semibold text-[#8f6c4f]">Rp</span>
                            <input type="text" name="modal_produk" inputmode="numeric" class="rupiah-input h-full w-full border-0 bg-transparent text-sm text-[#3a291d] focus:ring-0" placeholder="1500" required>
                        </div>
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Biaya Pelengkap (Rp)</label>
                        <div class="flex h-10 items-center rounded-lg border border-[#d8bfa8] bg-white">
                            <span class="px-2 text-sm font-semibold text-[#8f6c4f]">Rp</span>
                            <input type="text" name="biaya_pelengkap" inputmode="numeric" class="rupiah-input h-full w-full border-0 bg-transparent text-sm text-[#3a291d] focus:ring-0" placeholder="1500" required>
                        </div>
                    </div>
                </div>
                @else
                {{-- FORM PRODUK PENITIP --}}
                <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-5">
                    <div class="space-y-1">
                        <label class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Nama Produk</label>
                        <input type="text" name="nama_produk" class="coffee-input" placeholder="Contoh: Keripik Tempe" required>
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Kategori</label>
                        <select name="kategori" class="coffee-input" required>
                            <option value="makanan">Makanan</option>
                            <option value="minuman">Minuman</option>
                            <option value="snack">Snack</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Pemilik (Penitip)</label>
                        <select name="user_id" class="coffee-input" required>
                            <option value="">-- Pilih Penitip --</option>
                            @foreach($vendors as $v)
                                <option value="{{ $v->id }}">{{ $v->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Harga Penitip (Rp)</label>
                        <div class="flex h-10 items-center rounded-lg border border-[#d8bfa8] bg-white">
                            <span class="px-2 text-sm font-semibold text-[#8f6c4f]">Rp</span>
                            <input type="text" name="harga_penitip" inputmode="numeric" class="rupiah-input h-full w-full border-0 bg-transparent text-sm text-[#3a291d] focus:ring-0" placeholder="3000" required>
                        </div>
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Komisi Kedai (Rp)</label>
                        <div class="flex h-10 items-center rounded-lg border border-[#d8bfa8] bg-white">
                            <span class="px-2 text-sm font-semibold text-[#8f6c4f]">Rp</span>
                            <input type="text" name="komisi_input" inputmode="numeric" class="rupiah-input h-full w-full border-0 bg-transparent text-sm text-[#3a291d] focus:ring-0" placeholder="1000" required>
                        </div>
                    </div>
                </div>
                @endif

                <button type="submit" class="coffee-btn mt-5 px-6 py-2.5 text-sm">
                    Simpan Produk
                </button>
            </form>
        </section>

        {{-- TABEL PRODUK --}}
        <section class="coffee-shell overflow-hidden p-4 sm:p-6">
            <h3 class="mb-4 text-lg font-semibold text-[#3a291d]">
                {{ $tab === 'kedai' ? 'Daftar Produk Kedai' : 'Daftar Produk Penitip' }}
            </h3>

            @php
                $produks = $tab === 'kedai' ? $produkKedai : $produkPenitip;
            @endphp

            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-[#ead9c8] text-xs uppercase tracking-wider text-[#8f6c4f]">
                            <th class="px-3 py-3">Produk</th>
                            @if($tab === 'penitip')
                                <th class="px-3 py-3 text-center">Penitip</th>
                            @endif
                            <th class="px-3 py-3 text-center">Harga Jual</th>
                            @if($tab === 'kedai')
                                <th class="px-3 py-3 text-center">Modal Produk</th>
                                <th class="px-3 py-3 text-center">Biaya Pelengkap</th>
                                <th class="px-3 py-3 text-center">Total Modal</th>
                            @else
                                <th class="px-3 py-3 text-center">Harga Penitip</th>
                                <th class="px-3 py-3 text-center">Komisi Kedai</th>
                            @endif
                            <th class="px-3 py-3 text-center">Profit</th>
                            <th class="px-3 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#f1e5d8]">
                        @forelse($produks as $p)
                        @php
                            $isPenitip = ($p->penitip->role ?? null) === 'penitip';
                            $modalProdukKedai = (int) ($p->modal_produk ?? 0);
                            $biayaPelengkap = (int) ($p->biaya_pelengkap ?? 0);
                            $hargaPenitip = (int) ($p->harga_beli ?? 0);

                            if (!$isPenitip && $modalProdukKedai === 0 && $hargaPenitip > 0) {
                                $modalProdukKedai = max($hargaPenitip - $biayaPelengkap, 0);
                            }

                            $totalModalKedai = $isPenitip ? 0 : ($modalProdukKedai + $biayaPelengkap);
                            $profitPemilik = $isPenitip ? (int) ($p->komisi ?? 0) : ((int) $p->harga - $totalModalKedai);
                        @endphp
                        <tr class="hover:bg-[#fcf7f1]">
                            <td class="px-3 py-3 font-semibold text-[#3a291d]">{{ strtoupper($p->nama_produk) }}</td>
                            @if($tab === 'penitip')
                                <td class="px-3 py-3 text-center">
                                    <span class="rounded-md bg-[#f1e3d4] px-2 py-1 text-[11px] font-semibold text-[#6b4b34]">
                                        {{ $p->penitip->name ?? '-' }}
                                    </span>
                                </td>
                            @endif
                            <td class="px-3 py-3 text-center font-semibold text-[#3a291d]">Rp{{ number_format($p->harga, 0, ',', '.') }}</td>
                            @if($tab === 'kedai')
                                <td class="px-3 py-3 text-center text-[#7a5a40]">Rp{{ number_format($modalProdukKedai, 0, ',', '.') }}</td>
                                <td class="px-3 py-3 text-center text-[#7a5a40]">Rp{{ number_format($biayaPelengkap, 0, ',', '.') }}</td>
                                <td class="px-3 py-3 text-center font-semibold text-[#6b4b34]">Rp{{ number_format($totalModalKedai, 0, ',', '.') }}</td>
                            @else
                                <td class="px-3 py-3 text-center text-[#7a5a40]">Rp{{ number_format($hargaPenitip, 0, ',', '.') }}</td>
                                <td class="px-3 py-3 text-center text-[#7a5a40]">Rp{{ number_format($p->komisi ?? 0, 0, ',', '.') }}</td>
                            @endif
                            <td class="px-3 py-3 text-center font-semibold text-[#4b8f5e]">Rp{{ number_format($profitPemilik, 0, ',', '.') }}</td>
                            <td class="px-3 py-3 text-right">
                                <button type="button" data-produk='@json($p)' onclick="openEditModal(JSON.parse(this.dataset.produk))" class="mr-3 text-xs font-semibold uppercase tracking-wider text-[#6b4b34] hover:text-[#3a291d]">Edit</button>
                                <button type="button" onclick="confirmDelete('{{ $p->id }}')" class="text-xs font-semibold uppercase tracking-wider text-red-500 hover:text-red-700">Hapus</button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="{{ $tab === 'kedai' ? 7 : 7 }}" class="py-12 text-center text-sm text-[#8f6c4f]">
                                {{ $tab === 'kedai' ? 'Belum ada produk kedai.' : 'Belum ada produk penitip.' }}
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    {{-- EDIT MODAL --}}
    <div id="editModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="w-full max-w-2xl rounded-2xl border border-[#e2cfba] bg-white p-8 shadow-2xl">
            <h3 class="text-xl font-semibold text-[#3a291d]">Update Produk</h3>
            <form id="editForm" method="POST">
                @csrf
                @method('PATCH')
                <div class="mt-5 grid grid-cols-1 gap-4 text-left md:grid-cols-2">
                    <div class="space-y-1">
                        <label class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Nama Produk</label>
                        <input type="text" name="nama_produk" id="edit_nama" class="coffee-input" required>
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Kategori</label>
                        <select name="kategori" id="edit_kategori" class="coffee-input" required>
                            <option value="makanan">Makanan</option>
                            <option value="minuman">Minuman</option>
                            <option value="snack">Snack</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Pemilik Produk</label>
                        <select name="user_id" id="edit_user_id" onchange="toggleInputMode(this)" class="coffee-input">
                            <option value="{{ auth()->id() }}" data-role="pemilik">Warung (Internal)</option>
                            @foreach($vendors as $v)
                                <option value="{{ $v->id }}" data-role="{{ $v->role }}">{{ $v->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-1 edit-internal-field">
                        <label class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Harga Jual (Rp)</label>
                        <div class="flex h-10 items-center rounded-lg border border-[#d8bfa8] bg-white">
                            <span class="px-2 text-sm font-semibold text-[#8f6c4f]">Rp</span>
                            <input type="text" name="harga" id="edit_harga" inputmode="numeric" class="rupiah-input h-full w-full border-0 bg-transparent text-sm text-[#3a291d] focus:ring-0" required>
                        </div>
                    </div>
                    <div class="space-y-1 edit-internal-field">
                        <label class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Modal Produk (Rp)</label>
                        <div class="flex h-10 items-center rounded-lg border border-[#d8bfa8] bg-white">
                            <span class="px-2 text-sm font-semibold text-[#8f6c4f]">Rp</span>
                            <input type="text" name="modal_produk" id="edit_modal_produk" inputmode="numeric" class="rupiah-input h-full w-full border-0 bg-transparent text-sm text-[#3a291d] focus:ring-0" required>
                        </div>
                    </div>
                    <div class="space-y-1 edit-internal-field">
                        <label class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Biaya Pelengkap (Rp)</label>
                        <div class="flex h-10 items-center rounded-lg border border-[#d8bfa8] bg-white">
                            <span class="px-2 text-sm font-semibold text-[#8f6c4f]">Rp</span>
                            <input type="text" name="biaya_pelengkap" id="edit_biaya_pelengkap" inputmode="numeric" class="rupiah-input h-full w-full border-0 bg-transparent text-sm text-[#3a291d] focus:ring-0" required>
                        </div>
                    </div>
                    <div class="space-y-1 edit-penitip-field hidden">
                        <label class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Harga Penitip (Rp)</label>
                        <div class="flex h-10 items-center rounded-lg border border-[#d8bfa8] bg-white">
                            <span class="px-2 text-sm font-semibold text-[#8f6c4f]">Rp</span>
                            <input type="text" name="harga_penitip" id="edit_harga_penitip" inputmode="numeric" class="rupiah-input h-full w-full border-0 bg-transparent text-sm text-[#3a291d] focus:ring-0">
                        </div>
                    </div>
                    <div class="space-y-1 edit-penitip-field hidden">
                        <label class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Komisi Kedai (Rp)</label>
                        <div class="flex h-10 items-center rounded-lg border border-[#d8bfa8] bg-white">
                            <span class="px-2 text-sm font-semibold text-[#8f6c4f]">Rp</span>
                            <input type="text" name="komisi_input" id="edit_komisi_input" inputmode="numeric" class="rupiah-input h-full w-full border-0 bg-transparent text-sm text-[#3a291d] focus:ring-0">
                        </div>
                    </div>
                </div>
                <div class="mt-6 flex gap-3">
                    <button type="submit" class="coffee-btn flex-1 px-4 py-2.5 text-sm">Simpan Perubahan</button>
                    <button type="button" onclick="closeEditModal()" class="rounded-lg border border-[#d8c2ab] px-5 py-2.5 text-sm font-medium text-[#6b4b34] hover:bg-[#f6eee6]">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function formatRupiah(value) {
            const digits = String(value).replace(/\D/g, '');
            if (!digits) return '';
            return digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        function formatRupiahInput(input) {
            if (!input) return;
            input.value = formatRupiah(input.value);
        }

        function sanitizeRupiahInputs(form) {
            if (!form) return;
            form.addEventListener('submit', () => {
                form.querySelectorAll('.rupiah-input').forEach((input) => {
                    input.value = String(input.value).replace(/\D/g, '');
                });
            });
        }

        function toggleInputMode(selectElement) {
            const selected = selectElement.options[selectElement.selectedIndex];
            const isPenitip = (selected?.dataset?.role || '') === 'penitip';

            document.querySelectorAll('.edit-internal-field').forEach(el => {
                el.classList.toggle('hidden', isPenitip);
            });
            document.querySelectorAll('.edit-penitip-field').forEach(el => {
                el.classList.toggle('hidden', !isPenitip);
            });

            document.getElementById('edit_harga').required = !isPenitip;
            document.getElementById('edit_modal_produk').required = !isPenitip;
            document.getElementById('edit_biaya_pelengkap').required = !isPenitip;
            document.getElementById('edit_harga_penitip').required = isPenitip;
            document.getElementById('edit_komisi_input').required = isPenitip;
        }

        function openEditModal(produk) {
            const form = document.getElementById('editForm');
            form.action = `/pemilik/produks/${produk.id}`;
            document.getElementById('edit_nama').value = produk.nama_produk;
            document.getElementById('edit_kategori').value = produk.kategori || 'lainnya';
            document.getElementById('edit_harga').value = produk.harga;

            const biayaPelengkap = produk.biaya_pelengkap ?? 0;
            const modalKedaiFallback = Math.max((produk.harga_beli ?? 0) - biayaPelengkap, 0);
            document.getElementById('edit_modal_produk').value = (produk.modal_produk ?? 0) > 0 ? produk.modal_produk : modalKedaiFallback;
            document.getElementById('edit_biaya_pelengkap').value = biayaPelengkap;
            document.getElementById('edit_harga_penitip').value = produk.harga_beli ?? 0;
            document.getElementById('edit_komisi_input').value = produk.komisi ?? 0;

            formatRupiahInput(document.getElementById('edit_harga'));
            formatRupiahInput(document.getElementById('edit_modal_produk'));
            formatRupiahInput(document.getElementById('edit_biaya_pelengkap'));
            formatRupiahInput(document.getElementById('edit_harga_penitip'));
            formatRupiahInput(document.getElementById('edit_komisi_input'));

            document.getElementById('edit_user_id').value = produk.penitip_id;
            toggleInputMode(document.getElementById('edit_user_id'));
            document.getElementById('editModal').classList.remove('hidden');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }

        function confirmDelete(id) {
            Swal.fire({
                title: 'Hapus Produk?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#2D2727',
                confirmButtonText: 'YA, HAPUS!',
                cancelButtonText: 'BATAL',
                customClass: { popup: 'rounded-[2.5rem]' }
            }).then((result) => {
                if (result.isConfirmed) {
                    let f = document.createElement('form');
                    f.action = '/pemilik/produks/' + id;
                    f.method = 'POST';
                    f.innerHTML = `@csrf @method('DELETE')`;
                    document.body.appendChild(f);
                    f.submit();
                }
            })
        }

        document.addEventListener('DOMContentLoaded', function () {
            const rupiahInputs = document.querySelectorAll('.rupiah-input');
            rupiahInputs.forEach((input) => {
                formatRupiahInput(input);
                input.addEventListener('input', () => formatRupiahInput(input));
                input.addEventListener('blur', () => formatRupiahInput(input));
            });

            sanitizeRupiahInputs(document.getElementById('createForm'));
            sanitizeRupiahInputs(document.getElementById('editForm'));
        });
    </script>

    @if (session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil! 🎉',
            text: "{{ session('success') }}",
            showConfirmButton: false,
            timer: 2500,
            customClass: { popup: 'rounded-[2.5rem]', title: 'font-black text-[#2D2727]' }
        });
    </script>
    @endif
</x-app-layout>
