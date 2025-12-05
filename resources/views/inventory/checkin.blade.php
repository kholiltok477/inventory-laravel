@extends('layouts.app')

@section('title', 'Check In Produk')

@section('content')
  <div class="container">
    <div class="panel" style="max-width:820px;margin:0 auto;">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
          <h3 class="mb-0">Check In Produk</h3>
          <div class="muted-panel">Tambahkan stok masuk dengan jelas (tanggal & jumlah).</div>
        </div>
        <div>
          <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Daftar Produk</a>
        </div>
      </div>


      <form action="{{ route('inventory.checkin.store') }}" method="POST" class="w-100" novalidate>
        @csrf

        <div class="mb-3 d-flex gap-2 align-items-start">
          <div style="flex:1;">
            <label for="barcode" class="form-label">Barcode Produk</label>
            <input type="text" id="barcode" class="form-control" placeholder="Scan atau ketik barcode" autocomplete="off" autofocus>
            <div id="barcode-feedback" class="small muted-panel mt-1" style="display:none;color:#b91c1c;"></div>
          </div>
          <div style="width:180px;display:flex;align-items:end;">
            <button type="button" class="btn btn-outline-secondary w-100" data-bs-toggle="modal" data-bs-target="#scanModal">Simulasi Scan</button>
          </div>
        </div>

        <div class="mb-3">
          <label for="product_id" class="form-label">Produk</label>
          <select name="product_id" id="product_id" class="form-control" required>
            <option value="">Pilih produk</option>
            @foreach($products as $product)
              <option value="{{ $product->id }}" data-barcode="{{ $product->barcode }}">{{ $product->nama ?? $product->name ?? $product->kode_produk }} @if($product->barcode) <small class="text-muted">({{ $product->barcode }})</small> @endif</option>
            @endforeach
          </select>
        </div>

        <div class="mb-3">
          <label for="quantity" class="form-label">Kuantitas</label>
          <input type="number" name="quantity" id="quantity" class="form-control" min="1" value="{{ old('quantity',1) }}" required>
        </div>

        <div class="mb-3">
          <label for="date" class="form-label">Tanggal</label>
          <input type="date" name="date" id="date" class="form-control" value="{{ old('date', now()->toDateString()) }}" required>
        </div>

        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-primary">Check In</button>
          <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
      </form>
    </div>
  </div>

  <!-- Scan simulator modal -->
  <div class="modal fade" id="scanModal" tabindex="-1" aria-labelledby="scanModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="scanModalLabel">Simulasi Scan Barcode</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            @foreach($products as $p)
              <div class="col-12 col-md-6">
                <div class="card p-2 d-flex align-items-center gap-2">
                  <div class="w-100 d-flex justify-content-between align-items-center">
                    <div>
                      <div class="fw-semibold">{{ $p->name ?? $p->nama ?? '-' }}</div>
                      <div class="small muted-panel">SKU: {{ $p->kode_product ?? '-' }} • Stok: {{ $p->stock }}</div>
                    </div>
                    <div style="min-width:120px;text-align:center;">
                      @if(!empty($barcodes[$p->id]))
                        <svg class="barcode-inline" jsbarcode-format="CODE128" jsbarcode-value="{{ $barcodes[$p->id] }}" jsbarcode-width="1" jsbarcode-height="36" jsbarcode-displayValue="false"></svg>
                      @else
                        <div class="muted-panel small">-</div>
                      @endif
                      <div class="small muted-panel mt-1">{{ $p->barcode ?? ($p->kode_product ?? '') }}</div>
                    </div>
                  </div>
                  <div class="w-100 d-flex justify-content-end mt-2">
                    <div class="d-flex gap-2 justify-content-end">
                      <button type="button" class="btn btn-sm btn-outline-secondary copy-barcode" data-barcode="{{ $p->barcode ?? ($p->kode_product ?? '') }}">Salin</button>
                      <button type="button" class="btn btn-sm btn-primary use-barcode" data-id="{{ $p->id }}" data-barcode="{{ $p->barcode ?? ($p->kode_product ?? '') }}">Pilih</button>
                    </div>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
        </div>
      </div>
    </div>
  </div>

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const barcodeInput = document.getElementById('barcode');
  const productSelect = document.getElementById('product_id');
  const qtyInput = document.getElementById('quantity');
  const feedback = document.getElementById('barcode-feedback');

  const normalize = (s) => (s || '').toString().replace(/[\s\-\_]+/g, '').toLowerCase();

  const findByBarcode = (val) => {
    const target = normalize(val);
    if (!target) return null;
    for (let i = 0; i < productSelect.options.length; i++) {
      const opt = productSelect.options[i];
      const bc = normalize(opt.dataset.barcode || opt.textContent || '');
      if (!bc) continue;
      if (bc === target) return opt.value;
    }
    return null;
  };

  let debounceTimer = null;
  const attemptMatch = (triggeredByEnter = false) => {
    const val = barcodeInput.value.trim();
    const matched = findByBarcode(val);

    if (matched) {
      productSelect.value = matched;
      feedback.style.display = 'none';
      if (qtyInput) qtyInput.focus();
    } else {
      if (triggeredByEnter) {
        feedback.textContent = 'Barcode tidak ditemukan.';
        feedback.style.display = 'block';
        productSelect.value = '';
      } else {
        feedback.style.display = 'none';
      }
    }
  };

  if (barcodeInput) {
    barcodeInput.addEventListener('input', function () {
      clearTimeout(debounceTimer);
      debounceTimer = setTimeout(() => attemptMatch(false), 220);
    });

    barcodeInput.addEventListener('keydown', function (e) {
      if (e.key === 'Enter') {
        e.preventDefault();
        attemptMatch(true);
      }
      if (e.key === 'Escape') {
        barcodeInput.value = '';
        productSelect.value = '';
        feedback.style.display = 'none';
      }
    });
  }

  // copy barcode buttons
  document.querySelectorAll('.copy-barcode').forEach(btn => {
    btn.addEventListener('click', async function () {
      const bc = this.dataset.barcode || '';
      try {
        await navigator.clipboard.writeText(bc);
        this.textContent = 'Tersalin';
        setTimeout(() => this.textContent = 'Salin', 1200);
      } catch (e) {
        alert('Gagal menyalin ke clipboard.');
      }
    });
  });

  // modal handler for "Pilih" buttons
  document.querySelectorAll('.use-barcode').forEach(btn => {
    btn.addEventListener('click', function () {
      const bc = this.dataset.barcode || '';
      const pid = this.dataset.id;
      if (barcodeInput) barcodeInput.value = bc;
      if (productSelect) productSelect.value = pid;
      const modalEl = document.getElementById('scanModal');
      const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
      modal.hide();
      if (qtyInput) qtyInput.focus();
    });
  });
});
</script>
@endsection
@endsection