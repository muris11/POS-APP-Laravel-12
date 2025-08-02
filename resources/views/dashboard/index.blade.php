@extends('layouts.app')

@section('content_title', 'Dashboard')

@section('content')
    <div class="row">
        <x-dashboard-card type=" bg-info" icon="fas fa-users" label="Total Users" value="{{ $totalUsers }}" />
        <x-dashboard-card type=" bg-warning" icon="fas fa-suitcase" label="Total Produk" value="{{ $totalProduk }}" />
        <x-dashboard-card type=" bg-success" icon="fas fa-shopping-bag" label="Total Order" value="{{ $totalOrder }}" />
        <x-dashboard-card type=" bg-teal" icon="fas fa-dollar-sign" label="Total Pendapatan" value="{{ $totalPendapatan }}" />
    </div>

    <div class="row">
        <div class="col-8">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Transaksi Terakhir</div>
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Tanggal Transaksi</th>
                                <th>Nomor Transaksi</th>
                                <th>Jumlah Item</th>
                                <th>Total Harga</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($latestOrder as $item)
                                <tr>
                                    <td>{{ $item->tanggal_transaksi }}</td>
                                    <td>{{ $item->nomor_pengeluaran }}</td>
                                    <td>{{ $item->items->count() }} <small>Item</small></td>
                                    <td>Rp. {{ number_format($item->total_harga) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-footer">
                    Menampilkan 5 Data Transaksi Terbaru
                </div>
            </div>
        </div>
        <div class="col-4">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Produk Terlaris</div>
                </div>
                <div class="card-body">
                    <table class=" table table-sm">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 20px">No</th>
                                <th class="text-center">Nama Produk</th>
                                <th class="text-center">Jumlah Terjual</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($produkTerlaris as $index => $item)
                                <tr>
                                    <td class="text-center" style="width: 20px">{{ $index + 1  }}</td>
                                    <td class="text-center">{{ $item->nama_produk }}</td>
                                    <td class="text-center">{{ $item->total_terjual }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
