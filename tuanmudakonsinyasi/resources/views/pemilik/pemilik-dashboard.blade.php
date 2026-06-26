<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold tracking-tight text-[#3a291d]">Dashboard Pemilik</h2>
    </x-slot>

    <div class="space-y-5">
        <section class="rounded-3xl bg-white p-6 text-[#3a291d] shadow-lg sm:p-8">
            <p class="text-xs font-semibold uppercase tracking-[0.3em] text-[#8f6c4f]">Selamat Datang</p>
            <h3 class="mt-3 text-3xl font-bold sm:text-4xl">Halo Owner</h3>
            <p class="mt-2 text-sm text-[#7a5a40]">Ringkasan performa toko hari ini.</p>
        </section>

        <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
            <section class="rounded-3xl bg-[#4d3422] p-6 text-white shadow-lg sm:p-8">
                <p class="text-xs font-semibold uppercase tracking-[0.3em] text-[#e8d6c5]">Omset Hari Ini</p>
                <h3 class="mt-4 text-3xl font-bold sm:text-4xl">Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</h3>
                <p class="mt-2 text-sm text-[#e8d6c5]">Total transaksi yang tercatat hari ini.</p>
            </section>

            <section class="rounded-3xl bg-[#f7efe7] p-6 text-[#3a291d] shadow-lg sm:p-8">
                <p class="text-xs font-semibold uppercase tracking-[0.3em] text-[#8f6c4f]">Produk Terjual Hari Ini</p>
                <h3 class="mt-4 text-3xl font-bold sm:text-4xl">{{ $terjualHariIni }} unit</h3>
                <p class="mt-2 text-sm text-[#7a5a40]">Total item yang keluar dari stok hari ini.</p>
            </section>
        </div>

        <section class="rounded-3xl bg-white p-6 text-[#3a291d] shadow-lg sm:p-8">
            <p class="text-xs font-semibold uppercase tracking-[0.3em] text-[#8f6c4f]">Produk Terlaris Hari Ini</p>
            <h3 class="mt-4 text-2xl font-bold sm:text-3xl">{{ $produkTerlarisHariIniNama }}</h3>
            <p class="mt-3 text-base font-semibold text-[#4d3422]">{{ $produkTerlarisHariIniQty }} unit terjual</p>
        </section>
    </div>
</x-app-layout>