<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col">
            <h2 class="text-2xl font-bold text-[#3a291d]">Riwayat Payout</h2>
            <p class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Catatan pembayaran kepada mitra penitip</p>
        </div>
    </x-slot>

    <div class="space-y-6">
        <div>
            <div class="coffee-shell p-6">
                <form method="GET" action="{{ route('pemilik.payout.riwayat') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
                    <div>
                        <label class="mb-2 block text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Filter</label>
                        <select name="filter_type" id="filter_type" class="coffee-input">
                            <option value="hari" {{ ($filterType ?? 'hari') === 'hari' ? 'selected' : '' }}>Per Hari</option>
                            <option value="bulan" {{ ($filterType ?? 'hari') === 'bulan' ? 'selected' : '' }}>Per Bulan</option>
                        </select>
                    </div>

                    <div id="tanggal_wrap">
                        <label class="mb-2 block text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Tanggal</label>
                        <input type="date" id="tanggal" name="tanggal" value="{{ $tanggal ?? '' }}" class="coffee-input">
                    </div>

                    <div id="bulan_wrap">
                        <label class="mb-2 block text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Bulan</label>
                        <input type="month" id="bulan" name="bulan" value="{{ $bulan ?? '' }}" class="coffee-input">
                    </div>

                    <div>
                        <label class="mb-2 block text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Penitip</label>
                        <select name="penitip_id" class="coffee-input">
                            <option value="">Semua Penitip</option>
                            @foreach(($penitips ?? collect()) as $penitip)
                                <option value="{{ $penitip->id }}" {{ (string)($penitipId ?? '') === (string)$penitip->id ? 'selected' : '' }}>
                                    {{ $penitip->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex gap-2">
                        <button type="submit" class="coffee-btn flex-1 px-4 py-2.5 text-sm">Terapkan</button>
                        <a href="{{ route('pemilik.payout.riwayat') }}" class="rounded-lg border border-[#d8c2ab] px-4 py-2.5 text-sm font-medium text-[#6b4b34]">Reset</a>
                    </div>
                </form>
            </div>

            <div class="mt-4 rounded-2xl bg-[#4d3422] p-6 text-white shadow-lg">
                <p class="mb-2 text-xs font-medium uppercase tracking-wider text-[#d8bfa8]">Total Dana Keluar (Payout)</p>
                <h3 class="text-3xl font-semibold">Rp {{ number_format($totalPayout ?? 0, 0, ',', '.') }}</h3>
            </div>

            <div class="coffee-shell mt-4 overflow-hidden">
                <table class="min-w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-[#ead9c8] bg-[#fcf7f1]">
                            <th class="px-4 py-4 text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Tanggal</th>
                            <th class="px-4 py-4 text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Nama Penitip</th>
                            <th class="px-4 py-4 text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Nominal</th>
                            <th class="px-4 py-4 text-xs font-medium uppercase tracking-wider text-[#8f6c4f] text-right">Dokumen</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#f1e5d8]">
                        {{-- Ganti $riwayat menjadi $riwayats sesuai compact di Controller --}}
                        @forelse($riwayats as $r)
                        <tr class="hover:bg-[#fcf7f1]">
                            <td class="px-4 py-4">
                                <p class="text-sm font-semibold text-[#3a291d]">
                                    {{ \Carbon\Carbon::parse($r->tanggal_bayar)->translatedFormat('d M Y') }}
                                </p>
                                <p class="text-xs text-[#8f6c4f]">{{ \Carbon\Carbon::parse($r->tanggal_bayar)->format('H:i') }} WIB</p>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#f1e3d4] text-xs font-semibold text-[#3a291d]">
                                        {{ substr($r->penitip->name, 0, 1) }}
                                    </div>
                                    <span class="text-sm font-semibold uppercase text-[#3a291d]">{{ $r->penitip->name }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                <p class="text-sm font-semibold text-green-600">Rp {{ number_format($r->nominal_payout, 0, ',', '.') }}</p>
                            </td>
                            <td class="px-4 py-4 text-right">
                            @if($r->bukti_pembayaran)
                                <a href="{{ route('pemilik.payout.bukti', $r) }}" target="_blank" 
                                class="inline-flex items-center gap-2 rounded-lg bg-[#f1e3d4] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-[#6b4b34] hover:bg-[#e2cfba]">
                                    Lihat Bukti
                                </a>
                            @else
                                <span class="text-xs font-medium text-[#b39c86] uppercase">Tanpa Bukti</span>
                            @endif
                        </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-16 text-center">
                                <p class="mb-2 text-4xl opacity-40">-</p>
                                <p class="text-xs font-medium uppercase tracking-[0.2em] text-[#8f6c4f]">Belum ada data riwayat pembayaran</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $riwayats->links() }}
            </div>
        </div>
    </div>

    <script>
        const filterTypeEl = document.getElementById('filter_type');
        const tanggalWrap = document.getElementById('tanggal_wrap');
        const bulanWrap = document.getElementById('bulan_wrap');
        const tanggalInput = document.getElementById('tanggal');
        const bulanInput = document.getElementById('bulan');

        function toggleFilterInput() {
            if (!filterTypeEl || !tanggalWrap || !bulanWrap || !tanggalInput || !bulanInput) return;
            const isHari = filterTypeEl.value === 'hari';
            tanggalWrap.style.display = isHari ? 'block' : 'none';
            bulanWrap.style.display = isHari ? 'none' : 'block';
            tanggalInput.disabled = !isHari;
            bulanInput.disabled = isHari;
        }

        if (filterTypeEl) {
            filterTypeEl.addEventListener('change', toggleFilterInput);
            toggleFilterInput();
        }
    </script>
</x-app-layout>