@extends('layouts.app')

@section('title', 'Kasir')

@section('subtitle')
Transaksi penjualan baru
@endsection

@section('header-actions')
<a href="{{ route('transactions.index') }}" class="btn btn-ghost">📋 Riwayat</a>
@endsection

@section('content')

<div style="display:grid; grid-template-columns:1.5fr 1fr; gap:16px; height:calc(100vh - 160px);">

    {{-- KIRI: Search + Keranjang --}}
    <div style="display:flex; flex-direction:column; gap:16px; overflow:hidden;">

        {{-- Search --}}
        <div class="card">
            <div style="font-size:13px; color:var(--muted); margin-bottom:8px; font-weight:500;">🔍 Cari produk atau scan barcode</div>
            <div style="position:relative;">
                <input type="text" id="searchInput" placeholder="Ketik nama produk, SKU, atau barcode..." autocomplete="off">
                <div id="searchResults" style="display:none; position:absolute; top:100%; left:0; right:0; background:var(--surface2); border:1px solid var(--border); border-radius:12px; margin-top:6px; z-index:100; max-height:300px; overflow-y:auto; box-shadow:0 8px 24px rgba(0,0,0,0.3);"></div>
            </div>
        </div>

        {{-- Keranjang --}}
        <div class="card" style="flex:1; overflow:hidden; display:flex; flex-direction:column;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
                <div class="font-display" style="font-size:15px; font-weight:700;">🛒 Keranjang Belanja</div>
                <button onclick="clearCart()" id="btnClear" style="display:none; background:rgba(239,68,68,0.1); border:1px solid rgba(239,68,68,0.3); color:var(--danger); padding:4px 12px; border-radius:8px; font-size:12px; cursor:pointer;">🗑️ Kosongkan</button>
            </div>

            {{-- Empty State --}}
            <div id="emptyCart" style="flex:1; display:flex; flex-direction:column; align-items:center; justify-content:center; color:var(--muted); padding:48px;">
                <div style="font-size:48px; margin-bottom:12px;">🛒</div>
                <div style="font-size:15px; font-weight:600; margin-bottom:4px;">Keranjang Kosong</div>
                <div style="font-size:13px; text-align:center;">Cari produk di atas untuk menambahkan ke keranjang</div>
            </div>

            {{-- Cart Items --}}
            <div id="cartItems" style="flex:1; overflow-y:auto; display:none;"></div>

            {{-- Cart Footer --}}
            <div id="cartFooter" style="display:none; padding-top:12px; border-top:1px solid var(--border); margin-top:12px;">
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <span style="color:var(--muted); font-size:14px;" id="cartCount">0 item</span>
                    <div class="font-display" style="font-size:18px; font-weight:700; color:var(--success);" id="cartSubtotal">Rp 0</div>
                </div>
            </div>
        </div>
    </div>

    {{-- KANAN: Pembayaran --}}
    <div style="display:flex; flex-direction:column; gap:16px;">

        <div class="card" style="flex:1; display:flex; flex-direction:column;">
            <div class="font-display" style="font-size:15px; font-weight:700; margin-bottom:20px;">💳 Pembayaran</div>

            {{-- Ringkasan --}}
            <div style="background:var(--surface2); border-radius:12px; padding:16px; margin-bottom:16px;">
                <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                    <span style="color:var(--muted); font-size:14px;">Subtotal</span>
                    <span id="summarySubtotal" style="font-weight:600;">Rp 0</span>
                </div>
                <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                    <span style="color:var(--muted); font-size:14px;">Diskon</span>
                    <span id="summaryDiskon" style="color:var(--danger); font-weight:600;">-Rp 0</span>
                </div>
                <div style="border-top:1px dashed var(--border); margin:10px 0;"></div>
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <span class="font-display" style="font-size:15px; font-weight:700;">Total Bayar</span>
                    <span id="summaryTotal" class="font-display" style="font-size:22px; font-weight:700; color:var(--success);">Rp 0</span>
                </div>
            </div>

            {{-- Diskon --}}
            <div style="margin-bottom:16px;">
                <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">🏷️ Diskon (Rp)</label>
                <input type="number" id="discountInput" min="0" value="0" placeholder="0" oninput="hitungTotal()">
            </div>

            {{-- Metode Bayar --}}
            <div style="margin-bottom:16px;">
                <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:8px;">💳 Metode Pembayaran</label>
                <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:8px;">
                    <button type="button" onclick="setPay('cash')" id="btn-cash" class="btn btn-primary" style="font-size:13px; justify-content:center; flex-direction:column; padding:10px 8px; gap:4px;">
                        <span style="font-size:20px;">💵</span>
                        <span>Tunai</span>
                    </button>
                    <button type="button" onclick="setPay('qris')" id="btn-qris" class="btn btn-ghost" style="font-size:13px; justify-content:center; flex-direction:column; padding:10px 8px; gap:4px;">
                        <span style="font-size:20px;">📱</span>
                        <span>QRIS</span>
                    </button>
                    <button type="button" onclick="setPay('transfer')" id="btn-transfer" class="btn btn-ghost" style="font-size:13px; justify-content:center; flex-direction:column; padding:10px 8px; gap:4px;">
                        <span style="font-size:20px;">🏦</span>
                        <span>Transfer</span>
                    </button>
                </div>
            </div>

            {{-- Uang Bayar (hanya untuk tunai) --}}
            <div id="cashSection" style="margin-bottom:16px;">
                <label style="font-size:13px; color:var(--muted); display:block; margin-bottom:6px;">💵 Uang Diterima (Rp)</label>
                <input type="number" id="paidInput" min="0" value="0" placeholder="0" oninput="hitungKembalian()">

                {{-- Nominal Cepat --}}
                <div style="display:flex; gap:6px; margin-top:8px; flex-wrap:wrap;">
                    <button type="button" onclick="setQuick(5000)" class="btn btn-ghost" style="padding:5px 10px; font-size:12px;">5rb</button>
                    <button type="button" onclick="setQuick(10000)" class="btn btn-ghost" style="padding:5px 10px; font-size:12px;">10rb</button>
                    <button type="button" onclick="setQuick(20000)" class="btn btn-ghost" style="padding:5px 10px; font-size:12px;">20rb</button>
                    <button type="button" onclick="setQuick(50000)" class="btn btn-ghost" style="padding:5px 10px; font-size:12px;">50rb</button>
                    <button type="button" onclick="setQuick(100000)" class="btn btn-ghost" style="padding:5px 10px; font-size:12px;">100rb</button>
                    <button type="button" onclick="setExact()" class="btn btn-ghost" style="padding:5px 10px; font-size:12px; color:var(--accent2);">Uang Pas</button>
                </div>
            </div>

            {{-- Kembalian --}}
            <div id="kembalianBox" style="background:rgba(99,102,241,0.08); border:1px solid rgba(99,102,241,0.2); border-radius:12px; padding:14px; margin-bottom:20px;">
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <span style="color:var(--muted); font-size:14px;">💰 Kembalian</span>
                    <span id="changeDisplay" class="font-display" style="font-size:24px; font-weight:700; color:var(--accent2);">Rp 0</span>
                </div>
            </div>

            {{-- Tombol Bayar --}}
            <button type="button" onclick="prosesTransaksi()" id="btnBayar" class="btn btn-primary" style="width:100%; padding:14px; font-size:16px; justify-content:center; margin-top:auto; opacity:0.5; cursor:not-allowed;">
                🛒 Keranjang Masih Kosong
            </button>
        </div>
    </div>
</div>

{{-- Modal Sukses --}}
<div id="modalSukses" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.7); z-index:999; align-items:center; justify-content:center;">
    <div class="card" style="width:440px; border-radius:20px; text-align:center; padding:40px;">
        <div style="font-size:64px; margin-bottom:16px;">✅</div>
        <div class="font-display" style="font-size:24px; font-weight:700; margin-bottom:6px;">Transaksi Berhasil!</div>
        <div id="modalInvoice" style="color:var(--accent2); font-size:15px; font-weight:600; margin-bottom:20px;"></div>

        <div style="background:var(--surface2); border-radius:12px; padding:16px; margin-bottom:20px; text-align:left;">
            <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                <span style="color:var(--muted);">Subtotal</span>
                <span id="modalSubtotal" style="font-weight:600;"></span>
            </div>
            <div style="display:flex; justify-content:space-between; margin-bottom:10px;" id="modalDiskonRow">
                <span style="color:var(--muted);">Diskon</span>
                <span id="modalDiskon" style="color:var(--danger); font-weight:600;"></span>
            </div>
            <div style="border-top:1px dashed var(--border); margin:10px 0;"></div>
            <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                <span style="font-weight:700;">Total Bayar</span>
                <span id="modalTotal" style="font-weight:700; color:var(--success); font-size:18px;"></span>
            </div>
            <div style="display:flex; justify-content:space-between;">
                <span style="color:var(--muted);">Kembalian</span>
                <span id="modalChange" style="font-weight:700; color:var(--accent2); font-size:18px;"></span>
            </div>
        </div>

        <div style="display:flex; gap:10px;">
            <a id="btnStruk" href="#" class="btn btn-ghost" style="flex:1; justify-content:center;">🖨️ Lihat Struk</a>
            <button onclick="transaksiLagi()" class="btn btn-primary" style="flex:1; justify-content:center;">+ Transaksi Baru</button>
        </div>
    </div>
</div>

<script>
let cart = [];
let paymentMethod = 'cash';

// =====================
// SEARCH PRODUK
// =====================
const searchInput = document.getElementById('searchInput');
const searchResults = document.getElementById('searchResults');
let searchTimeout;

searchInput.addEventListener('input', function() {
    clearTimeout(searchTimeout);
    const q = this.value.trim();
    if (q.length < 1) { searchResults.style.display = 'none'; return; }
    searchTimeout = setTimeout(() => {
        fetch(`/api/products/search?q=${encodeURIComponent(q)}`)
            .then(r => r.json())
            .then(products => {
                if (products.length === 0) {
                    searchResults.innerHTML = `
                        <div style="padding:20px; text-align:center; color:var(--muted); font-size:14px;">
                            😕 Produk tidak ditemukan
                        </div>`;
                } else {
                    searchResults.innerHTML = products.map(p => `
                        <div onclick="addToCart(${p.id}, '${p.name.replace(/'/g,"\\'")}', ${p.sell_price}, ${p.stock})"
                             style="padding:12px 16px; cursor:pointer; display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid var(--border); transition:background 0.15s;"
                             onmouseover="this.style.background='var(--surface)'"
                             onmouseout="this.style.background=''">
                            <div>
                                <div style="font-weight:600; font-size:14px;">${p.name}</div>
                                <div style="font-size:12px; color:var(--muted); margin-top:2px;">
                                    SKU: ${p.sku} &nbsp;|&nbsp;
                                    <span style="color:${p.stock <= 5 ? 'var(--danger)' : 'var(--success)'};">Stok: ${p.stock}</span>
                                </div>
                            </div>
                            <div style="text-align:right;">
                                <div style="font-weight:700; color:var(--success);">Rp ${parseInt(p.sell_price).toLocaleString('id-ID')}</div>
                                ${p.stock === 0 ? '<div style="font-size:11px; color:var(--danger);">Stok Habis</div>' : ''}
                            </div>
                        </div>
                    `).join('');
                }
                searchResults.style.display = 'block';
            });
    }, 300);
});

document.addEventListener('click', function(e) {
    if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
        searchResults.style.display = 'none';
    }
});

// =====================
// CART
// =====================
function addToCart(id, name, price, stock) {
    if (stock === 0) { alert('Stok produk ini habis!'); return; }

    searchInput.value = '';
    searchResults.style.display = 'none';

    const existing = cart.find(i => i.id === id);
    if (existing) {
        if (existing.qty >= stock) {
            alert(`Stok ${name} hanya tersisa ${stock}!`);
            return;
        }
        existing.qty++;
    } else {
        cart.push({ id, name, price, stock, qty: 1 });
    }
    renderCart();
    searchInput.focus();
}

function renderCart() {
    const emptyCart = document.getElementById('emptyCart');
    const cartItems = document.getElementById('cartItems');
    const cartFooter = document.getElementById('cartFooter');
    const btnClear = document.getElementById('btnClear');
    const btnBayar = document.getElementById('btnBayar');

    if (cart.length === 0) {
        emptyCart.style.display = 'flex';
        cartItems.style.display = 'none';
        cartFooter.style.display = 'none';
        btnClear.style.display = 'none';
        btnBayar.style.opacity = '0.5';
        btnBayar.style.cursor = 'not-allowed';
        btnBayar.textContent = '🛒 Keranjang Masih Kosong';
        hitungTotal();
        return;
    }

    emptyCart.style.display = 'none';
    cartItems.style.display = 'block';
    cartFooter.style.display = 'block';
    btnClear.style.display = 'block';
    btnBayar.style.opacity = '1';
    btnBayar.style.cursor = 'pointer';
    btnBayar.textContent = '💳 Proses Pembayaran';

    const subtotal = cart.reduce((sum, i) => sum + (i.price * i.qty), 0);

    cartItems.innerHTML = cart.map((item, i) => `
        <div style="display:flex; align-items:center; gap:12px; padding:12px 0; border-bottom:1px solid var(--border);">
            <div style="flex:1; min-width:0;">
                <div style="font-weight:600; font-size:14px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">${item.name}</div>
                <div style="font-size:12px; color:var(--muted); margin-top:2px;">Rp ${parseInt(item.price).toLocaleString('id-ID')} / item</div>
            </div>
            <div style="display:flex; align-items:center; gap:6px; flex-shrink:0;">
                <button onclick="changeQty(${i}, -1)"
                    style="width:30px; height:30px; border-radius:8px; background:var(--surface2); border:1px solid var(--border); color:var(--text); cursor:pointer; font-size:16px; display:flex; align-items:center; justify-content:center;">−</button>
                <span style="font-weight:700; min-width:28px; text-align:center; font-size:15px;">${item.qty}</span>
                <button onclick="changeQty(${i}, 1)"
                    style="width:30px; height:30px; border-radius:8px; background:var(--surface2); border:1px solid var(--border); color:var(--text); cursor:pointer; font-size:16px; display:flex; align-items:center; justify-content:center;">+</button>
            </div>
            <div style="min-width:110px; text-align:right; flex-shrink:0;">
                <div style="font-weight:700; color:var(--success); font-size:14px;">Rp ${(item.price * item.qty).toLocaleString('id-ID')}</div>
            </div>
            <button onclick="removeItem(${i})"
                style="width:30px; height:30px; border-radius:8px; background:rgba(239,68,68,0.1); border:1px solid rgba(239,68,68,0.3); color:var(--danger); cursor:pointer; font-size:14px; display:flex; align-items:center; justify-content:center; flex-shrink:0;">✕</button>
        </div>
    `).join('');

    // Update footer
    const totalQty = cart.reduce((sum, i) => sum + i.qty, 0);
    document.getElementById('cartCount').textContent = `${totalQty} item`;
    document.getElementById('cartSubtotal').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');

    hitungTotal();
}

function changeQty(index, delta) {
    cart[index].qty += delta;
    if (cart[index].qty <= 0) {
        cart.splice(index, 1);
    } else if (cart[index].qty > cart[index].stock) {
        cart[index].qty = cart[index].stock;
        alert(`Stok maksimal ${cart[index].stock}!`);
    }
    renderCart();
}

function removeItem(index) {
    cart.splice(index, 1);
    renderCart();
}

function clearCart() {
    if (!confirm('Kosongkan semua keranjang?')) return;
    cart = [];
    renderCart();
}

// =====================
// HITUNG
// =====================
function hitungTotal() {
    const subtotal = cart.reduce((sum, i) => sum + (i.price * i.qty), 0);
    const discount = parseFloat(document.getElementById('discountInput').value) || 0;
    const total = Math.max(0, subtotal - discount);

    document.getElementById('summarySubtotal').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
    document.getElementById('summaryDiskon').textContent = '-Rp ' + discount.toLocaleString('id-ID');
    document.getElementById('summaryTotal').textContent = 'Rp ' + total.toLocaleString('id-ID');

    hitungKembalian();
}

function hitungKembalian() {
    const total = cart.reduce((sum, i) => sum + (i.price * i.qty), 0) - (parseFloat(document.getElementById('discountInput').value) || 0);
    const paid = parseFloat(document.getElementById('paidInput').value) || 0;
    const change = paid - Math.max(0, total);

    const changeDisplay = document.getElementById('changeDisplay');
    const kembalianBox = document.getElementById('kembalianBox');

    if (change < 0) {
        changeDisplay.textContent = '-Rp ' + Math.abs(change).toLocaleString('id-ID');
        changeDisplay.style.color = 'var(--danger)';
        kembalianBox.style.borderColor = 'rgba(239,68,68,0.3)';
        kembalianBox.style.background = 'rgba(239,68,68,0.08)';
    } else {
        changeDisplay.textContent = 'Rp ' + change.toLocaleString('id-ID');
        changeDisplay.style.color = 'var(--accent2)';
        kembalianBox.style.borderColor = 'rgba(99,102,241,0.2)';
        kembalianBox.style.background = 'rgba(99,102,241,0.08)';
    }
}

function setQuick(amount) {
    document.getElementById('paidInput').value = amount;
    hitungKembalian();
}

function setExact() {
    const subtotal = cart.reduce((sum, i) => sum + (i.price * i.qty), 0);
    const discount = parseFloat(document.getElementById('discountInput').value) || 0;
    const total = Math.max(0, subtotal - discount);
    document.getElementById('paidInput').value = total;
    hitungKembalian();
}

function setPay(method) {
    paymentMethod = method;
    ['cash', 'qris', 'transfer'].forEach(m => {
        const btn = document.getElementById('btn-' + m);
        btn.className = m === method ? 'btn btn-primary' : 'btn btn-ghost';
        btn.style.flexDirection = 'column';
        btn.style.justifyContent = 'center';
        btn.style.padding = '10px 8px';
        btn.style.gap = '4px';
        btn.style.fontSize = '13px';
    });

    const cashSection = document.getElementById('cashSection');
    cashSection.style.display = method === 'cash' ? 'block' : 'none';

    if (method !== 'cash') {
        setExact();
        document.getElementById('changeDisplay').textContent = 'Rp 0';
    }
}

// =====================
// PROSES TRANSAKSI
// =====================
function prosesTransaksi() {
    if (cart.length === 0) return;

    const subtotal = cart.reduce((sum, i) => sum + (i.price * i.qty), 0);
    const discount = parseFloat(document.getElementById('discountInput').value) || 0;
    const total = Math.max(0, subtotal - discount);
    const paid = parseFloat(document.getElementById('paidInput').value) || 0;

    if (paymentMethod === 'cash' && paid < total) {
        alert('⚠️ Uang yang diterima kurang!\n\nTotal: Rp ' + total.toLocaleString('id-ID') + '\nDiterima: Rp ' + paid.toLocaleString('id-ID'));
        return;
    }

    const btnBayar = document.getElementById('btnBayar');
    btnBayar.disabled = true;
    btnBayar.textContent = '⏳ Memproses...';

    fetch('{{ route("transactions.store") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            items: cart.map(i => ({ product_id: i.id, quantity: i.qty })),
            payment_method: paymentMethod,
            paid_amount: paymentMethod === 'cash' ? paid : total,
            discount: discount,
        })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            const change = paymentMethod === 'cash' ? paid - total : 0;

            document.getElementById('modalInvoice').textContent = '# ' + data.invoice_number;
            document.getElementById('modalSubtotal').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
            document.getElementById('modalDiskon').textContent = '-Rp ' + discount.toLocaleString('id-ID');
            document.getElementById('modalTotal').textContent = 'Rp ' + total.toLocaleString('id-ID');
            document.getElementById('modalChange').textContent = 'Rp ' + change.toLocaleString('id-ID');
            document.getElementById('modalDiskonRow').style.display = discount > 0 ? 'flex' : 'none';
            document.getElementById('btnStruk').href = '/transactions/' + data.transaction_id;
            document.getElementById('modalSukses').style.display = 'flex';
        } else {
            alert('❌ ' + data.message);
        }
        btnBayar.disabled = false;
        btnBayar.textContent = '💳 Proses Pembayaran';
    })
    .catch(() => {
        alert('Terjadi kesalahan koneksi!');
        btnBayar.disabled = false;
        btnBayar.textContent = '💳 Proses Pembayaran';
    });
}

function transaksiLagi() {
    cart = [];
    document.getElementById('discountInput').value = 0;
    document.getElementById('paidInput').value = 0;
    document.getElementById('modalSukses').style.display = 'none';
    setPay('cash');
    renderCart();
    searchInput.focus();
}
</script>

@endsection