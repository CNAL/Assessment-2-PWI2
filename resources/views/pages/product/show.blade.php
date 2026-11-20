@extends('layouts.master')

@section('content')
<h1>Daftar produk kami</h1>
<hr>
<a href="/product/addProduct" class="btn btn-primary mb-3">Tambah Data</a>
@if (session('message'))
<div class="alert alert-success" role="alert">{{ session('message') }}</div>
@endif
<div class="card">
    <div class="card-header">Produk Kami</div>
    <div class="alert alert-primary">
        <b>Nama Toko : </b> {{ $sName }} <br>
        <b>Alamat Toko : </b> {{ $sAddress }} <br>
        <b>Status Toko : </b> {{ $sStatus }}
    </div>
    <div class="card-body">
        <table class="table table-striped table-bordered">
            <thead class="text-center">
                <tr>
                    <th>No</th><th>Nama Produk</th><th>Stok</th>
                    <th>Harga</th><th>Deskripsi</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data_produk as $item)
                <tr>
                    <th scope="row" class="text-center">{{ ($data_produk->perPage() * ($data_produk->currentPage() - 1)) + $loop->iteration }}</th>
                    <td>{{ $item->name_product }}</td>
                    <td class="text-center">{{ $item->stock_product }}</td>
                    <td>Rp. {{ number_format($item->price_product, 0, ',', '.') }}</td>
                    <td>{{ $item->desc_product }}</td>
                    <td>
                        <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#hapus{{ $item->id_product }}">Hapus</button>
                        <a href="{{ url('/product/' . $item->id_product . '/edit') }}" class="btn btn-warning btn-sm">Edit</a>
                        <a href="{{ url('/product/' . $item->id_product) }}" class="btn btn-info btn-sm">Detail</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center">Belum ada data produk.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $data_produk->links('pagination::bootstrap-5') }}
        <div class="mt-2" id="status-pagination">
            Halaman: {{ $data_produk->currentPage() }}<br>
            Jumlah Data: {{ $data_produk->total() }}<br>
            Data Per Halaman: {{ $data_produk->perPage() }}
        </div>
    </div>
</div>
@foreach ($data_produk as $item)
<div class="modal fade" id="hapus{{ $item->id_product }}" tabindex="-1" aria-labelledby="hapusLabel{{ $item->id_product }}" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ url('/product/' . $item->id_product) }}" method="POST" class="modal-content">
            @csrf
            @method('DELETE')
            <div class="modal-header">
                <h5 class="modal-title" id="hapusLabel{{ $item->id_product }}">Konfirmasi Hapus Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">Apakah Anda yakin akan menghapus produk <strong>{{ $item->name_product }}</strong>?</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger">Hapus Data</button>
            </div>
        </form>
    </div>
</div>
@endforeach
@endsection


