@extends('layouts.master')

@section('content')
<h1>Detail Produk</h1>
<hr>
<div class="card">
    <div class="card-header">Detail Produk</div>
    <div class="card-body">
        <h2 class="h4">{{ $detail_produk->name_product }}</h2>
        <ul class="list-group list-group-flush mb-3">
            <li class="list-group-item">Harga: Rp. {{ number_format($detail_produk->price_product, 0, ',', '.') }}</li>
            <li class="list-group-item">Stok: {{ $detail_produk->stock_product }} pcs</li>
            <li class="list-group-item">Deskripsi: {{ $detail_produk->desc_product }}</li>
        </ul>
        <p class="text-muted">Terakhir diperbarui: {{ $detail_produk->updated_at }}</p>
        <a href="/product" class="btn btn-primary">Kembali ke product</a>
        <a href="{{ url('/product/' . $detail_produk->id_product . '/edit') }}" class="btn btn-warning">Edit Produk</a>
    </div>
</div>
@endsection
