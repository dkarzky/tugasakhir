<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-[#3a291d]">Stok Kedai</h2>
            <button onclick="document.getElementById('inputStokModal').classList.remove('hidden')" class="coffee-btn px-5 py-2.5 text-sm">
                + Input Stok
            </button>
        </div>
    </x-slot>

    <div class="space-y-6">
        {{-- TAB NAVIGATION --}}
        <div class="flex border-b border-[#d8bfa8]">
            <a href="{{ route('pemilik.stok.index', ['tab' => 'stok']) }}"
               class="px-6 py-3 text-sm font-semibold border-b-2 transition {{ $tab === 'stok' ? 'border-[#4d3422] text-[#3a291d]' : 'border-transparent text-[#8f6c4f] hover:text-[#3a291d] hover:border-[#d8bfa8]' }}">
                Stok Kedai
            </a>
            <a href="{{ route('pemilik.stok.index', ['tab' => 'riwayat']) }}"
               class="px-6 py-3 text-sm font-semibold border-b-2 transition {{ $tab === 'riwayat' ? 'border-[#4d3422] text-[#3a291d]' : 'border-transparent text-[#8f6c4f] hover:text-[#3a291d] hover:border-[#d8bfa8]' }}">
                Riwayat Stok
            </a>
        </div>

        @if($tab === 'stok')
        {{-- TAB 1: DETAIL STOK KEDAI --}}
        <div class="coffee-shell p-6">
            <h3 class="mb-4 text-lg font-semibold text-[#3a291d]">Stok Real-time Produk Kedai</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-[#ead9c8] text-xs uppercase tracking-wider text-[#8f6c4f]">
                            <th class="px-4 py-3">Nama Produk</th>
                            <th class="px-4 py-3 text-center">Total Stok</th>
                            <th class="px-4 py-3 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#f1e5d8]">
                        @forelse($produks as $p)
                        @php
                            if ($p->total_stok <= 0) {
                                $statusLabel = 'Stok Kosong'; $statusColor = 'text-gray-600 bg-gray-100 border-gray-200';
                            } elseif ($p->total_stok < 5) {
                                $statusLabel = 'Stok Rendah'; $statusColor = 'text-orange-700 bg-orange-50 border-orange-200';
                            } else {
                                $statusLabel = 'Tersedia'; $statusColor = 'text-green-700 bg-green-50 border-green-200';
                            }
                        @endphp
                        <tr class="hover:bg-[#fcf7f1]">
                            <td class="px-4 py-3 font-semibold text-[#3a291d]">{{ strtoupper($p->nama_produk) }}</td>
                            <td class="px-4 py-3 text-center font-semibold {{ $p->total_stok < 5 ? 'text-red-500' : 'text-[#4b8f5e]' }}">
                                {{ $p->total_stok }} Pcs
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-block rounded-md border px-3 py-1 text-[11px] font-semibold uppercase {{ $statusColor }}">{{ $statusLabel }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="py-8 text-center text-sm text-[#8f6c4f]">Belum ada produk kedai.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- RIWAYAT HARI INI — DIHAPUS --}}


        @else
        {{-- TAB 2: RIWAYAT STOK --}}
        <div class="coffee-shell overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead>
                        <tr class="bg-[#fcf7f1] text-xs uppercase tracking-wider text-[#8f6c4f]">
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Produk</th>
                            <th class="px-4 py-3 text-center">Qty</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#f1e5d8]">
                        @forelse($allHistories as $h)
                        @php
                            if ($h->jumlah > 0) { $statusLabel = 'Masuk'; $statusColor = 'text-green-700 bg-green-50 border-green-200'; }
                            else { $statusLabel = 'Keluar'; $statusColor = 'text-red-700 bg-red-50 border-red-200'; }
                        @endphp
                        <tr class="hover:bg-[#fcf7f1]">
                            <td class="px-4 py-3 text-xs text-[#6b4b34]">{{ $h->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3 font-semibold text-[#3a291d]">{{ strtoupper($h->produk->nama_produk ?? '-') }}</td>
                            <td class="px-4 py-3 text-center font-semibold text-[#3a291d]">
                                {{ abs($h->jumlah) }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-block rounded-md border px-3 py-1 text-[11px] font-semibold uppercase {{ $statusColor }}">{{ $statusLabel }}</span>
                            </td>
                            <td class="px-4 py-3 text-xs text-[#8f6c4f]">{{ $h->keterangan ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-sm text-[#8f6c4f]">Belum ada riwayat stok.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($allHistories->hasPages())
            <div class="p-4">{{ $allHistories->links() }}</div>
            @endif
        </div>
        @endif
    </div>

    {{-- MODAL INPUT STOK --}}
    <div id="inputStokModal" class="fixed inset-0 z-50 hidden bg-black/60 backdrop-blur-sm p-4">
        <div class="mx-auto mt-16 w-full max-w-lg overflow-hidden rounded-2xl border border-[#e2cfba] bg-white shadow-2xl">
            <form action="{{ route('pemilik.stok.store') }}" method="POST">
                @csrf
                <div class="border-b border-[#ead9c8] bg-[#f6eee6] px-6 py-5">
                    <h2 class="text-xl font-semibold text-[#3a291d]">Input Stok Kedai</h2>
                </div>
                <div class="space-y-4 px-6 py-6">
                    <div>
                        <label class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Pilih Produk</label>
                        <select name="produk_id" class="coffee-input mt-1" required>
                            @foreach($produks as $p)
                                <option value="{{ $p->id }}">{{ strtoupper($p->nama_produk) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Aksi Stok</label>
                        <select name="tipe" class="coffee-input mt-1" required>
                            <option value="masuk">Barang Masuk (+)</option>
                            <option value="retur">Barang Keluar (-)</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Jumlah</label>
                        <input type="number" name="jumlah" class="coffee-input mt-1" placeholder="0" min="1" required>
                    </div>
                    <div>
                        <label class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Keterangan (Opsional)</label>
                        <input type="text" name="keterangan" class="coffee-input mt-1" placeholder="Contoh: Stok Baru">
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3 border-t border-[#ead9c8] bg-[#fcf7f1] px-6 py-4">
                    <button type="button" onclick="document.getElementById('inputStokModal').classList.add('hidden')" class="rounded-md border border-[#d8c2ab] px-4 py-2 text-sm font-medium text-[#6b4b34]">Batal</button>
                    <button type="submit" class="coffee-btn px-5 py-2 text-sm">Simpan Stok</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('inputStokModal')?.addEventListener('click', function(e) { if (e.target === this) this.classList.add('hidden'); });
    </script>

    @if (session('success'))
    <script>
        Swal.fire({ icon: 'success', title: 'Berhasil! 🎉', text: "{{ session('success') }}", showConfirmButton: false, timer: 2500, customClass: { popup: 'rounded-[2.5rem]' } });
    </script>
    @endif
</x-app-layout>
