@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
<div class="container">
    <div class="panel" style="max-width:900px; margin:0 auto;">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="mb-0">Tambah Produk</h3>
                <div class="muted-panel">Isi detail produk baru dengan jelas agar mudah dicari.</div>
            </div>
            <div>
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>
        </div>

        <form action="{{ route('products.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="kode_product" class="form-label">Kode Produk</label>
                <input type="text" class="form-control" id="kode_product" name="kode_product" value="{{ old('kode_product') }}" required placeholder="Kode unik produk">
            </div>

            <div class="mb-3">
                <label for="name" class="form-label">Nama Produk</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required placeholder="Nama produk">
            </div>

            <div class="mb-3">
                <label for="kategori" class="form-label">Kategori</label>
                <input type="text" class="form-control" id="kategori" name="kategori" value="{{ old('kategori') }}" placeholder="(contoh: Sembako, Minuman)">
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea class="form-control" id="description" name="description" rows="3">{{ old('description') }}</textarea>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="stock" class="form-label">Stok</label>
                    <input type="number" class="form-control" id="stock" name="stock" value="{{ old('stock',0) }}" required min="0">
                </div>
                <div class="col-md-6">
                    <label for="price" class="form-label">Harga</label>
                    <input type="number" class="form-control" id="price" name="price" value="{{ old('price',0) }}" step="0.01" required>
                </div>
            </div>

            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-primary">Buat Produk</button>
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection