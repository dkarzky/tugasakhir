<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-[#3a291d]">Stok Penitip</h2>
            <button onclick="document.getElementById('inputStokModal').classList.remove('hidden')" class="coffee-btn px-5 py-2.5 text-sm">
                + Input Stok
            </button>
        </div>
    </x-slot>

    <div class="space-y-6">
        {{-- TAB NAVIGATION --}}
        @php $tab = request('tab', 'stok'); @endphp
        <div class="flex border-b border-[#d8bfa8]">
            <a href="{{ route('pemilik.stok-penitip.index', ['tab' => 'stok']) }}"
               class="px-6 py-3 text-sm font-semibold border-b-2 transition {{ $tab === 'stok' ? 'border-[#4d3422] text-[#3a291d]' : 'border-transparent text-[#8f6c4f] hover:text-[#3a291d] hover:border-[#d8bfa8]' }}">
                Stok Penitip
            </a>
            <a href="{{ route('pemilik.stok-penitip.index', ['tab' => 'riwayat']) }}"
               class="px-6 py-3 text-sm font-semibold border-b-2 transition {{ $tab === 'riwayat' ? 'border-[#4d3422] text-[#3a291d]' : 'border-transparent text-[#8f6c4f] hover:text-[#3a291d] hover:border-[#d8bfa8]' }}">
                Riwayat Retur
            </a>
        </div>

        @if($tab === 'stok')
        {{-- TAB 1: STOK PENITIP --}}
        <div class="space-y-6">
            @forelse($penitips as $penitip)
                @php
                    $produkMilikPenitip = $produkPenitip->where('penitip_id', $penitip->id);
                    $stokAktif = \App\Models\StokPenitip::with('produk')
                        ->where('penitip_id', $penitip->id)
                        ->where('status', '!=', 'diretur')
                        ->latest()
                        ->get()
                        ->keyBy('produk_id');
                @endphp

                @if($produkMilikPenitip->isNotEmpty())
                <div class="coffee-shell overflow-hidden">
                    <div class="border-b border-[#ead9c8] bg-[#f6eee6] px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#4d3422] text-sm font-bold text-white">
                                {{ strtoupper(substr($penitip->name, 0, 1)) }}
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-[#3a291d]">{{ $penitip->name }}</h3>
                                <p class="text-xs text-[#8f6c4f]">{{ $penitip->no_hp ?? $penitip->email }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-left text-sm">
                            <thead>
                                <tr class="bg-[#fcf7f1] text-xs uppercase tracking-wider text-[#8f6c4f]">
                                    <th class="px-4 py-3">Produk</th>
                                    <th class="px-4 py-3 text-center">Stok</th>
                                    <th class="px-4 py-3 text-center">Tanggal Input</th>
                                    <th class="px-4 py-3 text-center">Tanggal Kadaluarsa</th>
                                    <th class="px-4 py-3 text-center">Status</th>
                                    <th class="px-4 py-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#f1e5d8]">
                                @foreach($produkMilikPenitip as $produk)
                                @php
                                    $item = $stokAktif->get($produk->id);
                                    $now = now()->startOfDay();
                                    if (!$item) {
                                        $sisaStok = 0; $stokAwalItem = 0;
                                        $status = 'kosong'; $statusLabel = 'Stok Kosong';
                                        $statusColor = 'text-gray-600 bg-gray-100 border-gray-200';
                                    } else {
                                        $stokAwalItem = $item->jumlah;
                                        $terjualItem = \Illuminate\Support\Facades\DB::table('transaksi_details')
                                            ->join('transaksis', 'transaksis.id', '=', 'transaksi_details.transaksi_id')
                                            ->where('transaksi_details.produk_id', $item->produk_id)
                                            ->where('transaksis.created_at', '>=', $item->created_at)
                                            ->sum('transaksi_details.jumlah');
                                        $sisaStok = max($item->jumlah - $terjualItem, 0);
                                        if ($sisaStok <= 0) {
                                            $status = 'kosong'; $statusLabel = 'Stok Kosong';
                                            $statusColor = 'text-gray-600 bg-gray-100 border-gray-200';
                                        } elseif (!$item->tanggal_kadaluarsa) {
                                            $status = 'aktif'; $statusLabel = 'Aktif';
                                            $statusColor = 'text-green-700 bg-green-50 border-green-200';
                                        } else {
                                            $sisaHari = $now->diffInDays($item->tanggal_kadaluarsa, false);
                                            if ($sisaHari <= 0) {
                                                $status = 'retur'; $statusLabel = 'Retur';
                                                $statusColor = 'text-red-700 bg-red-50 border-red-200';
                                            } elseif ($sisaHari <= 5) {
                                                $status = 'segera'; $statusLabel = 'Segera Kadaluarsa';
                                                $statusColor = 'text-orange-700 bg-orange-50 border-orange-200';
                                            } else {
                                                $status = 'aktif'; $statusLabel = 'Aktif';
                                                $statusColor = 'text-green-700 bg-green-50 border-green-200';
                                            }
                                        }
                                    }
                                @endphp
                                <tr class="hover:bg-[#fcf7f1]">
                                    <td class="px-4 py-3 font-semibold text-[#3a291d]">{{ strtoupper($produk->nama_produk) }}</td>
                                    <td class="px-4 py-3 text-center font-semibold {{ $sisaStok < 5 ? 'text-red-500' : 'text-[#4b8f5e]' }}">
                                        @if($status === 'kosong') 0 Pcs @else {{ $sisaStok }} / {{ $stokAwalItem }} Pcs @endif
                                    </td>
                                    <td class="px-4 py-3 text-center text-sm text-[#6b4b34]">{{ ($item && $status !== 'kosong') ? $item->created_at->format('d/m/Y') : '-' }}</td>
                                    <td class="px-4 py-3 text-center text-sm text-[#6b4b34]">{{ ($item && $status !== 'kosong' && $item->tanggal_kadaluarsa) ? $item->tanggal_kadaluarsa->format('d/m/Y') : '-' }}</td>
                                    <td class="px-4 py-3 text-center"><span class="inline-block rounded-md border px-3 py-1 text-[11px] font-semibold uppercase {{ $statusColor }}">{{ $statusLabel }}</span></td>
                                    <td class="px-4 py-3 text-center">
                                        @if($item && $status !== 'kosong')
                                            <button type="button" onclick="openReturModal({{ $item->id }})" class="rounded-md border border-red-200 px-3 py-1.5 text-[11px] font-semibold uppercase text-red-600 hover:bg-red-50">Proses Retur</button>
                                        @else
                                            <span class="text-xs text-gray-400">-</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif
            @empty
                <div class="coffee-shell p-8 text-center text-sm text-[#8f6c4f]">Belum ada data penitip.</div>
            @endforelse
        </div>

        @else
        {{-- TAB 2: RIWAYAT RETUR --}}
        <div class="space-y-6">
            {{-- Sub-tabs: Semua Retur & Barang Hilang --}}
            @php $subTab = request('sub', 'semua'); @endphp
            <div class="flex gap-2">
                <a href="{{ route('pemilik.stok-penitip.index', ['tab' => 'riwayat', 'sub' => 'semua']) }}"
                   class="rounded-lg px-4 py-2 text-xs font-semibold {{ $subTab === 'semua' ? 'bg-[#4d3422] text-white' : 'bg-[#f2e7dc] text-[#6b4b34]' }}">
                    Semua Retur
                </a>
                <a href="{{ route('pemilik.stok-penitip.index', ['tab' => 'riwayat', 'sub' => 'hilang']) }}"
                   class="rounded-lg px-4 py-2 text-xs font-semibold {{ $subTab === 'hilang' ? 'bg-red-600 text-white' : 'bg-red-50 text-red-600' }}">
                    Barang Hilang
                </a>
            </div>

            @php
                $returData = $subTab === 'hilang'
                    ? $returHistory->where('hilang', '>', 0)
                    : $returHistory;
            @endphp

            <div class="coffee-shell overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead>
                            <tr class="bg-[#fcf7f1] text-xs uppercase tracking-wider text-[#8f6c4f]">
                                <th class="px-4 py-3">Tanggal</th>
                                <th class="px-4 py-3">Produk</th>
                                <th class="px-4 py-3 text-center">Penitip</th>
                                <th class="px-4 py-3 text-center">Stok Awal</th>
                                <th class="px-4 py-3 text-center">Terjual</th>
                                <th class="px-4 py-3 text-center">Diretur</th>
                                <th class="px-4 py-3 text-center">Hilang</th>
                                <th class="px-4 py-3 text-center">Ganti Rugi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#f1e5d8]">
                            @forelse($returData as $retur)
                            <tr class="hover:bg-[#fcf7f1]">
                                <td class="px-4 py-3 text-xs text-[#6b4b34]">{{ $retur->created_at->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-3 font-semibold text-[#3a291d]">{{ strtoupper($retur->produk->nama_produk ?? '-') }}</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="rounded-md bg-[#f1e3d4] px-2 py-1 text-[11px] font-semibold text-[#6b4b34]">{{ $retur->penitip->name ?? '-' }}</span>
                                </td>
                                <td class="px-4 py-3 text-center">{{ $retur->stok_awal }}</td>
                                <td class="px-4 py-3 text-center text-[#4b8f5e] font-semibold">{{ $retur->terjual }}</td>
                                <td class="px-4 py-3 text-center">{{ $retur->diretur }}</td>
                                <td class="px-4 py-3 text-center {{ $retur->hilang > 0 ? 'text-red-600 font-bold' : '' }}">{{ $retur->hilang }}</td>
                                <td class="px-4 py-3 text-center {{ $retur->ganti_rugi > 0 ? 'text-red-600 font-bold' : '' }}">
                                    Rp {{ number_format($retur->ganti_rugi, 0, ',', '.') }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="py-8 text-center text-sm text-[#8f6c4f]">
                                    {{ $subTab === 'hilang' ? 'Tidak ada barang hilang.' : 'Belum ada riwayat retur.' }}
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif
    </div>

    {{-- MODAL INPUT STOK --}}
    <div id="inputStokModal" class="fixed inset-0 z-50 hidden bg-black/60 backdrop-blur-sm p-4">
        <div class="mx-auto mt-16 w-full max-w-lg overflow-hidden rounded-2xl border border-[#e2cfba] bg-white shadow-2xl">
            <form action="{{ route('pemilik.stok-penitip.store') }}" method="POST">
                @csrf
                <div class="border-b border-[#ead9c8] bg-[#f6eee6] px-6 py-5">
                    <h2 class="text-xl font-semibold text-[#3a291d]">Input Stok Penitip</h2>
                </div>
                <div class="space-y-4 px-6 py-6">
                    <div>
                        <label class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Pilih Penitip</label>
                        <select id="select_penitip" class="coffee-input mt-1" onchange="filterProdukByPenitip()" required>
                            <option value="">-- Pilih Penitip --</option>
                            @foreach($penitips as $pnt)
                                <option value="{{ $pnt->id }}">{{ $pnt->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Produk</label>
                        <select name="produk_id" id="select_produk" class="coffee-input mt-1" required disabled>
                            <option value="">-- Pilih penitip dulu --</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Jumlah</label>
                        <input type="number" name="jumlah" class="coffee-input mt-1" placeholder="0" min="1" required>
                    </div>
                    <div>
                        <label class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Tanggal Kadaluarsa</label>
                        <input type="date" name="tanggal_kadaluarsa" class="coffee-input mt-1">
                    </div>
                    <div>
                        <label class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Keterangan (Opsional)</label>
                        <input type="text" name="keterangan" class="coffee-input mt-1" placeholder="Contoh: Titipan batch baru">
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3 border-t border-[#ead9c8] bg-[#fcf7f1] px-6 py-4">
                    <button type="button" onclick="document.getElementById('inputStokModal').classList.add('hidden')" class="rounded-md border border-[#d8c2ab] px-4 py-2 text-sm font-medium text-[#6b4b34]">Batal</button>
                    <button type="submit" class="coffee-btn px-5 py-2 text-sm">Simpan Stok</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL PROSES RETUR --}}
    <div id="returModal" class="fixed inset-0 z-50 hidden bg-black/60 backdrop-blur-sm p-4">
        <div class="mx-auto mt-12 w-full max-w-lg overflow-hidden rounded-2xl border border-[#e2cfba] bg-white shadow-2xl">
            <form id="retur_form" method="POST">
                @csrf
                <div class="border-b border-[#ead9c8] bg-[#f6eee6] px-6 py-5">
                    <h2 class="text-xl font-semibold text-[#3a291d]">Proses Retur Barang Penitip</h2>
                </div>
                <div class="space-y-4 px-6 py-6">
                    <div class="grid grid-cols-2 gap-3 text-sm">
                        <div>
                            <p class="text-xs font-medium uppercase text-[#8f6c4f]">Produk</p>
                            <p id="retur_produk_nama" class="font-semibold text-[#3a291d]">-</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium uppercase text-[#8f6c4f]">Penitip</p>
                            <p id="retur_penitip_nama" class="font-semibold text-[#3a291d]">-</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-3 gap-3 rounded-xl bg-[#f6eee6] p-4 text-center">
                        <div>
                            <p class="text-[10px] font-medium uppercase text-[#8f6c4f]">Stok Awal</p>
                            <p id="retur_stok_awal" class="text-lg font-bold text-[#3a291d]">0</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-medium uppercase text-[#8f6c4f]">Terjual</p>
                            <p id="retur_terjual" class="text-lg font-bold text-[#4b8f5e]">0</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-medium uppercase text-[#8f6c4f]">Sisa Seharusnya</p>
                            <p id="retur_sisa_seharusnya" class="text-lg font-bold text-[#6b4b34]">0</p>
                        </div>
                    </div>
                    <div>
                        <label class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Jumlah yang Dikembalikan</label>
                        <input type="number" name="diretur" id="retur_diretur" class="coffee-input mt-1" min="0" oninput="hitungSelisih()" required>
                    </div>
                    <div class="grid grid-cols-3 gap-3 rounded-xl border border-[#ead9c8] p-4 text-center">
                        <div>
                            <p class="text-[10px] font-medium uppercase text-[#8f6c4f]">Harga/Item</p>
                            <p id="retur_harga_penitip" class="text-sm font-semibold text-[#3a291d]">Rp 0</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-medium uppercase text-[#8f6c4f]">Hilang</p>
                            <p id="retur_hilang" class="text-lg font-bold text-red-600">0</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-medium uppercase text-[#8f6c4f]">Ganti Rugi</p>
                            <p id="retur_ganti_rugi" class="text-sm font-semibold text-[#4b8f5e]">Rp 0</p>
                        </div>
                    </div>
                    <div id="retur_warning" class="hidden rounded-lg border border-red-200 bg-red-50 p-3">
                        <p class="text-xs font-semibold text-red-700">⚠️ Ada barang hilang! Pemilik kedai wajib mengganti nominal harga barang yang hilang kepada penitip.</p>
                    </div>
                    <div>
                        <label class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Keterangan (Opsional)</label>
                        <input type="text" name="keterangan" class="coffee-input mt-1" placeholder="Contoh: Retur batch habis masa jual">
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3 border-t border-[#ead9c8] bg-[#fcf7f1] px-6 py-4">
                    <button type="button" onclick="document.getElementById('returModal').classList.add('hidden')" class="rounded-md border border-[#d8c2ab] px-4 py-2 text-sm font-medium text-[#6b4b34]">Batal</button>
                    <button type="submit" class="coffee-btn px-5 py-2 text-sm">Konfirmasi Retur</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const produkPerPenitip = @json($produkPenitip->groupBy('penitip_id')->map(fn($items) => $items->map(fn($p) => ['id' => $p->id, 'nama' => $p->nama_produk])));

        function filterProdukByPenitip() {
            const penitipId = document.getElementById('select_penitip').value;
            const produkSelect = document.getElementById('select_produk');
            produkSelect.innerHTML = '';
            if (!penitipId) { produkSelect.innerHTML = '<option value="">-- Pilih penitip dulu --</option>'; produkSelect.disabled = true; return; }
            const produks = produkPerPenitip[penitipId] || [];
            if (produks.length === 0) { produkSelect.innerHTML = '<option value="">Tidak ada produk</option>'; produkSelect.disabled = true; return; }
            produkSelect.disabled = false;
            produkSelect.innerHTML = '<option value="">-- Pilih Produk --</option>';
            produks.forEach(p => { const opt = document.createElement('option'); opt.value = p.id; opt.textContent = p.nama.toUpperCase(); produkSelect.appendChild(opt); });
        }

        function openReturModal(stokPenitipId) {
            fetch(`/pemilik/stok-penitip/${stokPenitipId}/retur-data`)
                .then(res => res.json())
                .then(data => {
                    document.getElementById('retur_produk_nama').textContent = data.produk_nama;
                    document.getElementById('retur_penitip_nama').textContent = data.penitip_nama;
                    document.getElementById('retur_stok_awal').textContent = data.stok_awal;
                    document.getElementById('retur_terjual').textContent = data.terjual;
                    document.getElementById('retur_sisa_seharusnya').textContent = data.sisa_seharusnya;
                    document.getElementById('retur_harga_penitip').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(data.harga_penitip);
                    document.getElementById('retur_form').action = `/pemilik/stok-penitip/${data.id}/retur`;
                    document.getElementById('retur_diretur').value = data.sisa_seharusnya;
                    document.getElementById('retur_diretur').max = data.sisa_seharusnya;
                    document.getElementById('retur_diretur').dataset.sisaSeharusnya = data.sisa_seharusnya;
                    document.getElementById('retur_diretur').dataset.hargaPenitip = data.harga_penitip;
                    hitungSelisih();
                    document.getElementById('returModal').classList.remove('hidden');
                });
        }

        function hitungSelisih() {
            const input = document.getElementById('retur_diretur');
            const sisaSeharusnya = parseInt(input.dataset.sisaSeharusnya) || 0;
            const hargaPenitip = parseInt(input.dataset.hargaPenitip) || 0;
            const diretur = parseInt(input.value) || 0;
            const hilang = Math.max(sisaSeharusnya - diretur, 0);
            const gantiRugi = hilang * hargaPenitip;
            document.getElementById('retur_hilang').textContent = hilang;
            const el = document.getElementById('retur_ganti_rugi');
            el.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(gantiRugi);
            if (hilang > 0) { document.getElementById('retur_warning').classList.remove('hidden'); el.classList.add('text-red-600','font-bold'); el.classList.remove('text-[#4b8f5e]'); }
            else { document.getElementById('retur_warning').classList.add('hidden'); el.classList.remove('text-red-600','font-bold'); el.classList.add('text-[#4b8f5e]'); }
        }

        document.getElementById('inputStokModal')?.addEventListener('click', function(e) { if (e.target === this) this.classList.add('hidden'); });
        document.getElementById('returModal')?.addEventListener('click', function(e) { if (e.target === this) this.classList.add('hidden'); });
    </script>

    @if (session('success'))
    <script>
        Swal.fire({ icon: 'success', title: 'Berhasil! 🎉', text: "{{ session('success') }}", showConfirmButton: false, timer: 2500, customClass: { popup: 'rounded-[2.5rem]' } });
    </script>
    @endif
</x-app-layout>
