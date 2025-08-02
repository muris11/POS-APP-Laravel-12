@extends('layouts.app')

@section('content_title', 'Pengeluaran Barang / Transaksi')

@section('content')
    <div class="card">
        <x-alert :errors="$errors" />
        <form action="{{ route('pengeluaran-barang.store') }}" method="POST" id="form-pengeluaran-barang">
            @csrf
            <div id="data-hidden"></div>

            <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
                <h4 class="h5">Pengeluaran Barang</h4>
            </div>

            <div class="card-body">
                <div class="d-flex">
                    <div class="w-100">
                        <label for="select2">Produk</label>
                        <select name="select2" id="select2" class="form-control"></select>
                    </div>
                    <div class="mx-1">
                        <label for="current_stok">Stok Tersedia</label>
                        <input type="number" id="current_stok" class="form-control" style="width: 100px;" readonly>
                    </div>
                    <div class="mx-1">
                        <label for="harga_jual">Harga</label>
                        <input type="number" id="harga_jual" class="form-control" style="width: 100px;" readonly>
                    </div>
                    <div class="mx-1">
                        <label for="qty">Qty</label>
                        <input type="number" id="qty" class="form-control" style="width: 100px;" min="1">
                    </div>
                    <div class="mx-1" style="padding-top: 32px;">
                        <button type="button" class="btn btn-dark" id="btn-add">Tambahkan</button>
                    </div>
                </div>
            </div>

            {{-- Table & Payment Input Sekarang berada DI DALAM FORM --}}
            <div class="row">
                <div class="col-9">
                    <div class="card">
                        <div class="card-body">
                            <table class="table table-sm" id="table-produk">
                                <thead>
                                    <tr>
                                        <th>Nama Produk</th>
                                        <th>Qty</th>
                                        <th>Harga</th>
                                        <th>Sub Total</th>
                                        <th>Opsi</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-3">
                    <div class="card">
                        <div class="card-body">
                            <div>
                                <label for="total">Total</label>
                                <input type="number" id="total" class="form-control" readonly>
                            </div>
                            <div>
                                <label for="kembalian">Kembalian</label>
                                <input type="number" id="kembalian" class="form-control" readonly>
                            </div>
                            <div>
                                <label for="bayar">Jumlah Bayar</label>
                                <input type="number" id="bayar" name="bayar" class="form-control" min="1" required>
                            </div>
                            <div>
                                <button type="submit" class="btn btn-primary w-100 mt-3">
                                    Simpan Transaksi
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form> {{-- Tutup form DIPINDAH KE SINI --}}
    </div>
@endsection


@push('script')
    <script>
        $(document).ready(function() {
            let selectedProduk = {};

            function hitungTotal() {
                let total = 0;
                $('#table-produk tbody tr').each(function() {
                    const subTotal = parseInt($(this).find("td:eq(3)").text(), 10) || 0;
                    total += subTotal;
                });
                $("#total").val(total);
            }

            $('#select2').select2({
                theme: 'bootstrap',
                placeholder: 'Cari Produk...',
                ajax: {
                    url: "{{ route('get-data.produk') }}",
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            search: params.term
                        };
                    },
                    processResults: function(data) {
                        data.forEach(function(item) {
                            selectedProduk[item.id] = item;
                        });
                        return {
                            results: data.map(function(item) {
                                return {
                                    id: item.id,
                                    text: item.nama_produk
                                };
                            })
                        };
                    },
                    cache: true
                },
                minimumInputLength: 3
            });

            $("#select2").on("change", function() {
                let id = $(this).val();

                $.get("{{ route('get-data.cek-stok') }}", {
                    id
                }, function(response) {
                    $("#current_stok").val(response);
                }, 'json');

                $.get("{{ route('get-data.cek-harga') }}", {
                    id
                }, function(response) {
                    $("#harga_jual").val(response);
                }, 'json');
            });

            $("#btn-add").on("click", function() {
                const selectedId = $("#select2").val();
                const qty = parseInt($("#qty").val(), 10);
                const currentStok = parseInt($("#current_stok").val(), 10);
                const hargaJual = parseInt($("#harga_jual").val(), 10);
                const subTotal = qty * hargaJual;

                if (!selectedId || !qty) {
                    alert("Silahkan pilih produk terlebih dahulu dan tentukan jumlahnya");
                    return;
                }

                if (qty > currentStok) {
                    alert("Jumlah barang tidak tersedia");
                    return;
                }

                const produk = selectedProduk[selectedId];
                let exist = false;

                $('#table-produk tbody tr').each(function() {
                    const rowProduk = $(this).find('td:first').text();
                    if (rowProduk === produk.nama_produk) {
                        let currentQty = parseInt($(this).find("td:eq(1)").text(), 10);
                        let newQty = currentQty + qty;
                        $(this).find("td:eq(1)").text(newQty);
                        exist = true;
                        return false;
                    }
                });

                if (!exist) {
                    const row = `
                    <tr data-id="${produk.id}">
                        <td>${produk.nama_produk}</td>
                        <td>${qty}</td>
                        <td>${hargaJual}</td>
                        <td>${subTotal}</td>
                        <td>
                            <button type="button" class="btn btn-danger btn-sm btn-remove">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
                    $("#table-produk tbody").append(row);
                }

                $("#select2").val(null).trigger("change");
                $("#qty").val(null);
                $("#current_stok").val(null);
                $("#harga_jual").val(null);
                hitungTotal();
            });

            $('#table-produk').on("click", ".btn-remove", function() {
                $(this).closest("tr").remove();
                hitungTotal();
            });

            $("#form-pengeluaran-barang").on("submit", function() {
                $("#data-hidden").html("");

                $("#table-produk tbody tr").each(function(index, row) {
                    const namaProduk = $(row).find("td:eq(0)").text();
                    const qty = $(row).find("td:eq(1)").text();
                    const produkId = $(row).data("id");
                    const hargaJual = $(row).find("td:eq(2)").text();
                    const subTotal = $(row).find("td:eq(3)").text();

                    const inputs = `
                    <input type="hidden" name="produk[${index}][nama_produk]" value="${namaProduk}"/>
                    <input type="hidden" name="produk[${index}][qty]" value="${qty}"/>
                    <input type="hidden" name="produk[${index}][produk_id]" value="${produkId}"/>
                    <input type="hidden" name="produk[${index}][harga_jual]" value="${hargaJual}"/>
                    <input type="hidden" name="produk[${index}][sub_total]" value="${subTotal}"/>
                `;
                    $("#data-hidden").append(inputs);
                });
            });

            $("#bayar").on("input", function() {
                const total = parseInt($("#total").val()) || 0;
                const bayar = parseInt($(this).val()) || 0;
                const kembalian = bayar - total;
                $("#kembalian").val(kembalian);
            });
        });
    </script>
@endpush
