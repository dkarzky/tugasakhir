<x-app-layout>
    <x-slot name="header">
        <div class="flex w-full items-end justify-between">
            <div>
                <p class="mb-1 text-xs font-medium uppercase tracking-[0.25em] text-[#8f6c4f]">Stock Report</p>
                <h2 class="text-2xl font-bold tracking-tight text-[#3a291d]">Laporan Stok Keseluruhan</h2>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <div class="coffee-shell p-6">
            <form method="GET" action="{{ route('pemilik.laporan.stok') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                <div>
                    <label class="mb-2 block text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Filter</label>
                    <select name="filter_type" id="filter_type" class="coffee-input">
                        <option value="hari" {{ ($filterType ?? 'hari') === 'hari' ? 'selected' : '' }}>Per Hari</option>
                        <option value="bulan" {{ ($filterType ?? 'hari') === 'bulan' ? 'selected' : '' }}>Per Bulan</option>
                    </select>
                </div>

                <div id="tanggal_wrap">
                    <label class="mb-2 block text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ $tanggal ?? '' }}" class="coffee-input">
                </div>

                <div id="bulan_wrap">
                    <label class="mb-2 block text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Bulan</label>
                    <input type="month" name="bulan" value="{{ $bulan ?? '' }}" class="coffee-input">
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="coffee-btn flex-1 px-4 py-2.5 text-sm">Terapkan</button>
                    <a href="{{ route('pemilik.laporan.stok') }}" class="rounded-lg border border-[#d8c2ab] px-4 py-2.5 text-sm font-medium text-[#6b4b34]">Reset</a>
                </div>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="rounded-2xl bg-[#4d3422] p-6 text-white shadow-lg">
                <p class="mb-2 text-xs font-medium uppercase tracking-wider text-[#d8bfa8]">Total Stok Masuk</p>
                <h3 class="text-3xl font-semibold">{{ $totalMasuk ?? 0 }} <span class="text-sm text-[#d8bfa8]">Pcs</span></h3>
            </div>

            <div class="coffee-card p-6">
                <p class="mb-2 text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Total Stok Keluar/Retur</p>
                <h3 class="text-3xl font-semibold text-red-500">{{ $totalKeluar ?? 0 }} <span class="text-sm text-[#8f6c4f]">Pcs</span></h3>
            </div>

            <div class="coffee-soft-card p-6">
                <p class="mb-2 text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Total Aktivitas</p>
                <h3 class="text-3xl font-semibold text-[#3a291d]">{{ $totalAktivitas ?? 0 }} <span class="text-sm text-[#8f6c4f]">Log</span></h3>
            </div>
        </div>

        <div class="coffee-shell overflow-hidden">
            <div class="flex items-center justify-between border-b border-[#ead9c8] p-6">
                <h4 class="text-sm font-semibold uppercase tracking-wider text-[#6b4b34]">Detail Riwayat Log</h4>
                <div class="flex items-center gap-2 text-xs font-medium text-[#8f6c4f]">
                    <span class="h-2 w-2 rounded-full bg-[#4b8f5e]"></span>
                    Data terupdate
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-[#fcf7f1]">
                            <th class="px-6 py-4 text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Waktu Transaksi</th>
                            <th class="px-6 py-4 text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Informasi Produk</th>
                            <th class="px-6 py-4 text-xs font-medium uppercase tracking-wider text-[#8f6c4f] text-center">Tipe</th>
                            <th class="px-6 py-4 text-xs font-medium uppercase tracking-wider text-[#8f6c4f] text-right">Jumlah</th>
                            <th class="px-6 py-4 text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#f1e5d8]">
                        @forelse($allHistories as $h)
                        <tr class="hover:bg-[#fcf7f1]">
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span class="text-sm font-semibold text-[#3a291d]">{{ $h->created_at->translatedFormat('d F Y') }}</span>
                                    <span class="text-xs text-[#8f6c4f]">{{ $h->created_at->format('H:i') }} WIB</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#f1e3d4] text-xs font-semibold text-[#3a291d]">
                                        {{ substr($h->produk->nama_produk, 0, 1) }}
                                    </div>
                                    <span class="text-sm font-semibold uppercase text-[#3a291d]">
                                        {{ $h->produk->nama_produk }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @php
                                    $isMasuk = str_contains(strtoupper($h->keterangan), 'MASUK');
                                    $isRetur = str_contains(strtoupper($h->keterangan), 'RETUR');
                                @endphp
                                <span class="rounded-md px-3 py-1 text-xs font-semibold uppercase
                                    {{ $isMasuk ? 'bg-green-100 text-green-600' : ($isRetur ? 'bg-orange-100 text-orange-600' : 'bg-blue-100 text-blue-600') }}">
                                    {{ $isMasuk ? 'Masuk' : ($isRetur ? 'Retur' : 'Keluar') }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <span class="text-sm font-semibold {{ $h->jumlah > 0 ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $h->jumlah > 0 ? '+' : '' }}{{ $h->jumlah }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-xs text-[#8f6c4f] uppercase">
                                    {{ $h->keterangan }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-20 text-center">
                                <div class="flex flex-col items-center opacity-20">
                                    <span class="mb-2 text-4xl">-</span>
                                    <p class="text-xs font-medium uppercase tracking-[0.3em]">Belum ada riwayat stok</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="bg-[#fcf7f1] p-6">
                {{ $allHistories->links() }}
            </div>
        </div>
    </div>

    <style>
        /* Gaya Khusus Cetak */
        @media print {
            aside, header, button, .pagination { display: none !important; }
            main { padding: 0 !important; }
            .coffee-shell, .coffee-card, .coffee-soft-card {
                border: none !important;
                box-shadow: none !important;
                border-radius: 0 !important;
            }
        }
    </style>

    <script>
        const filterTypeEl = document.getElementById('filter_type');
        const tanggalWrap = document.getElementById('tanggal_wrap');
        const bulanWrap = document.getElementById('bulan_wrap');

        function toggleFilterInput() {
            if (!filterTypeEl || !tanggalWrap || !bulanWrap) return;
            const isHari = filterTypeEl.value === 'hari';
            tanggalWrap.style.display = isHari ? 'block' : 'none';
            bulanWrap.style.display = isHari ? 'none' : 'block';
        }

        if (filterTypeEl) {
            filterTypeEl.addEventListener('change', toggleFilterInput);
            toggleFilterInput();
        }
    </script>
</x-app-layout>