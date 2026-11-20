@extends('layouts.master')

@section('content')
<div class="card">
    <div class="card-header">Tambah Data Produk</div>
    <div class="card-body">
        <form action="/product" method="POST">
            @csrf
            <div class="row">
                <div class="col-sm-6 mb-3">
                    <label for="name_product" class="form-label">Nama Produk</label>
                    <input id="name_product" type="text" name="name_product" class="form-control @error('name_product') is-invalid @enderror" value="{{ old('name_product') }}">
                    @error('name_product')
                    <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-sm-3 mb-3">
                    <label for="stock_product" class="form-label">Stok Produk</label>
                    <input id="stock_product" type="number" name="stock_product" class="form-control @error('stock_product') is-invalid @enderror" value="{{ old('stock_product') }}">
                    @error('stock_product')
                    <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-sm-3 mb-3">
                    <label for="price_product" class="form-label">Harga Produk</label>
                    <input id="price_product" type="number" name="price_product" class="form-control @error('price_product') is-invalid @enderror" value="{{ old('price_product') }}">
                    @error('price_product')
                    <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12 mb-3">
                    <label for="desc_product" class="form-label">Deskripsi Produk</label>
                    <textarea id="desc_product" name="desc_product" rows="5" class="form-control @error('desc_product') is-invalid @enderror">{{ old('desc_product') }}</textarea>
                    @error('desc_product')
                    <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Tambah Data</button>
                    <a href="/product" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
