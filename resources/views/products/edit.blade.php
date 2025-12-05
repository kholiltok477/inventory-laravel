@extends('layouts.app')
@section('title', 'Edit Produk')
@section('content')
<div class="container">
    <div class="panel" style="max-width:920px;margin:0 auto;">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="mb-0">Edit Produk</h3>
                <div class="muted-panel">Perbarui data produk dengan hati-hati (kode produk tidak bisa diubah).</div>
            </div>
            <div>
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>
        </div>

        <form action="{{ route('products.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
        <label class="form-label">Kode Produk</label>
        {{-- Disabled agar user tidak bisa sembarangan ganti kode --}}
        <input type="text" class="form-control" value="{{ $product->kode_product }}" disabled>
        {{-- Input hidden tidak diperlukan karena kita pakai 'sometimes' di validasi --}}
        </div>

        <div class="mb-3">
            <label for="name" class="form-label">Nama Produk</label>
            <input type="text" class="form-control" id="name" name="name"
                   value="{{ old('name', $product->name) }}" required>
        </div>

        <div class="mb-3">
            <label for="kategori" class="form-label">Kategori</label>
            <input type="text" class="form-control" id="kategori" name="kategori"
                   value="{{ old('kategori', $product->kategori) }}" placeholder="(opsional)">
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Deskripsi</label>
            <textarea class="form-control" id="description" name="description" required>{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="stock" class="form-label">Stok</label>
            <input type="number" class="form-control" id="stock" name="stock"
                   value="{{ old('stock', $product->stock) }}" required>
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Harga</label>
            <input type="number" class="form-control" id="price" name="price" step="0.01"
                   value="{{ old('price', $product->price) }}" required>
        </div>

                <button type="submit" class="btn btn-primary">Update Produk</button>
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Batal</a>
    </form>
    </div>
</div>
@endsection