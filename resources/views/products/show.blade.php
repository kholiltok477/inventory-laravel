@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="container">
    <div class="panel" style="max-width:920px;margin:0 auto;">
        <div class="d-flex justify-content-between align-items-start mb-3">
            <div>
                <h3 class="mb-0">{{ $product->name }}</h3>
                <div class="muted-panel">Detail produk lengkap dan stok saat ini.</div>
            </div>
            <div class="text-end">
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>
        </div>

        <dl class="row">
            <dt class="col-sm-3">Deskripsi</dt>
            <dd class="col-sm-9">{{ $product->description ?? '-' }}</dd>

            <dt class="col-sm-3">Kategori</dt>
            <dd class="col-sm-9">{{ $product->kategori ?? '-' }}</dd>

            <dt class="col-sm-3">Harga</dt>
            <dd class="col-sm-9">Rp {{ number_format($product->price, 0, ',', '.') }}</dd>

            <dt class="col-sm-3">Stok</dt>
            <dd class="col-sm-9">{{ number_format($product->stock) }}</dd>

            <dt class="col-sm-3">Nilai Stok</dt>
            <dd class="col-sm-9">Rp {{ number_format($product->nilai_stock ?? 0, 0, ',', '.') }}</dd>
        </dl>

        <div class="mt-3">
            <h5>Barcode</h5>
            @if($product->barcode)
                <div class="card card-ghost p-3 text-center">
                    {{-- Client-side SVG barcode for presentation (no PHP GD required) --}}
                    <svg id="barcode-svg" jsbarcode-format="CODE128" jsbarcode-value="{{ $product->barcode }}" jsbarcode-textmargin="0" style="max-width:320px; width:100%; height:auto; display:inline-block;"></svg>
                    <div class="mt-2 small muted-panel">{{ $product->barcode }}</div>
                    <div class="mt-2">
                        <button id="download-barcode" class="btn btn-sm btn-outline-secondary">Download PNG</button>
                    </div>
                </div>
            @else
                <div class="muted-panel">Belum ada barcode</div>
            @endif
        </div>

        <div class="mt-4 d-flex gap-2">
            <a href="{{ route('products.index') }}" class="btn btn-primary">Kembali</a>
            @can('update', $product)
                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning">Edit</a>
            @endcan
            @can('delete', $product)
                <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            @endcan
        </div>
    </div>
</div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            try {
                // barcode SVG(s) are initialized globally by layout script — only keep download logic here

                // allow downloading as PNG image for presentation
                const svg = document.getElementById('barcode-svg');
                const btn = document.getElementById('download-barcode');
                if (btn && svg) {
                    btn.addEventListener('click', function () {
                        // convert SVG to PNG using canvas
                        const serializer = new XMLSerializer();
                        const svgStr = serializer.serializeToString(svg);
                        const img = new Image();
                        const svgBlob = new Blob([svgStr], { type: 'image/svg+xml;charset=utf-8' });
                        const url = URL.createObjectURL(svgBlob);
                        img.onload = function () {
                            const canvas = document.createElement('canvas');
                            canvas.width = img.width || 600;
                            canvas.height = img.height || 200;
                            const ctx = canvas.getContext('2d');
                            ctx.fillStyle = '#fff';
                            ctx.fillRect(0,0,canvas.width,canvas.height);
                            ctx.drawImage(img, 0, 0);
                            URL.revokeObjectURL(url);
                            const a = document.createElement('a');
                            a.download = '{{ $product->kode_product ?? ($product->id) }}-barcode.png';
                            a.href = canvas.toDataURL('image/png');
                            a.click();
                        };
                        img.src = url;
                    });
                }
            } catch (e) {
                console.error('Barcode render failed', e);
            }
        });
    </script>
@endsection