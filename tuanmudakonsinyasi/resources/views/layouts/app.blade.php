<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Tuan Muda Management') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet" />
        
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-[#3a291d] selection:bg-[#e2cfba] selection:text-[#3a291d]">
        <div class="min-h-screen p-3 sm:p-4 lg:p-6">
            <div class="mx-auto grid min-h-[calc(100vh-1.5rem)] max-w-[1520px] gap-5 lg:grid-cols-[300px_1fr] lg:gap-6">
                <aside class="hidden rounded-3xl bg-[#4d3422] p-6 text-white shadow-xl lg:flex lg:flex-col lg:p-7">
                    <div>
                        <p class="text-xs uppercase tracking-[0.25em] text-[#d8bfa8]">Kedai Tuan Muda</p>
                        <h1 class="mt-2 text-2xl font-bold tracking-tight">Store Panel</h1>
                    </div>

                    <nav class="mt-8 flex-1 space-y-6">
                        <div>
                            <p class="px-1 text-[11px] font-semibold uppercase tracking-[0.18em] text-[#d8bfa8]">Utama</p>
                            <div class="mt-2 space-y-1.5">
                                @php $isDashboard = request()->routeIs('dashboard') || request()->routeIs('*.dashboard'); @endphp
                                <a href="{{ route('dashboard') }}" class="group flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ $isDashboard ? 'bg-[#f6e6d5] text-[#3a291d]' : 'text-[#ecd9c8] hover:bg-white/10 hover:text-white' }}">
                                    <span class="text-sm font-semibold">Dashboard</span>
                                </a>

                                @if(Auth::user()->role === 'pemilik')
                                    @php $isRiwayatPenjualan = request()->routeIs('pemilik.riwayat.penjualan'); @endphp
                                    <a href="{{ route('pemilik.riwayat.penjualan') }}" class="group flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ $isRiwayatPenjualan ? 'bg-[#f6e6d5] text-[#3a291d]' : 'text-[#ecd9c8] hover:bg-white/10 hover:text-white' }}">
                                        <span class="text-sm font-semibold">Riwayat Penjualan</span>
                                    </a>
                                @endif
                            </div>
                        </div>

                        @if(Auth::user()->role === 'pemilik')
                            <div>
                                <p class="px-1 text-[11px] font-semibold uppercase tracking-[0.18em] text-[#d8bfa8]">Produk & Stok</p>
                                <div class="mt-2 space-y-1.5">
                                    @php $isUsers = request()->routeIs('pemilik.users.*'); @endphp
                                    <a href="{{ route('pemilik.users.index') }}" class="group flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ $isUsers ? 'bg-[#f6e6d5] text-[#3a291d]' : 'text-[#ecd9c8] hover:bg-white/10 hover:text-white' }}">
                                        <span class="text-sm font-semibold">Kelola User</span>
                                    </a>

                                    @php $isProduks = request()->routeIs('pemilik.produks.*'); @endphp
                                    <a href="{{ route('pemilik.produks.index') }}" class="group flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ $isProduks ? 'bg-[#f6e6d5] text-[#3a291d]' : 'text-[#ecd9c8] hover:bg-white/10 hover:text-white' }}">
                                        <span class="text-sm font-semibold">Kelola Produk</span>
                                    </a>

                                    @php $isStok = request()->routeIs('pemilik.stok.*'); @endphp
                                    <a href="{{ route('pemilik.stok.index') }}" class="group flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ $isStok ? 'bg-[#f6e6d5] text-[#3a291d]' : 'text-[#ecd9c8] hover:bg-white/10 hover:text-white' }}">
                                        <span class="text-sm font-semibold">Stok Kedai</span>
                                    </a>

                                    @php $isStokPenitip = request()->routeIs('pemilik.stok-penitip.*'); @endphp
                                    <a href="{{ route('pemilik.stok-penitip.index') }}" class="group flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ $isStokPenitip ? 'bg-[#f6e6d5] text-[#3a291d]' : 'text-[#ecd9c8] hover:bg-white/10 hover:text-white' }}">
                                        <span class="text-sm font-semibold">Stok Penitip</span>
                                    </a>

                                    @php $isLaporanStok = request()->routeIs('pemilik.laporan.stok'); @endphp
                                    <a href="{{ route('pemilik.laporan.stok') }}" class="group flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ $isLaporanStok ? 'bg-[#f6e6d5] text-[#3a291d]' : 'text-[#ecd9c8] hover:bg-white/10 hover:text-white' }}">
                                        <span class="text-sm font-semibold">Laporan Stok</span>
                                    </a>

                                    @php $isLaporanProduk = request()->routeIs('pemilik.laporan.produk'); @endphp
                                    <a href="{{ route('pemilik.laporan.produk') }}" class="group flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ $isLaporanProduk ? 'bg-[#f6e6d5] text-[#3a291d]' : 'text-[#ecd9c8] hover:bg-white/10 hover:text-white' }}">
                                        <span class="text-sm font-semibold">Laporan Produk</span>
                                    </a>
                                </div>
                            </div>

                            <div>
                                <p class="px-1 text-[11px] font-semibold uppercase tracking-[0.18em] text-[#d8bfa8]">Keuangan</p>
                                <div class="mt-2 space-y-1.5">
                                    @php $isKeuangan = request()->routeIs('pemilik.keuangan'); @endphp
                                    <a href="{{ route('pemilik.keuangan') }}" class="group flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ $isKeuangan ? 'bg-[#f6e6d5] text-[#3a291d]' : 'text-[#ecd9c8] hover:bg-white/10 hover:text-white' }}">
                                        <span class="text-sm font-semibold">Keuangan</span>
                                    </a>

                                    @php $isKonsinyasi = request()->routeIs('pemilik.konsinyasi.*'); @endphp
                                    <a href="{{ route('pemilik.konsinyasi.index') }}" class="group flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ $isKonsinyasi ? 'bg-[#f6e6d5] text-[#3a291d]' : 'text-[#ecd9c8] hover:bg-white/10 hover:text-white' }}">
                                        <span class="text-sm font-semibold">Konsinyasi</span>
                                    </a>

                                    @php $isRiwayatPayout = request()->routeIs('pemilik.payout.riwayat'); @endphp
                                    <a href="{{ route('pemilik.payout.riwayat') }}" class="group flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ $isRiwayatPayout ? 'bg-[#f6e6d5] text-[#3a291d]' : 'text-[#ecd9c8] hover:bg-white/10 hover:text-white' }}">
                                        <span class="text-sm font-semibold">Riwayat Payout</span>
                                    </a>

                                </div>
                            </div>
                        @endif

                        @if(Auth::user()->role === 'kasir')
                            <div>
                                <p class="px-1 text-[11px] font-semibold uppercase tracking-[0.18em] text-[#d8bfa8]">Operasional</p>
                                <div class="mt-2 space-y-1.5">
                                    @php $isKasirTransaksi = request()->routeIs('kasir.transaksi.*'); @endphp
                                    <a href="{{ route('kasir.transaksi.index') }}" class="group flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ $isKasirTransaksi ? 'bg-[#f6e6d5] text-[#3a291d]' : 'text-[#ecd9c8] hover:bg-white/10 hover:text-white' }}">
                                        <span class="text-sm font-semibold">Kasir Baru</span>
                                    </a>

                                    @php $isKasirLaporan = request()->routeIs('kasir.laporan.harian'); @endphp
                                    <a href="{{ route('kasir.laporan.harian') }}" class="group flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ $isKasirLaporan ? 'bg-[#f6e6d5] text-[#3a291d]' : 'text-[#ecd9c8] hover:bg-white/10 hover:text-white' }}">
                                        <span class="text-sm font-semibold">Laporan Jualan</span>
                                    </a>

                                    @php $isKasirStokKedai = request()->routeIs('kasir.stok-kedai.*'); @endphp
                                    <a href="{{ route('kasir.stok-kedai.index') }}" class="group flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ $isKasirStokKedai ? 'bg-[#f6e6d5] text-[#3a291d]' : 'text-[#ecd9c8] hover:bg-white/10 hover:text-white' }}">
                                        <span class="text-sm font-semibold">Stok Kedai</span>
                                    </a>

                                    @php $isKasirStokPenitip = request()->routeIs('kasir.stok-penitip.*'); @endphp
                                    <a href="{{ route('kasir.stok-penitip.index') }}" class="group flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ $isKasirStokPenitip ? 'bg-[#f6e6d5] text-[#3a291d]' : 'text-[#ecd9c8] hover:bg-white/10 hover:text-white' }}">
                                        <span class="text-sm font-semibold">Stok Penitip</span>
                                    </a>
                                </div>
                            </div>

                            <div class="mt-6">
                                <p class="px-1 text-[11px] font-semibold uppercase tracking-[0.18em] text-[#d8bfa8]">Keuangan</p>
                                <div class="mt-2 space-y-1.5">
                                    @php $isKonsinyasi = request()->routeIs('kasir.konsinyasi.*'); @endphp
                                    <a href="{{ route('kasir.konsinyasi.index') }}" class="group flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ $isKonsinyasi ? 'bg-[#f6e6d5] text-[#3a291d]' : 'text-[#ecd9c8] hover:bg-white/10 hover:text-white' }}">
                                        <span class="text-sm font-semibold">Konsinyasi</span>
                                    </a>

                                    @php $isRiwayatPayout = request()->routeIs('kasir.payout.riwayat'); @endphp
                                    <a href="{{ route('kasir.payout.riwayat') }}" class="group flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ $isRiwayatPayout ? 'bg-[#f6e6d5] text-[#3a291d]' : 'text-[#ecd9c8] hover:bg-white/10 hover:text-white' }}">
                                        <span class="text-sm font-semibold">Riwayat Payout</span>
                                    </a>
                                </div>
                            </div>
                        @endif
                    </nav>

                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                        <div class="flex items-center gap-3">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold">{{ Auth::user()->name }}</p>
                                <p class="text-xs uppercase tracking-wider text-[#d8bfa8]">{{ Auth::user()->role }}</p>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}" class="mt-4">
                            @csrf
                            <button type="submit" class="w-full rounded-lg border border-red-300/40 bg-red-500/10 px-3 py-2 text-xs font-semibold uppercase tracking-wider text-red-100 transition hover:bg-red-500 hover:text-white">Logout</button>
                        </form>
                    </div>
                </aside>

                <div class="flex min-w-0 flex-col gap-4 lg:gap-5">
                    <header class="coffee-shell px-4 py-4 sm:px-6 sm:py-5">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                            <div class="min-w-0 flex-1">
                                @isset($header)
                                    {{ $header }}
                                @else
                                    <h2 class="text-lg font-semibold text-[#3a291d]">Dashboard</h2>
                                @endisset
                            </div>

                            <div class="hidden items-center gap-3 rounded-xl bg-[#f6eee6] px-4 py-2 sm:flex">
                                <div>
                                    <p class="text-xs font-medium text-[#8f6c4f]">{{ now()->translatedFormat('l, d F Y') }}</p>
                                    <p class="text-xs font-semibold text-[#6b4b34]">Sistem aktif</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 lg:hidden">
                            <div class="flex gap-2 overflow-x-auto pb-1">
                                @php $isDashboard = request()->routeIs('dashboard') || request()->routeIs('*.dashboard'); @endphp
                                <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 whitespace-nowrap rounded-lg px-3 py-2 text-xs font-semibold {{ $isDashboard ? 'bg-[#4d3422] text-white' : 'bg-[#f2e7dc] text-[#6b4b34]' }}">
                                    <span>Dashboard</span>
                                </a>

                                @if(Auth::user()->role === 'pemilik')
                                    @php $isRiwayatPenjualan = request()->routeIs('pemilik.riwayat.penjualan'); @endphp
                                    <a href="{{ route('pemilik.riwayat.penjualan') }}" class="inline-flex items-center gap-2 whitespace-nowrap rounded-lg px-3 py-2 text-xs font-semibold {{ $isRiwayatPenjualan ? 'bg-[#4d3422] text-white' : 'bg-[#f2e7dc] text-[#6b4b34]' }}">
                                        <span>R. Penjualan</span>
                                    </a>
                                @endif

                                @if(Auth::user()->role === 'pemilik')
                                    @php $isUsers = request()->routeIs('pemilik.users.*'); @endphp
                                    <a href="{{ route('pemilik.users.index') }}" class="inline-flex items-center gap-2 whitespace-nowrap rounded-lg px-3 py-2 text-xs font-semibold {{ $isUsers ? 'bg-[#4d3422] text-white' : 'bg-[#f2e7dc] text-[#6b4b34]' }}">
                                        <span>User</span>
                                    </a>

                                    @php $isProduks = request()->routeIs('pemilik.produks.*'); @endphp
                                    <a href="{{ route('pemilik.produks.index') }}" class="inline-flex items-center gap-2 whitespace-nowrap rounded-lg px-3 py-2 text-xs font-semibold {{ $isProduks ? 'bg-[#4d3422] text-white' : 'bg-[#f2e7dc] text-[#6b4b34]' }}">
                                        <span>Produk</span>
                                    </a>

                                    @php $isStok = request()->routeIs('pemilik.stok.*'); @endphp
                                    <a href="{{ route('pemilik.stok.index') }}" class="inline-flex items-center gap-2 whitespace-nowrap rounded-lg px-3 py-2 text-xs font-semibold {{ $isStok ? 'bg-[#4d3422] text-white' : 'bg-[#f2e7dc] text-[#6b4b34]' }}">
                                        <span>Stok</span>
                                    </a>

                                    @php $isLaporanStok = request()->routeIs('pemilik.laporan.stok'); @endphp
                                    <a href="{{ route('pemilik.laporan.stok') }}" class="inline-flex items-center gap-2 whitespace-nowrap rounded-lg px-3 py-2 text-xs font-semibold {{ $isLaporanStok ? 'bg-[#4d3422] text-white' : 'bg-[#f2e7dc] text-[#6b4b34]' }}">
                                        <span>Laporan</span>
                                    </a>

                                    @php $isLaporanProduk = request()->routeIs('pemilik.laporan.produk'); @endphp
                                    <a href="{{ route('pemilik.laporan.produk') }}" class="inline-flex items-center gap-2 whitespace-nowrap rounded-lg px-3 py-2 text-xs font-semibold {{ $isLaporanProduk ? 'bg-[#4d3422] text-white' : 'bg-[#f2e7dc] text-[#6b4b34]' }}">
                                        <span>Lap. Produk</span>
                                    </a>

                                    @php $isKeuangan = request()->routeIs('pemilik.keuangan'); @endphp
                                    <a href="{{ route('pemilik.keuangan') }}" class="inline-flex items-center gap-2 whitespace-nowrap rounded-lg px-3 py-2 text-xs font-semibold {{ $isKeuangan ? 'bg-[#4d3422] text-white' : 'bg-[#f2e7dc] text-[#6b4b34]' }}">
                                        <span>Keuangan</span>
                                    </a>

                                    @php $isKonsinyasi = request()->routeIs('pemilik.konsinyasi.*'); @endphp
                                    <a href="{{ route('pemilik.konsinyasi.index') }}" class="inline-flex items-center gap-2 whitespace-nowrap rounded-lg px-3 py-2 text-xs font-semibold {{ $isKonsinyasi ? 'bg-[#4d3422] text-white' : 'bg-[#f2e7dc] text-[#6b4b34]' }}">
                                        <span>Konsinyasi</span>
                                    </a>

                                    @php $isRiwayatPayout = request()->routeIs('pemilik.payout.riwayat'); @endphp
                                    <a href="{{ route('pemilik.payout.riwayat') }}" class="inline-flex items-center gap-2 whitespace-nowrap rounded-lg px-3 py-2 text-xs font-semibold {{ $isRiwayatPayout ? 'bg-[#4d3422] text-white' : 'bg-[#f2e7dc] text-[#6b4b34]' }}">
                                        <span>Payout</span>
                                    </a>

                                @endif

                                @if(Auth::user()->role === 'kasir')
                                    @php $isKasirTransaksi = request()->routeIs('kasir.transaksi.*'); @endphp
                                    <a href="{{ route('kasir.transaksi.index') }}" class="inline-flex items-center gap-2 whitespace-nowrap rounded-lg px-3 py-2 text-xs font-semibold {{ $isKasirTransaksi ? 'bg-[#4d3422] text-white' : 'bg-[#f2e7dc] text-[#6b4b34]' }}">
                                        <span>Kasir</span>
                                    </a>

                                    @php $isKasirLaporan = request()->routeIs('kasir.laporan.harian'); @endphp
                                    <a href="{{ route('kasir.laporan.harian') }}" class="inline-flex items-center gap-2 whitespace-nowrap rounded-lg px-3 py-2 text-xs font-semibold {{ $isKasirLaporan ? 'bg-[#4d3422] text-white' : 'bg-[#f2e7dc] text-[#6b4b34]' }}">
                                        <span>Laporan</span>
                                    </a>

                                    @php $isKonsinyasi = request()->routeIs('kasir.konsinyasi.*'); @endphp
                                    <a href="{{ route('kasir.konsinyasi.index') }}" class="inline-flex items-center gap-2 whitespace-nowrap rounded-lg px-3 py-2 text-xs font-semibold {{ $isKonsinyasi ? 'bg-[#4d3422] text-white' : 'bg-[#f2e7dc] text-[#6b4b34]' }}">
                                        <span>Konsinyasi</span>
                                    </a>

                                    @php $isRiwayatPayout = request()->routeIs('kasir.payout.riwayat'); @endphp
                                    <a href="{{ route('kasir.payout.riwayat') }}" class="inline-flex items-center gap-2 whitespace-nowrap rounded-lg px-3 py-2 text-xs font-semibold {{ $isRiwayatPayout ? 'bg-[#4d3422] text-white' : 'bg-[#f2e7dc] text-[#6b4b34]' }}">
                                        <span>Payout</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </header>

                    <main class="min-h-0 flex-1">
                        <div class="coffee-shell h-full p-4 sm:p-6 lg:p-7">
                            {{ $slot }}
                        </div>
                    </main>
                </div>
            </div>
        </div>

        @if(session('success'))
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: "{{ session('success') }}",
                    showConfirmButton: false,
                    timer: 2000,
                    customClass: { popup: 'rounded-[2.5rem]' }
                });
            </script>
        @endif

        @if(session('error'))
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Ups!',
                    text: "{{ session('error') }}",
                    confirmButtonColor: '#2D2727',
                    customClass: { popup: 'rounded-[2.5rem]' }
                });
            </script>
        @endif
    </body>
</html>