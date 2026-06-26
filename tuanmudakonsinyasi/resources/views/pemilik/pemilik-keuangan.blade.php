<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-[#3a291d]">Keuangan</h2>
            <p class="mt-1 text-sm text-[#7a5a40]">Laba rugi berdasarkan barang terjual dan margin keuntungan.</p>
        </div>
    </x-slot>

    <div class="space-y-6">
        {{-- FILTER --}}
        <section class="coffee-shell border border-[#ead9c8] bg-[#fcf7f1] p-6">
            <form method="GET" action="{{ route('pemilik.keuangan') }}" class="grid grid-cols-1 gap-4 md:grid-cols-4 md:items-end">
                <div>
                    <label for="filter" class="mb-2 block text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Mode Filter</label>
                    <select id="filter" name="filter" class="w-full rounded-lg border-[#d8bfa8] text-sm focus:border-[#8f6c4f] focus:ring-[#8f6c4f]">
                        <option value="hari" {{ $filterMode === 'hari' ? 'selected' : '' }}>Harian</option>
                        <option value="bulan" {{ $filterMode === 'bulan' ? 'selected' : '' }}>Bulanan</option>
                    </select>
                </div>
                <div id="tanggal_wrap">
                    <label for="tanggal" class="mb-2 block text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Tanggal</label>
                    <input id="tanggal" name="tanggal" type="date" value="{{ $selectedDate }}" class="w-full rounded-lg border-[#d8bfa8] text-sm focus:border-[#8f6c4f] focus:ring-[#8f6c4f]">
                </div>
                <div id="bulan_wrap">
                    <label for="bulan" class="mb-2 block text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Bulan</label>
                    <input id="bulan" name="bulan" type="month" value="{{ $selectedMonth }}" class="w-full rounded-lg border-[#d8bfa8] text-sm focus:border-[#8f6c4f] focus:ring-[#8f6c4f]">
                </div>
                <div>
                    <button type="submit" class="inline-flex w-full items-center justify-center rounded-lg bg-[#4d3422] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#3a291d]">Terapkan</button>
                </div>
            </form>
        </section>

        {{-- CARDS --}}
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-5">
            <article class="coffee-card p-5">
                <p class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Total Omzet</p>
                <p class="mt-3 text-xl font-semibold text-[#3a291d]">Rp {{ number_format($omzetTotal, 0, ',', '.') }}</p>
                <p class="mt-1 text-xs text-[#7a5a40]">Semua penjualan periode ini</p>
            </article>

            <article class="coffee-card p-5">
                <p class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Laba Produk Kedai</p>
                <p class="mt-3 text-xl font-semibold text-[#4b8f5e]">Rp {{ number_format($labaKedai, 0, ',', '.') }}</p>
                <p class="mt-1 text-xs text-[#7a5a40]">Margin × qty terjual</p>
            </article>

            <article class="coffee-card p-5">
                <p class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Laba Konsinyasi</p>
                <p class="mt-3 text-xl font-semibold text-[#4b8f5e]">Rp {{ number_format($labaKonsinyasi, 0, ',', '.') }}</p>
                <p class="mt-1 text-xs text-[#7a5a40]">Komisi × qty penitip terjual</p>
            </article>

            <article class="coffee-card p-5 {{ $totalGantiRugi > 0 ? 'border-red-200 bg-red-50' : '' }}">
                <p class="text-xs font-medium uppercase tracking-wider {{ $totalGantiRugi > 0 ? 'text-red-600' : 'text-[#8f6c4f]' }}">Ganti Rugi Hilang</p>
                <p class="mt-3 text-xl font-semibold {{ $totalGantiRugi > 0 ? 'text-red-600' : 'text-[#3a291d]' }}">- Rp {{ number_format($totalGantiRugi, 0, ',', '.') }}</p>
                <p class="mt-1 text-xs {{ $totalGantiRugi > 0 ? 'text-red-500' : 'text-[#7a5a40]' }}">Barang hilang penitip</p>
            </article>

            <article class="rounded-2xl p-5 shadow-lg {{ $labaBersih >= 0 ? 'bg-[#4d3422] text-white' : 'bg-red-700 text-white' }}">
                <p class="text-xs font-medium uppercase tracking-wider {{ $labaBersih >= 0 ? 'text-[#d8bfa8]' : 'text-red-200' }}">Laba Bersih</p>
                <p class="mt-3 text-xl font-semibold">Rp {{ number_format($labaBersih, 0, ',', '.') }}</p>
                <p class="mt-1 text-xs {{ $labaBersih >= 0 ? 'text-[#d8bfa8]' : 'text-red-200' }}">Kedai + Konsinyasi - Ganti Rugi</p>
            </article>
        </div>

        {{-- DETAIL PRODUK TERJUAL --}}
        <div class="coffee-shell overflow-hidden">
            <div class="border-b border-[#ead9c8] p-6">
                <h4 class="text-sm font-semibold uppercase tracking-wider text-[#6b4b34]">Detail Produk Terjual & Margin</h4>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead>
                        <tr class="bg-[#fcf7f1]">
                            <th class="px-6 py-4 text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Produk</th>
                            <th class="px-6 py-4 text-xs font-medium uppercase tracking-wider text-[#8f6c4f] text-center">Tipe</th>
                            <th class="px-6 py-4 text-xs font-medium uppercase tracking-wider text-[#8f6c4f] text-center">Qty Terjual</th>
                            <th class="px-6 py-4 text-xs font-medium uppercase tracking-wider text-[#8f6c4f] text-center">Total Omzet</th>
                            <th class="px-6 py-4 text-xs font-medium uppercase tracking-wider text-[#8f6c4f] text-center">Total Laba</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#f1e5d8]">
                        @forelse($detailProduk as $dp)
                        <tr class="hover:bg-[#fcf7f1]">
                            <td class="px-6 py-4 font-semibold text-[#3a291d]">{{ strtoupper($dp->nama_produk) }}</td>
                            <td class="px-6 py-4 text-center">
                                <span class="rounded-md border px-3 py-1 text-[11px] font-semibold uppercase {{ $dp->pemilik_role === 'pemilik' ? 'border-blue-200 text-blue-600 bg-blue-50' : 'border-amber-200 text-amber-700 bg-amber-50' }}">
                                    {{ $dp->pemilik_role === 'pemilik' ? 'Kedai' : 'Penitip' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center font-semibold text-[#3a291d]">{{ $dp->total_qty }}</td>
                            <td class="px-6 py-4 text-center text-[#6b4b34]">Rp {{ number_format($dp->total_omzet, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-center font-semibold text-[#4b8f5e]">Rp {{ number_format($dp->total_laba, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-sm text-[#7a5a40]">Belum ada penjualan pada periode ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        const filterEl = document.getElementById('filter');
        const tanggalWrap = document.getElementById('tanggal_wrap');
        const bulanWrap = document.getElementById('bulan_wrap');
        const tanggalInput = document.getElementById('tanggal');
        const bulanInput = document.getElementById('bulan');

        function toggleKeuanganFilterInput() {
            if (!filterEl || !tanggalWrap || !bulanWrap) return;
            const isHari = filterEl.value === 'hari';
            tanggalWrap.style.display = isHari ? 'block' : 'none';
            bulanWrap.style.display = isHari ? 'none' : 'block';
            if (tanggalInput) tanggalInput.disabled = !isHari;
            if (bulanInput) bulanInput.disabled = isHari;
        }

        if (filterEl) {
            filterEl.addEventListener('change', toggleKeuanganFilterInput);
            toggleKeuanganFilterInput();
        }
    </script>
</x-app-layout>
