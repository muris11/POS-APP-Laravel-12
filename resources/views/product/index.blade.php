@extends('layouts.app')
@section('content_title', 'Data Produk')
@section('content')

    <div class="card">
        <div class="p-2 d-flex justify-content-between border">
            <h4 class="h3">Data Produk</h4>
            <div>
                <x-product.form-product />
            </div>
        </div>

        <div class="card-body">
            <x-alert :errors="$errors" />

            <table class="table table-sm" id="table2">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>SKU</th>
                        <th>Nama Produk</th>
                        <th>Harga Jual</th>
                        <th>Harga Beli</th>
                        <th>Stok</th>
                        <th>Aktif</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $index => $product)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $product->sku }}</td>
                            <td>{{ $product->nama_produk }}</td>
                            <td>Rp. {{ number_format($product->harga_jual) }}</td>
                            <td>Rp. {{ number_format($product->harga_beli_pokok) }}</td>
                            <td>{{ number_format($product->stok) }}</td>
                            <td>
                                <p class="badge badge-{{ $product->is_active ? 'success' : 'danger' }}">
                                    {{ $product->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                </p>
                            </td>
                            <td>
                                <div class="d-flex align-items-center mx-1">
                                    <x-product.form-product :id="$product->id" />
                                    <a href="{{ route('master-data.product.destroy', $product->id) }}"
                                        class="btn btn-sm btn-outline-danger mx-1" data-confirm-delete="true">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

@endsection
