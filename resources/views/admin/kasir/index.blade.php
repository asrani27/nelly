@extends('layouts.admin')

@section('title', 'Kasir Penjualan Offline (POS)')
@section('page_title', 'Kasir Transaksi Penjualan Offline (On the Spot)')

@push('styles')
<style>
    .pos-product-card {
        cursor: pointer;
        transition: transform 0.12s ease, box-shadow 0.12s ease, border-color 0.12s ease;
        border: 1px solid #e2e8f0;
    }
    .pos-product-card:hover:not(.disabled) {
        transform: translateY(-2px);
        border-color: #dc2626;
        box-shadow: 0 6px 14px rgba(220, 38, 38, 0.08);
    }
    .pos-product-card.disabled {
        opacity: 0.55;
        cursor: not-allowed;
        background-color: #f8fafc;
    }
</style>
@endpush

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white border-start border-4 border-danger">
            <div class="text-muted small">Transaksi Offline Hari Ini</div>
            <h4 class="fw-bold mb-0 text-dark">{{ $ringkasanHariIni['total_transaksi'] }} Transaksi</h4>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white border-start border-4 border-success">
            <div class="text-muted small">Omset Kasir (On the Spot) Hari Ini</div>
            <h4 class="fw-bold mb-0 text-success">Rp {{ number_format($ringkasanHariIni['total_omset'], 0, ',', '.') }}</h4>
        </div>
    </div>
    <div class="col-md-3 d-flex align-items-stretch">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white w-100 d-flex justify-content-center">
            <a href="{{ route('admin.pesanan.index') }}" class="btn btn-outline-dark btn-sm rounded-pill w-100">
                <i class="bi bi-receipt-cutoff me-1"></i> Semua Data Pesanan
            </a>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Left Column: Product Catalog -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-3 bg-white p-3 h-100">
            <div class="row g-2 mb-3">
                <div class="col-md-7">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                        <input type="text" id="posSearchInput" class="form-control" placeholder="Cari nama atau kode kue/donat...">
                    </div>
                </div>
                <div class="col-md-5">
                    <select id="posCategoryFilter" class="form-select form-select-sm">
                        <option value="semua">Semua Kategori</option>
                        @foreach($kategoriList as $kat)
                            <option value="{{ $kat->id_kategori }}">{{ $kat->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row g-2" id="posProductGrid" style="max-height: 560px; overflow-y: auto;">
                @forelse($produkList as $prod)
                    <div
                        class="col-sm-6 col-xl-4 pos-product-col"
                        data-kategori="{{ $prod->id_kategori }}"
                        data-search="{{ strtolower($prod->kode_produk.' '.$prod->nama_produk) }}"
                    >
                        <div
                            class="card pos-product-card rounded-3 p-2 h-100 {{ $prod->stok <= 0 ? 'disabled' : '' }}"
                            data-id="{{ $prod->id_produk }}"
                            data-kode="{{ $prod->kode_produk }}"
                            data-nama="{{ $prod->nama_produk }}"
                            data-harga="{{ (float) $prod->harga }}"
                            data-stok="{{ (int) $prod->stok }}"
                        >
                            <div class="d-flex justify-content-between align-items-start mb-1">
                                <code class="small">{{ $prod->kode_produk }}</code>
                                @if($prod->stok > 10)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Stok: {{ $prod->stok }}</span>
                                @elseif($prod->stok > 0)
                                    <span class="badge bg-warning-subtle text-dark border border-warning-subtle">Sisa: {{ $prod->stok }}</span>
                                @else
                                    <span class="badge bg-secondary">Habis</span>
                                @endif
                            </div>
                            <div class="fw-bold small mb-1 text-dark">{{ $prod->nama_produk }}</div>
                            <div class="text-muted mb-2" style="font-size: 11px;">{{ $prod->kategori?->nama_kategori ?? '-' }}</div>
                            <div class="mt-auto d-flex justify-content-between align-items-center pt-1 border-top">
                                <span class="fw-bold text-danger small">{{ $prod->harga_rupiah }}</span>
                                <span class="badge bg-danger rounded-pill"><i class="bi bi-plus-lg"></i></span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5 text-muted small">
                        Belum ada produk aktif tersedia.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Right Column: Cashier Cart & Payment -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-3 bg-white p-3">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-cart-check text-danger me-1"></i> Keranjang Kasir</h6>
                <button type="button" id="btnClearPosCart" class="btn btn-link btn-sm text-danger text-decoration-none p-0 small">
                    <i class="bi bi-trash me-1"></i>Kosongkan
                </button>
            </div>

            <form action="{{ route('admin.kasir.store') }}" method="POST" id="posCheckoutForm">
                @csrf

                <div id="posCartEmpty" class="text-center py-4 bg-light rounded-3 mb-3 text-muted small">
                    <i class="bi bi-basket2 fs-3 d-block mb-1"></i>
                    Klik produk di sebelah kiri untuk menambahkan item
                </div>

                <div class="table-responsive mb-3 d-none" id="posCartTableWrap">
                    <table class="table table-sm align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th>Item</th>
                                <th class="text-center" style="width: 110px;">Qty</th>
                                <th class="text-end">Subtotal</th>
                                <th style="width: 28px;"></th>
                            </tr>
                        </thead>
                        <tbody id="posCartBody"></tbody>
                    </table>
                </div>

                <div id="posHiddenInputs"></div>

                <div class="bg-light rounded-3 p-3 mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1 small">
                        <span class="text-muted">Total Item</span>
                        <span class="fw-semibold" id="posTotalQtyLabel">0 pcs</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold">TOTAL TAGIHAN</span>
                        <span class="fw-bold fs-5 text-danger" id="posTotalPriceLabel">Rp 0</span>
                    </div>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-12">
                        <label class="form-label small fw-semibold mb-1">Pelanggan Terdaftar (Opsional)</label>
                        <select name="id_user" id="posCustomerSelect" class="form-select form-select-sm">
                            <option value="">-- Pelanggan Umum (Walk-in / Tanpa Akun) --</option>
                            @foreach($pelangganList as $pel)
                                <option
                                    value="{{ $pel->id_user }}"
                                    data-nama="{{ $pel->nama_lengkap }}"
                                    data-telepon="{{ $pel->telepon ?? '' }}"
                                    {{ (string) old('id_user') === (string) $pel->id_user ? 'selected' : '' }}
                                >
                                    {{ $pel->nama_lengkap }} ({{ $pel->telepon ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-7">
                        <label class="form-label small fw-semibold mb-1">Nama Pembeli</label>
                        <input type="text" name="nama_pembeli" id="posNamaPembeli" class="form-control form-control-sm" value="{{ old('nama_pembeli', 'Pelanggan Umum') }}" placeholder="Pelanggan Umum">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small fw-semibold mb-1">No. Telepon / WA</label>
                        <input type="text" name="telepon_penerima" id="posTeleponPembeli" class="form-control form-control-sm" value="{{ old('telepon_penerima') }}" placeholder="Opsional">
                    </div>
                </div>

                <div class="border-top pt-3 mb-3">
                    <div class="row g-2">
                        <div class="col-md-5">
                            <label class="form-label small fw-semibold mb-1">Metode Bayar</label>
                            <select name="metode_pembayaran" id="posMetodeBayar" class="form-select form-select-sm" required>
                                <option value="tunai" {{ old('metode_pembayaran', 'tunai') === 'tunai' ? 'selected' : '' }}>Tunai (Cash)</option>
                                <option value="qris" {{ old('metode_pembayaran') === 'qris' ? 'selected' : '' }}>QRIS</option>
                                <option value="transfer" {{ old('metode_pembayaran') === 'transfer' ? 'selected' : '' }}>Transfer Bank</option>
                            </select>
                        </div>
                        <div class="col-md-7">
                            <label class="form-label small fw-semibold mb-1">Uang Diterima (Rp)</label>
                            <input type="number" name="uang_diterima" id="posUangDiterima" class="form-control form-control-sm fw-bold" min="0" step="500" value="{{ old('uang_diterima', 0) }}" required>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-1 mt-2" id="posQuickCashWrap">
                        <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 small btn-quick-cash" data-mode="exact">Uang Pas</button>
                        <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 small btn-quick-cash" data-amount="20000">20.000</button>
                        <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 small btn-quick-cash" data-amount="50000">50.000</button>
                        <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 small btn-quick-cash" data-amount="100000">100.000</button>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-3 p-2 rounded bg-success-subtle border border-success-subtle">
                        <span class="small fw-semibold text-dark">Kembalian</span>
                        <span class="fw-bold text-success fs-6" id="posKembalianLabel">Rp 0</span>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold mb-1">Catatan (Opsional)</label>
                    <input type="text" name="catatan_pesanan" class="form-control form-control-sm" value="{{ old('catatan_pesanan') }}" placeholder="Contoh: Kotak pita ulang tahun">
                </div>

                <button type="submit" id="btnSubmitPos" class="btn btn-danger w-100 fw-bold py-2 rounded-pill" disabled>
                    <i class="bi bi-check2-circle me-1"></i> Selesaikan &amp; Cetak Struk
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Today's Offline POS Transactions -->
<div class="card border-0 shadow-sm rounded-3 bg-white">
    <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0"><i class="bi bi-clock-history text-primary me-1"></i> Riwayat Transaksi Kasir Hari Ini</h6>
        <small class="text-muted">10 transaksi offline terbaru hari ini</small>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">No. Struk</th>
                    <th>Jam</th>
                    <th>Pembeli</th>
                    <th class="text-center">Item</th>
                    <th>Metode</th>
                    <th class="text-end">Total Bayar</th>
                    <th class="text-end">Uang Diterima</th>
                    <th class="text-end">Kembalian</th>
                    <th class="text-end pe-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksiHariIni as $trx)
                    <tr>
                        <td class="ps-3"><code class="fw-bold">{{ $trx->nomor_pesanan }}</code></td>
                        <td>{{ $trx->tgl_pesanan->format('H:i') }} WITA</td>
                        <td class="fw-semibold">{{ $trx->nama_pembeli_label }}</td>
                        <td class="text-center">{{ $trx->total_item }} pcs</td>
                        <td><span class="badge bg-light text-dark border">{{ $trx->metode_pembayaran_label }}</span></td>
                        <td class="text-end fw-bold text-danger">{{ $trx->total_bayar_rupiah }}</td>
                        <td class="text-end">{{ $trx->uang_diterima_rupiah }}</td>
                        <td class="text-end text-success">{{ $trx->kembalian_rupiah }}</td>
                        <td class="text-end pe-3">
                            <a href="{{ route('admin.kasir.struk', $trx->id_pesanan) }}" class="btn btn-sm btn-outline-dark">
                                <i class="bi bi-printer me-1"></i>Struk
                            </a>
                            <a href="{{ route('admin.pesanan.show', $trx->id_pesanan) }}" class="btn btn-sm btn-outline-primary">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-4 text-muted">Belum ada transaksi penjualan offline hari ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
    (function () {
        const cart = new Map();

        const searchInput = document.getElementById('posSearchInput');
        const categoryFilter = document.getElementById('posCategoryFilter');
        const cartEmpty = document.getElementById('posCartEmpty');
        const cartTableWrap = document.getElementById('posCartTableWrap');
        const cartBody = document.getElementById('posCartBody');
        const hiddenInputs = document.getElementById('posHiddenInputs');
        const totalQtyLabel = document.getElementById('posTotalQtyLabel');
        const totalPriceLabel = document.getElementById('posTotalPriceLabel');
        const metodeBayar = document.getElementById('posMetodeBayar');
        const uangDiterima = document.getElementById('posUangDiterima');
        const kembalianLabel = document.getElementById('posKembalianLabel');
        const quickCashWrap = document.getElementById('posQuickCashWrap');
        const submitBtn = document.getElementById('btnSubmitPos');
        const customerSelect = document.getElementById('posCustomerSelect');
        const namaPembeliInput = document.getElementById('posNamaPembeli');
        const teleponInput = document.getElementById('posTeleponPembeli');

        function formatRupiah(num) {
            return 'Rp ' + Math.round(num).toLocaleString('id-ID');
        }

        function getCartTotals() {
            let totalQty = 0;
            let totalPrice = 0;
            cart.forEach(function (item) {
                totalQty += item.qty;
                totalPrice += item.harga * item.qty;
            });
            return { totalQty: totalQty, totalPrice: totalPrice };
        }

        function updatePaymentSummary() {
            const totals = getCartTotals();
            const isCash = metodeBayar.value === 'tunai';

            if (!isCash) {
                uangDiterima.value = totals.totalPrice;
                uangDiterima.readOnly = true;
                quickCashWrap.classList.add('d-none');
            } else {
                uangDiterima.readOnly = false;
                quickCashWrap.classList.remove('d-none');
            }

            const paid = parseFloat(uangDiterima.value || '0');
            const diff = paid - totals.totalPrice;

            if (totals.totalQty === 0) {
                kembalianLabel.textContent = 'Rp 0';
                kembalianLabel.className = 'fw-bold text-success fs-6';
                submitBtn.disabled = true;
                return;
            }

            if (isCash && diff < 0) {
                kembalianLabel.textContent = 'Kurang ' + formatRupiah(Math.abs(diff));
                kembalianLabel.className = 'fw-bold text-danger fs-6';
                submitBtn.disabled = true;
            } else {
                kembalianLabel.textContent = formatRupiah(Math.max(0, diff));
                kembalianLabel.className = 'fw-bold text-success fs-6';
                submitBtn.disabled = false;
            }
        }

        function renderCart() {
            cartBody.replaceChildren();
            hiddenInputs.replaceChildren();

            if (cart.size === 0) {
                cartEmpty.classList.remove('d-none');
                cartTableWrap.classList.add('d-none');
                totalQtyLabel.textContent = '0 pcs';
                totalPriceLabel.textContent = 'Rp 0';
                updatePaymentSummary();
                return;
            }

            cartEmpty.classList.add('d-none');
            cartTableWrap.classList.remove('d-none');

            let idx = 0;
            cart.forEach(function (item) {
                const tr = document.createElement('tr');

                const tdName = document.createElement('td');
                const titleDiv = document.createElement('div');
                titleDiv.className = 'fw-semibold';
                titleDiv.textContent = item.nama;
                const priceSmall = document.createElement('small');
                priceSmall.className = 'text-muted';
                priceSmall.textContent = formatRupiah(item.harga) + ' / pcs';
                tdName.appendChild(titleDiv);
                tdName.appendChild(priceSmall);

                const tdQty = document.createElement('td');
                tdQty.className = 'text-center';
                const qtyGroup = document.createElement('div');
                qtyGroup.className = 'input-group input-group-sm';

                const btnMinus = document.createElement('button');
                btnMinus.type = 'button';
                btnMinus.className = 'btn btn-outline-secondary px-2';
                btnMinus.textContent = '-';
                btnMinus.addEventListener('click', function () {
                    if (item.qty > 1) {
                        item.qty -= 1;
                    } else {
                        cart.delete(item.id);
                    }
                    renderCart();
                });

                const qtyInput = document.createElement('input');
                qtyInput.type = 'number';
                qtyInput.className = 'form-control text-center px-1';
                qtyInput.min = '1';
                qtyInput.max = String(item.stok);
                qtyInput.value = String(item.qty);
                qtyInput.addEventListener('change', function () {
                    let val = parseInt(qtyInput.value || '1', 10);
                    if (isNaN(val) || val < 1) {
                        val = 1;
                    }
                    if (val > item.stok) {
                        val = item.stok;
                    }
                    item.qty = val;
                    renderCart();
                });

                const btnPlus = document.createElement('button');
                btnPlus.type = 'button';
                btnPlus.className = 'btn btn-outline-secondary px-2';
                btnPlus.textContent = '+';
                btnPlus.disabled = item.qty >= item.stok;
                btnPlus.addEventListener('click', function () {
                    if (item.qty < item.stok) {
                        item.qty += 1;
                        renderCart();
                    }
                });

                qtyGroup.appendChild(btnMinus);
                qtyGroup.appendChild(qtyInput);
                qtyGroup.appendChild(btnPlus);
                tdQty.appendChild(qtyGroup);

                const tdSub = document.createElement('td');
                tdSub.className = 'text-end fw-bold';
                tdSub.textContent = formatRupiah(item.harga * item.qty);

                const tdRemove = document.createElement('td');
                tdRemove.className = 'text-end';
                const btnRemove = document.createElement('button');
                btnRemove.type = 'button';
                btnRemove.className = 'btn btn-link text-danger p-0';
                btnRemove.innerHTML = '<i class="bi bi-x-circle"></i>';
                btnRemove.addEventListener('click', function () {
                    cart.delete(item.id);
                    renderCart();
                });
                tdRemove.appendChild(btnRemove);

                tr.appendChild(tdName);
                tr.appendChild(tdQty);
                tr.appendChild(tdSub);
                tr.appendChild(tdRemove);
                cartBody.appendChild(tr);

                const inputId = document.createElement('input');
                inputId.type = 'hidden';
                inputId.name = 'items[' + idx + '][id_produk]';
                inputId.value = String(item.id);

                const inputQty = document.createElement('input');
                inputQty.type = 'hidden';
                inputQty.name = 'items[' + idx + '][jumlah]';
                inputQty.value = String(item.qty);

                hiddenInputs.appendChild(inputId);
                hiddenInputs.appendChild(inputQty);
                idx += 1;
            });

            const totals = getCartTotals();
            totalQtyLabel.textContent = totals.totalQty + ' pcs';
            totalPriceLabel.textContent = formatRupiah(totals.totalPrice);
            updatePaymentSummary();
        }

        document.querySelectorAll('.pos-product-card').forEach(function (card) {
            card.addEventListener('click', function () {
                const stok = parseInt(card.dataset.stok || '0', 10);
                if (stok <= 0) {
                    return;
                }

                const id = parseInt(card.dataset.id, 10);
                const existing = cart.get(id);

                if (existing) {
                    if (existing.qty < stok) {
                        existing.qty += 1;
                    }
                } else {
                    cart.set(id, {
                        id: id,
                        nama: card.dataset.nama,
                        harga: parseFloat(card.dataset.harga),
                        stok: stok,
                        qty: 1
                    });
                }

                const prevTotals = getCartTotals();
                if (metodeBayar.value === 'tunai' && parseFloat(uangDiterima.value || '0') < prevTotals.totalPrice) {
                    uangDiterima.value = prevTotals.totalPrice;
                }

                renderCart();
            });
        });

        document.getElementById('btnClearPosCart').addEventListener('click', function () {
            cart.clear();
            uangDiterima.value = 0;
            renderCart();
        });

        function filterCatalog() {
            const q = (searchInput.value || '').trim().toLowerCase();
            const kat = categoryFilter.value;

            document.querySelectorAll('.pos-product-col').forEach(function (col) {
                const matchSearch = q === '' || (col.dataset.search || '').includes(q);
                const matchKat = kat === 'semua' || col.dataset.kategori === kat;
                col.classList.toggle('d-none', !(matchSearch && matchKat));
            });
        }

        searchInput.addEventListener('input', filterCatalog);
        categoryFilter.addEventListener('change', filterCatalog);

        metodeBayar.addEventListener('change', updatePaymentSummary);
        uangDiterima.addEventListener('input', updatePaymentSummary);

        document.querySelectorAll('.btn-quick-cash').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const totals = getCartTotals();
                if (btn.dataset.mode === 'exact') {
                    uangDiterima.value = totals.totalPrice;
                } else {
                    uangDiterima.value = parseInt(btn.dataset.amount || '0', 10);
                }
                updatePaymentSummary();
            });
        });

        customerSelect.addEventListener('change', function () {
            const opt = customerSelect.options[customerSelect.selectedIndex];
            if (customerSelect.value !== '' && opt) {
                namaPembeliInput.value = opt.dataset.nama || '';
                teleponInput.value = opt.dataset.telepon || '';
            } else {
                namaPembeliInput.value = 'Pelanggan Umum';
                teleponInput.value = '';
            }
        });
    })();
</script>
@endpush
@endsection
