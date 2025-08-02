@extends('layouts.app')

@section('content_title', 'Data Kategori')

@section('content')

    <div class="card">
        <div class="p-2 d-flex justify-content-between border">
            <h4 class="h3">Data Kategori</h4>
            <div>
                <x-kategori.form-kategori />
            </div>
        </div>

        <div class="card-body">
            <x-alert :errors="$errors" />

            <table class="table table-sm" id="table2">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($kategori as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->nama_kategori }}</td>
                            <td>{{ $item->deskripsi }}</td>
                            <td>
                                <div class="d-flex align-items-center mx-1">
                                    <x-kategori.form-kategori :id="$item->id" />
                                    <form action="{{ route('master-data.kategori.destroy', $item->id) }}" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger mx-1"
                                            data-confirm-delete="true">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach

                    @if ($kategori->isEmpty())
                        <tr>
                            <td colspan="4" class="text-center text-muted">Data kategori belum tersedia.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

@endsection
