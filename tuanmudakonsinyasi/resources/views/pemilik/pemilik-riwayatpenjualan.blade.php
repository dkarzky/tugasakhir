<x-app-layout>
	<x-slot name="header">
		<div>
			<h2 class="text-2xl font-bold tracking-tight text-[#3a291d]">Riwayat Penjualan</h2>
			<p class="mt-1 text-sm text-[#7a5a40]">Filter transaksi berdasarkan hari atau bulan.</p>
		</div>
	</x-slot>

	<div class="space-y-6">

		{{-- TAB NAVIGATION --}}
		<div class="flex border-b border-[#d8bfa8]">
			<a href="{{ route('pemilik.riwayat.penjualan', array_merge(request()->query(), ['tab' => 'pemilik'])) }}"
			   class="px-6 py-3 text-sm font-semibold border-b-2 transition {{ $tab === 'pemilik' ? 'border-[#4d3422] text-[#3a291d]' : 'border-transparent text-[#8f6c4f] hover:text-[#3a291d] hover:border-[#d8bfa8]' }}">
				Penjualan Pemilik
			</a>
			<a href="{{ route('pemilik.riwayat.penjualan', array_merge(request()->query(), ['tab' => 'penitip'])) }}"
			   class="px-6 py-3 text-sm font-semibold border-b-2 transition {{ $tab === 'penitip' ? 'border-[#4d3422] text-[#3a291d]' : 'border-transparent text-[#8f6c4f] hover:text-[#3a291d] hover:border-[#d8bfa8]' }}">
				Penjualan Penitip
			</a>
		</div>

		{{-- SUMMARY CARDS --}}
		<div class="grid grid-cols-1 gap-4 md:grid-cols-2">
			<article class="coffee-card p-5">
				<p class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Jumlah Transaksi</p>
				<p class="mt-3 text-2xl font-semibold text-[#3a291d]">
					{{ $tab === 'pemilik' ? $jumlahTransaksiPemilik : $jumlahTransaksiPenitip }} transaksi
				</p>
			</article>

			<article class="coffee-card p-5">
				<p class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Total Penjualan</p>
				<p class="mt-3 text-2xl font-semibold text-[#3a291d]">
					Rp {{ number_format($tab === 'pemilik' ? $totalPenjualanPemilik : $totalPenjualanPenitip, 0, ',', '.') }}
				</p>
			</article>
		</div>

		{{-- FILTER & TABLE --}}
		<section class="coffee-shell overflow-hidden">
			<div class="border-b border-[#ead9c8] bg-[#fcf7f1] p-6">
				<form method="GET" action="{{ route('pemilik.riwayat.penjualan') }}" class="grid grid-cols-1 gap-4 md:grid-cols-4 md:items-end">
					<input type="hidden" name="tab" value="{{ $tab }}">
					<div>
						<label for="filter" class="mb-2 block text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Mode Filter</label>
						<select id="filter" name="filter" class="w-full rounded-lg border-[#d8bfa8] text-sm focus:border-[#8f6c4f] focus:ring-[#8f6c4f]">
							<option value="hari" {{ $filterMode === 'hari' ? 'selected' : '' }}>Harian</option>
							<option value="bulan" {{ $filterMode === 'bulan' ? 'selected' : '' }}>Bulanan</option>
						</select>
					</div>

					<div id="tanggal_wrap">
						<label for="tanggal" class="mb-2 block text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Tanggal</label>
						<input
							id="tanggal"
							name="tanggal"
							type="date"
							value="{{ $selectedDate }}"
							class="w-full rounded-lg border-[#d8bfa8] text-sm focus:border-[#8f6c4f] focus:ring-[#8f6c4f]"
						>
					</div>

					<div id="bulan_wrap">
						<label for="bulan" class="mb-2 block text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Bulan</label>
						<input
							id="bulan"
							name="bulan"
							type="month"
							value="{{ $selectedMonth }}"
							class="w-full rounded-lg border-[#d8bfa8] text-sm focus:border-[#8f6c4f] focus:ring-[#8f6c4f]"
						>
					</div>

					<div class="flex gap-2">
						<button type="submit" class="inline-flex w-full items-center justify-center rounded-lg bg-[#4d3422] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#3a291d]">
							Terapkan
						</button>
					</div>
				</form>
			</div>

			<div class="overflow-x-auto">
				<table class="min-w-full text-left text-sm">
					<thead>
						<tr class="bg-[#fcf7f1]">
							<th class="px-6 py-4 text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Tanggal</th>
							<th class="px-6 py-4 text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Kode Transaksi</th>
							<th class="px-6 py-4 text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Metode Bayar</th>
							<th class="px-6 py-4 text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Total</th>
							@if($tab === 'penitip')
								<th class="px-6 py-4 text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Penitip</th>
							@endif
						</tr>
					</thead>
					<tbody class="divide-y divide-[#f1e5d8]">
						@forelse($riwayatPenjualan as $trx)
							<tr class="hover:bg-[#fcf7f1]">
								<td class="px-6 py-4 text-sm text-[#6b4b34]">{{ $trx->created_at->format('d/m/Y H:i') }}</td>
								<td class="px-6 py-4 text-sm font-semibold text-[#3a291d]">{{ $trx->kode_transaksi }}</td>
								<td class="px-6 py-4 text-sm text-[#6b4b34]">{{ strtoupper($trx->metode_pembayaran ?? '-') }}</td>
								<td class="px-6 py-4 text-sm font-semibold text-[#3a291d]">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
								@if($tab === 'penitip')
									<td class="px-6 py-4 text-sm text-[#6b4b34]">
										@php
											$penitipNames = $trx->details->map(function($d) {
												return $d->produk->penitip->name ?? null;
											})->filter()->unique()->implode(', ');
										@endphp
										{{ $penitipNames ?: '-' }}
									</td>
								@endif
							</tr>
						@empty
							<tr>
								<td colspan="{{ $tab === 'penitip' ? 5 : 4 }}" class="px-6 py-8 text-center text-sm text-[#7a5a40]">Belum ada data penjualan pada filter ini.</td>
							</tr>
						@endforelse
					</tbody>
				</table>
			</div>

			<div class="bg-[#fcf7f1] p-6">
				{{ $riwayatPenjualan->links() }}
			</div>
		</section>
	</div>

	<script>
		const filterEl = document.getElementById('filter');
		const tanggalWrap = document.getElementById('tanggal_wrap');
		const bulanWrap = document.getElementById('bulan_wrap');
		const tanggalInput = document.getElementById('tanggal');
		const bulanInput = document.getElementById('bulan');

		function toggleRiwayatFilterInput() {
			if (!filterEl || !tanggalWrap || !bulanWrap || !tanggalInput || !bulanInput) return;
			const isHari = filterEl.value === 'hari';

			tanggalWrap.style.display = isHari ? 'block' : 'none';
			bulanWrap.style.display = isHari ? 'none' : 'block';

			tanggalInput.disabled = !isHari;
			bulanInput.disabled = isHari;
		}

		if (filterEl) {
			filterEl.addEventListener('change', toggleRiwayatFilterInput);
			toggleRiwayatFilterInput();
		}
	</script>
</x-app-layout>
