<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-[#3a291d]">Pusat Konsinyasi & Payout</h2>
        </div>
    </x-slot>

    <div class="space-y-6">
        <div>
            
            @if(session('success'))
                <div class="coffee-card mb-4 border-green-200 bg-green-50 p-4 text-sm font-medium text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 gap-6">
                @forelse($data_payout as $p)
                <div class="relative overflow-hidden rounded-3xl border border-[#f1dfcc] bg-gradient-to-br from-[#fff7ef] via-white to-[#f4e7da] p-5 shadow-[0_18px_48px_-40px_rgba(77,52,34,0.6)]">
                    <div class="pointer-events-none absolute -right-16 -top-16 h-40 w-40 rounded-full bg-[#f6e6d5] blur-2xl"></div>

                    <div class="relative">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex items-center gap-4">
                                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#4d3422] text-lg font-semibold text-[#f2dfcc]">
                                    {{ substr($p['nama'], 0, 1) }}
                                </div>
                                <div>
                                    <h3 class="text-base font-semibold uppercase text-[#3a291d]">{{ $p['nama'] }}</h3>
                                    <p class="mt-1 text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">ID Mitra: #00{{ $p['id'] }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-3">
                            <div class="rounded-2xl border border-[#efdcca] bg-white/80 p-3">
                                <p class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Produk Terjual</p>
                                <p class="mt-2 text-xl font-semibold text-[#3a291d]">{{ $p['qty_laku'] }} <span class="text-xs">pcs</span></p>
                            </div>

                            <div class="rounded-2xl border border-[#efdcca] bg-white/80 p-3">
                                <p class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Total Hak Penitip</p>
                                <p class="mt-2 text-xl font-semibold text-[#3a291d]">Rp {{ number_format($p['omzet_kotor'], 0, ',', '.') }}</p>
                            </div>

                            <div class="rounded-2xl border border-[#efdcca] bg-white/80 p-3">
                                <p class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Saldo Belum Dibayar</p>
                                <p class="mt-2 text-xl font-semibold {{ $p['saldo_payout'] > 0 ? 'text-[#3a291d]' : 'text-green-600' }}">Rp {{ number_format($p['saldo_payout'], 0, ',', '.') }}</p>
                            </div>
                        </div>

                        {{-- DETAIL PRODUK PENITIP --}}
                        <div class="mt-4 rounded-2xl border border-[#efdcca] bg-white/80 p-4">
                            <p class="mb-2 text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Produk yang Dititipkan</p>
                            <table class="w-full text-left text-sm">
                                <thead>
                                    <tr class="text-[10px] uppercase tracking-wider text-[#8f6c4f]">
                                        <th class="py-1">Produk</th>
                                        <th class="py-1 text-center">Terjual</th>
                                        <th class="py-1 text-right">Hak Penitip</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#f1e5d8]">
                                    @foreach($p['detail_produk'] as $dp)
                                    <tr>
                                        <td class="py-1.5 text-xs font-semibold text-[#3a291d]">{{ strtoupper($dp->nama_produk) }}</td>
                                        <td class="py-1.5 text-xs text-center {{ $dp->qty_terjual > 0 ? 'text-[#4b8f5e] font-semibold' : 'text-gray-400' }}">{{ $dp->qty_terjual }} pcs</td>
                                        <td class="py-1.5 text-xs text-right {{ $dp->omzet_produk > 0 ? 'text-[#6b4b34]' : 'text-gray-400' }}">Rp {{ number_format($dp->omzet_produk, 0, ',', '.') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- BARANG HILANG --}}
                        @if($p['barang_hilang']->isNotEmpty())
                        <div class="mt-3 rounded-2xl border border-red-200 bg-red-50/50 p-4">
                            <p class="mb-2 text-xs font-medium uppercase tracking-wider text-red-600">⚠️ Barang Hilang</p>
                            <table class="w-full text-left text-sm">
                                <thead>
                                    <tr class="text-[10px] uppercase tracking-wider text-red-500">
                                        <th class="py-1">Produk</th>
                                        <th class="py-1 text-center">Jumlah</th>
                                        <th class="py-1 text-right">Ganti Rugi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-red-100">
                                    @foreach($p['barang_hilang'] as $bh)
                                    <tr>
                                        <td class="py-1.5 text-xs font-semibold text-red-700">{{ strtoupper($bh->produk->nama_produk ?? '-') }}</td>
                                        <td class="py-1.5 text-xs text-center text-red-600">{{ $bh->hilang }} pcs</td>
                                        <td class="py-1.5 text-xs text-right font-semibold text-red-600">Rp {{ number_format($bh->ganti_rugi, 0, ',', '.') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="mt-2 border-t border-red-200 pt-2 text-right">
                                <span class="text-xs font-bold text-red-700">Total Ganti Rugi: Rp {{ number_format($p['total_ganti_rugi'], 0, ',', '.') }}</span>
                            </div>
                        </div>
                        @endif

                        <div class="mt-4">
                            <button type="button"
                                data-payload='@json($p)'
                                onclick="openPayoutModal(this)"
                                class="coffee-btn w-full px-4 py-2.5 text-sm {{ $p['saldo_payout'] <= 0 ? 'opacity-40 grayscale cursor-not-allowed' : '' }}"
                                {{ $p['saldo_payout'] <= 0 ? 'disabled' : '' }}>
                                Proses Pembayaran
                            </button>
                        </div>
                    </div>
                </div>
                @empty
                <div class="coffee-shell py-16 text-center">
                    <p class="mb-2 text-4xl opacity-40">-</p>
                    <p class="text-sm font-medium uppercase tracking-wider text-[#8f6c4f]">Belum ada mitra penitip yang terdaftar</p>
                </div>
                @endforelse
            </div>

        </div>
    </div>

    <div id="payoutModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="w-full max-w-lg rounded-2xl border border-[#e2cfba] bg-white p-8 shadow-2xl">
            <h3 class="text-xl font-semibold text-[#3a291d]">Konfirmasi Pembayaran</h3>
            <p class="mb-6 text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Pastikan nominal dan bukti sudah benar</p>

            <form id="formPayout" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="space-y-6">
                    <div>
                        <label class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Penerima</label>
                        <input type="text" id="modal_nama" class="coffee-input mt-1" readonly>
                    </div>

                    <div>
                        <label class="text-xs font-medium uppercase tracking-wider text-[#8f6c4f]">Nominal yang Dibayarkan (Rp)</label>
                        <input type="text" id="modal_nominal_display" class="coffee-input mt-1 text-green-600" inputmode="numeric" autocomplete="off" required>
                        <input type="hidden" name="nominal_payout" id="modal_nominal" required>
                    </div>

                    <div class="rounded-xl border border-dashed border-[#d8c2ab] bg-[#fcf7f1] p-5">
                        <label class="mb-3 block cursor-pointer text-center text-xs font-medium uppercase tracking-wider text-[#8f6c4f] hover:text-[#3a291d]">
                            Klik untuk Upload Bukti Bayar
                            <input type="file" name="bukti_pembayaran" class="hidden" onchange="previewImage(this)" required>
                        </label>
                        <div id="image_preview_container" class="hidden">
                            <img id="image_preview" src="#" class="h-40 w-full rounded-xl border border-[#e2cfba] object-cover">
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex gap-3">
                    <button type="submit" class="coffee-btn flex-1 px-4 py-2.5 text-sm">
                        Kirim Payout
                    </button>
                    <button type="button" onclick="closePayoutModal()" class="rounded-lg border border-[#d8c2ab] px-5 py-2.5 text-sm font-medium text-[#6b4b34] hover:bg-[#f6eee6]">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>

        <script>
        function formatRupiahInput(value) {
            const digits = String(value || '').replace(/\D/g, '');
            if (!digits) return '';
            const grouped = digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            return `Rp. ${grouped}`;
        }

        function bindNominalDisplay() {
            const displayInput = document.getElementById('modal_nominal_display');
            const hiddenInput = document.getElementById('modal_nominal');
            if (!displayInput || !hiddenInput) return;

            displayInput.addEventListener('input', function () {
                const digits = this.value.replace(/\D/g, '');
                hiddenInput.value = digits;
                this.value = formatRupiahInput(digits);
            });
        }

        function openPayoutModal(button) {
            const data = JSON.parse(button.dataset.payload);
            // PERBAIKAN: Gunakan helper route agar URL sinkron dengan web.php
            const form = document.getElementById('formPayout');
            let actionUrl = "{{ route('pemilik.payout.bayar', ':id') }}";
            form.action = actionUrl.replace(':id', data.id);
            
            document.getElementById('modal_nama').value = data.nama;
            const nominal = String(data.saldo_payout ?? 0).replace(/\D/g, '');
            document.getElementById('modal_nominal').value = nominal;
            document.getElementById('modal_nominal_display').value = formatRupiahInput(nominal);
            document.getElementById('payoutModal').classList.remove('hidden');
        }

        function closePayoutModal() {
            document.getElementById('payoutModal').classList.add('hidden');
            document.getElementById('image_preview_container').classList.add('hidden');
            document.getElementById('modal_nominal').value = '';
            document.getElementById('modal_nominal_display').value = '';
        }

        function previewImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('image_preview').src = e.target.result;
                    document.getElementById('image_preview_container').classList.remove('hidden');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            bindNominalDisplay();
        });
    </script>
</x-app-layout>