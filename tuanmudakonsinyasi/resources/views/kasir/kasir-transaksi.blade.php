<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-[#3a291d]">Point of Sale</h2>
    </x-slot>

    <div class="mb-4 flex flex-wrap items-center gap-3">
        <input type="text" id="searchProduct" placeholder="Cari menu..." class="coffee-input w-full max-w-xs">
        <div class="flex gap-2 overflow-x-auto" id="kategoriFilter">
            <button type="button" onclick="filterKategori('semua')" class="kategori-btn rounded-lg px-4 py-2 text-xs font-semibold bg-[#4d3422] text-white" data-kategori="semua">Semua</button>
            @foreach($kategoris as $kat)
            <button type="button" onclick="filterKategori('{{ $kat }}')" class="kategori-btn rounded-lg px-4 py-2 text-xs font-semibold bg-[#f2e7dc] text-[#6b4b34]" data-kategori="{{ $kat }}">{{ ucfirst($kat) }}</button>
            @endforeach
        </div>
    </div>

    <div class="flex h-[calc(100vh-240px)] flex-col gap-6 lg:flex-row">
        <div class="flex-1 overflow-y-auto pr-2 custom-scrollbar">
            <div class="grid grid-cols-2 gap-4 md:grid-cols-3" id="productGrid">
                @foreach($produks as $p)
                <button onclick="addToCartFromButton(this)"
                    data-id="{{ $p->id }}"
                    data-nama="{{ $p->nama_produk }}"
                    data-harga="{{ $p->harga }}"
                    data-stok="{{ $p->total_stok ?? 999 }}"
                    data-search="{{ strtolower($p->nama_produk) }}"
                    data-kategori="{{ $p->kategori }}"
                    class="product-card coffee-card group flex h-full flex-col p-4 text-left transition hover:-translate-y-0.5 {{ ($p->total_stok ?? 1) <= 0 ? 'opacity-50 cursor-not-allowed grayscale' : '' }}"
                    {{ ($p->total_stok ?? 1) <= 0 ? 'disabled' : '' }}>
                    
                    <div class="relative mb-4 h-32 w-full overflow-hidden rounded-xl bg-[#f6eee6]">
                        @if($p->foto) 
                            <img src="{{ asset('storage/' . $p->foto) }}" class="w-full h-full object-cover">
                        @else
                            <div class="flex h-full w-full items-center justify-center bg-[#fdf8f6] text-[#b38a67]">
                                <span class="text-4xl font-bold uppercase">{{ substr($p->nama_produk, 0, 1) }}</span>
                            </div>
                        @endif
                        <div class="absolute top-2 right-2">
                            <span class="rounded-full px-2 py-1 text-[10px] font-medium {{ ($p->total_stok ?? 0) < 5 ? 'bg-red-500 text-white' : 'bg-[#4b8f5e] text-white' }}">
                                Stok: {{ $p->total_stok ?? 0 }}
                            </span>
                        </div>
                    </div>

                    <div class="flex-1 px-2">
                        <span class="text-[10px] font-medium uppercase tracking-wider text-[#8f6c4f]">{{ $p->user->name }}</span>
                        <p class="mt-1 font-semibold uppercase leading-tight text-[#3a291d] group-hover:text-[#6b4b34]">
                            {{ $p->nama_produk }}
                        </p>
                    </div>

                    <div class="mt-4 flex items-center justify-between border-t border-[#ead9c8] px-2 pt-3">
                        <p class="text-sm font-semibold text-[#3a291d]">
                            Rp {{ number_format($p->harga, 0, ',', '.') }}
                        </p>
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-[#e2cfba] text-[#3a291d] opacity-0 transition-opacity group-hover:opacity-100">
                            +
                        </span>
                    </div>
                </button>
                @endforeach
            </div>
        </div>

        <div class="w-full lg:w-[400px] rounded-2xl bg-[#4d3422] p-6 text-white shadow-xl">
            <div class="relative z-10 flex flex-col h-full">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-lg font-semibold">Pesanan</h3>
                    <button onclick="clearCart()" class="text-xs font-medium uppercase text-[#d7c2ae] hover:text-white transition-colors">Kosongkan</button>
                </div>

                <div id="cartContent" class="flex-1 overflow-y-auto space-y-4 mb-8 pr-2 custom-scrollbar">
                    <div class="text-center py-20 opacity-20">
                        <p class="text-5xl mb-4">-</p>
                        <p class="text-[11px] font-medium uppercase tracking-[0.2em]">Belum ada pesanan</p>
                    </div>
                </div>

                <div class="border-t border-white/10 pt-6 space-y-6">
                    <div class="space-y-2">
                        <div class="flex justify-between text-[#d7c2ae] font-medium text-xs uppercase tracking-widest">
                            <span>Subtotal</span>
                            <span id="subtotalDisplay">Rp 0</span>
                        </div>
                        <div class="flex justify-between items-end">
                            <p class="text-[11px] font-medium text-[#e8d6c5] uppercase tracking-widest">Total Tagihan</p>
                            <p id="totalDisplay" class="text-3xl font-semibold text-white">Rp 0</p>
                        </div>
                    </div>

                    <form action="{{ route('kasir.transaksi.store') }}" method="POST" id="formTransaksi">
                        @csrf
                        <input type="hidden" name="items" id="itemsInput">
                        <input type="hidden" name="total_harga" id="totalInput">
                        
                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div class="col-span-2">
                                <label class="text-[11px] font-medium text-[#d7c2ae] uppercase tracking-wider">Metode Bayar</label>
                                <select name="metode_pembayaran" id="metodeSelect" class="mt-1 w-full rounded-lg border border-white/20 bg-white/10 px-3 py-2 text-sm font-medium text-white" required>
                                    <option value="CASH" selected class="text-black">💵 TUNAI / CASH</option>
                                    <option value="QRIS" class="text-black">📱 QRIS / TRANSFER</option>
                                </select>
                            </div>

                            <div class="col-span-2">
                                <label class="text-[11px] font-medium text-[#d7c2ae] uppercase tracking-wider">Nominal Bayar</label>
                                <div class="relative mt-1">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 font-semibold text-[#e8d6c5] text-lg">Rp</span>
                                    <input type="text" name="bayar" id="bayarInput" required
                                        onkeyup="formatRupiah(this)"
                                        class="w-full rounded-lg border border-white/20 bg-white/10 py-3 pl-12 pr-4 text-2xl font-semibold text-white placeholder:text-white/25" 
                                        placeholder="0">
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="w-full rounded-lg bg-[#e2cfba] py-3 text-sm font-semibold uppercase tracking-wider text-[#3a291d] transition hover:bg-[#eddcc9]">
                            Selesaikan Pembayaran
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div id="modalTransaksi" class="fixed inset-0 z-[100] hidden flex items-center justify-center p-4 bg-black/80 backdrop-blur-md">
        <div class="bg-white rounded-[3rem] w-full max-w-lg overflow-hidden shadow-2xl border-4 border-[#2D2727]">
            <div class="p-8">
                <div class="text-center mb-6">
                    <div class="mb-2 inline-block rounded-full bg-[#f2e4d6] px-4 py-1 text-[11px] font-medium uppercase tracking-[0.2em] text-[#6b4b34]">Konfirmasi Pesanan</div>
                    <h3 class="text-2xl font-semibold text-[#3a291d]">Ringkasan Transaksi</h3>
                </div>

                <div class="space-y-4 mb-6">
                    <div class="flex justify-between items-center bg-gray-100 p-4 rounded-2xl">
                        <span class="text-[10px] font-black text-gray-400 uppercase">Metode Pembayaran</span>
                        <span id="modalMetode" class="font-black text-[#2D2727] text-sm italic">CASH</span>
                    </div>

                    <div class="bg-gray-50 rounded-2xl p-5 border border-dashed border-gray-300">
                        <p class="text-[10px] font-black text-gray-400 uppercase mb-3 italic">Item yang dibeli:</p>
                        <div id="modalItemList" class="space-y-3 max-h-40 overflow-y-auto custom-scrollbar pr-2">
                            </div>
                    </div>
                </div>

                <div class="rounded-2xl bg-[#4d3422] p-6 text-white shadow-inner">
                    <div class="flex justify-between text-xs font-bold text-gray-400 uppercase">
                        <span>Total Tagihan</span>
                        <span id="modalTotal" class="text-white">Rp 0</span>
                    </div>
                    <div class="flex justify-between text-xs font-bold text-gray-400 uppercase">
                        <span>Dibayar</span>
                        <span id="modalBayar" class="text-[#E8D1C5]">Rp 0</span>
                    </div>
                    <div class="border-t border-white/10 pt-3 flex justify-between items-center">
                        <span class="text-[10px] font-black text-[#E8D1C5] tracking-widest">KEMBALIAN</span>
                        <span id="modalKembalian" class="text-3xl font-black text-white">Rp 0</span>
                    </div>
                </div>

                <div class="mt-8 flex flex-col gap-3">
                    <button onclick="prosesSubmit()" class="w-full rounded-lg bg-[#e2cfba] py-3 text-sm font-semibold uppercase tracking-wider text-[#3a291d] transition hover:bg-[#eddcc9]">
                        Konfirmasi & Simpan
                    </button>
                    <button onclick="tutupModal()" class="w-full py-3 text-gray-400 font-bold text-[10px] uppercase tracking-widest hover:text-red-500">
                        Batal
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let cart = [];

        function addToCartFromButton(button) {
            const id = Number(button.dataset.id);
            const nama = button.dataset.nama || '';
            const harga = Number(button.dataset.harga || 0);
            const stok = Number(button.dataset.stok || 0);
            addToCart(id, nama, harga, stok);
        }

        function addToCart(id, nama, harga, stok) {
            const existing = cart.find(item => item.id === id);
            if (existing) {
                if (existing.qty >= stok) {
                    alert('Stok tidak mencukupi!');
                    return;
                }
                existing.qty++;
            } else {
                cart.push({ id, nama, harga, qty: 1, maxStok: stok });
            }
            renderCart();
        }

        function removeFromCart(id) {
            cart = cart.filter(item => item.id !== id);
            renderCart();
        }

        function clearCart() {
            cart = [];
            renderCart();
        }

        function renderCart() {
            const container = document.getElementById('cartContent');
            const subtotalDisp = document.getElementById('subtotalDisplay');
            const totalDisp = document.getElementById('totalDisplay');
            const itemsInput = document.getElementById('itemsInput');
            const totalInput = document.getElementById('totalInput');

            if (cart.length === 0) {
                container.innerHTML = `<div class="text-center py-20 opacity-20"><p class="text-5xl mb-4">📥</p><p class="text-[10px] font-black uppercase tracking-[0.2em]">Belum ada pesanan</p></div>`;
                subtotalDisp.innerText = 'Rp 0';
                totalDisp.innerText = 'Rp 0';
                return;
            }

            let html = '';
            let total = 0;

            cart.forEach(item => {
                total += item.harga * item.qty;
                html += `
                    <div class="flex items-center justify-between bg-white/5 p-4 rounded-2xl border border-white/5">
                        <div class="flex-1">
                            <p class="text-xs font-black uppercase tracking-tight">${item.nama}</p>
                            <p class="text-[10px] text-gray-500 font-bold">${item.qty}x Rp ${item.harga.toLocaleString('id-ID')}</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <p class="text-xs font-black">Rp ${(item.harga * item.qty).toLocaleString('id-ID')}</p>
                            <button onclick="removeFromCart(${item.id})" class="text-red-400 hover:text-red-500 text-lg">×</button>
                        </div>
                    </div>
                `;
            });

            container.innerHTML = html;
            subtotalDisp.innerText = `Rp ${total.toLocaleString('id-ID')}`;
            totalDisp.innerText = `Rp ${total.toLocaleString('id-ID')}`;
            itemsInput.value = JSON.stringify(cart);
            totalInput.value = total;
        }

        function formatRupiah(input) {
            let value = input.value.replace(/[^,\d]/g, '').toString();
            let split = value.split(',');
            let sisa = split[0].length % 3;
            let rupiah = split[0].substr(0, sisa);
            let ribuan = split[0].substr(sisa).match(/\d{3}/gi);
            if (ribuan) {
                let separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }
            input.value = rupiah;
        }

        // --- FUNGSI MODAL DETAIL ---
        document.getElementById('formTransaksi').addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (cart.length === 0) {
                alert('Pilih produk dulu!');
                return;
            }

            const total = parseInt(document.getElementById('totalInput').value);
            const bayarRaw = document.getElementById('bayarInput').value.replace(/\./g, '');
            const bayar = parseInt(bayarRaw) || 0;
            const metode = document.getElementById('metodeSelect').value;

            if (bayar < total) {
                alert('Uang pembayaran kurang!');
                return;
            }

            // 1. Update Metode di Modal
            document.getElementById('modalMetode').innerText = metode === 'CASH' ? '💵 TUNAI / CASH' : '📱 QRIS / TRANSFER';

            // 2. Render List Item ke Modal
            const listContainer = document.getElementById('modalItemList');
            let listHtml = '';
            cart.forEach(item => {
                listHtml += `
                    <div class="flex justify-between items-center text-[12px] font-black uppercase">
                        <span class="text-[#2D2727]">${item.qty}x ${item.nama}</span>
                        <span class="text-gray-400 tracking-tighter italic">Rp ${(item.harga * item.qty).toLocaleString('id-ID')}</span>
                    </div>
                `;
            });
            listContainer.innerHTML = listHtml;

            // 3. Update Angka Keuangan di Modal
            document.getElementById('modalTotal').innerText = 'Rp ' + total.toLocaleString('id-ID');
            document.getElementById('modalBayar').innerText = 'Rp ' + bayar.toLocaleString('id-ID');
            document.getElementById('modalKembalian').innerText = 'Rp ' + (bayar - total).toLocaleString('id-ID');
            
            // 4. Buka Modal
            document.getElementById('modalTransaksi').classList.remove('hidden');
        });

        function prosesSubmit() {
            // Animasi tombol saat proses
            const btn = event.target;
            btn.innerText = "SEDANG MENYIMPAN...";
            btn.disabled = true;
            document.getElementById('formTransaksi').submit();
        }

        function tutupModal() {
            document.getElementById('modalTransaksi').classList.add('hidden');
        }

        // Search
        let currentKategori = 'semua';

        document.getElementById('searchProduct').addEventListener('input', function(e) {
            const search = e.target.value.toLowerCase();
            document.querySelectorAll('.product-card').forEach(card => {
                const nama = card.getAttribute('data-search');
                const kategori = card.getAttribute('data-kategori');
                const matchSearch = nama.includes(search);
                const matchKategori = currentKategori === 'semua' || kategori === currentKategori;
                card.style.display = (matchSearch && matchKategori) ? 'flex' : 'none';
            });
        });

        function filterKategori(kategori) {
            currentKategori = kategori;
            const search = document.getElementById('searchProduct').value.toLowerCase();

            // Update button styles
            document.querySelectorAll('.kategori-btn').forEach(btn => {
                if (btn.getAttribute('data-kategori') === kategori) {
                    btn.className = 'kategori-btn rounded-lg px-4 py-2 text-xs font-semibold bg-[#4d3422] text-white';
                } else {
                    btn.className = 'kategori-btn rounded-lg px-4 py-2 text-xs font-semibold bg-[#f2e7dc] text-[#6b4b34]';
                }
            });

            // Filter cards
            document.querySelectorAll('.product-card').forEach(card => {
                const nama = card.getAttribute('data-search');
                const cardKategori = card.getAttribute('data-kategori');
                const matchSearch = nama.includes(search);
                const matchKategori = kategori === 'semua' || cardKategori === kategori;
                card.style.display = (matchSearch && matchKategori) ? 'flex' : 'none';
            });
        }
    </script>
</x-app-layout>