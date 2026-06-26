<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold tracking-tight text-[#3a291d]">Dashboard Kasir</h2>
    </x-slot>

    <div class="section-stack">
        <div class="grid grid-cols-1 gap-5 xl:grid-cols-3">
        <section class="xl:col-span-2 rounded-2xl bg-[#4d3422] p-6 text-white sm:p-8 lg:p-9">
            <p class="text-xs font-medium uppercase tracking-[0.2em] text-[#e8d6c5]">Waktu Sistem</p>
            <h1 id="clock" class="mt-3 text-5xl font-bold tracking-tight sm:text-6xl">00:00:00</h1>
            <p id="date" class="mt-2 text-sm text-[#e8d6c5]">Memuat tanggal...</p>

            <div class="mt-8 grid gap-4 sm:grid-cols-2">
                <div>
                    <p class="text-xs uppercase tracking-wider text-[#d6bda5]">Petugas Aktif</p>
                    <p class="mt-1 text-base font-semibold text-white">{{ Auth::user()->name }}</p>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-wider text-[#d6bda5]">Status</p>
                    <p class="mt-1 text-base font-semibold text-[#f6dfc9]">Terkoneksi</p>
                </div>
            </div>
        </section>

        <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-1">
            <article class="coffee-card p-5 lg:p-6">
                <p class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Omzet Hari Ini</p>
                <p class="mt-2 text-2xl font-bold text-[#3a291d]">Rp {{ number_format($omzetHariIni ?? 0, 0, ',', '.') }}</p>
            </article>

            <article class="coffee-card p-5 lg:p-6">
                <p class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Total Transaksi</p>
                <p class="mt-2 text-2xl font-bold text-[#3a291d]">{{ $transaksiHariIni ?? 0 }}</p>
            </article>

            <article class="coffee-soft-card p-5 lg:p-6 sm:col-span-2 xl:col-span-1">
                <h4 class="text-sm font-semibold text-[#3a291d]">Butuh Bantuan?</h4>
                <p class="mt-2 text-sm text-[#7a5a40]">Hubungi pemilik jika ada kendala harga atau stok.</p>
                <a href="https://wa.me/628123456789" class="coffee-btn mt-4 inline-flex px-4 py-2 text-xs uppercase tracking-wider">
                    Chat Pemilik
                </a>
            </article>
        </section>
        </div>
    </div>

    <script>
        function updateClock() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            const dateString = now.toLocaleDateString('id-ID', options);

            document.getElementById('clock').textContent = `${hours}:${minutes}:${seconds}`;
            document.getElementById('date').textContent = dateString;
        }

        setInterval(updateClock, 1000);
        updateClock();
    </script>
</x-app-layout>