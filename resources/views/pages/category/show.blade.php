@extends('layouts.master')

@section('content')
<h1>Daftar Kategori</h1>
<hr>
@if (session('message'))
<div class="alert alert-success" role="alert">{{ session('message') }}</div>
@endif
<div class="card">
    <div class="card-header">Kategori Kami</div>
    <div class="card-body">
        <table class="table table-striped table-bordered">
            <thead><tr><th scope="col">No</th><th scope="col">Nama Kategori</th><th scope="col">Deskripsi</th><th scope="col">Aksi</th></tr></thead>
            <tbody>
                @forelse ($kategori as $item)
                <tr>
                    <th scope="row">{{ $kategori->firstItem() + $loop->index }}</th>
                    <td>{{ $item->category_name }}</td>
                    <td>{{ $item->description }}</td>
                    <td>
                        {{-- Modul 10 hanya mengimplementasikan daftar kategori. --}}
                        <button type="button" class="btn btn-warning btn-sm" disabled title="Belum diimplementasikan pada modul ini">Edit</button>
                        <button type="button" class="btn btn-danger btn-sm" disabled title="Belum diimplementasikan pada modul ini">Hapus</button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center">Data yang anda cari tidak ada</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $kategori->links('pagination::bootstrap-5') }}
        <div class="mt-2">
            Halaman: {{ $kategori->currentPage() }}<br>
            Jumlah Data: {{ $kategori->total() }}<br>
            Data Per Halaman: {{ $kategori->perPage() }}
        </div>
    </div>
</div>
@endsection
