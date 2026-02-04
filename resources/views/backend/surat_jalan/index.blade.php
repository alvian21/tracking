@extends('backend.main')
@section('title', 'Surat Jalan')
@section('content')
    <section class="section">
        <div class="section-header">
            <h1>Surat Jalan</h1>
        </div>
        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header  container-fluid d-flex justify-content-between">
                            <h4 class="text-dark"><i class="fas fa-list pr-2"></i> Surat Jalan</h4>
                            <div class="row">
                                <div class="col-md-12 text-right">
                                    @can('surat-jalan.create')
                                        <a href="#" data-toggle="modal" data-target="#addModal" class="btn btn-primary">Kelola
                                            Surat Jalan</a>
                                    @endcan
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped" id="table-surat-jalan">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>No. Surat Jalan</th>
                                            <th>Status</th>
                                            <th>Asal</th>
                                            <th>Tujuan</th>
                                            <th>Dibuat Oleh</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($suratJalans as $index => $sj)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $sj->sj_number }}</td>
                                                <td>
                                                    @if($sj->status == 'DRAFT')
                                                        <span class="badge badge-secondary">DRAFT</span>
                                                    @elseif($sj->status == 'IN_TRANSIT')
                                                        <span class="badge badge-primary">DIKIRIM</span>
                                                    @elseif($sj->status == 'DELIVERED')
                                                        <span class="badge badge-success">DITERIMA</span>
                                                    @else
                                                        <span class="badge badge-danger">DIBATALKAN</span>
                                                    @endif
                                                </td>
                                                <td>{{ $sj->origin_address }}</td>
                                                <td>{{ $sj->destination_address }}</td>
                                                <td>{{ $sj->creator->name }}</td>
                                                <td>
                                                    <a href="{{ route('surat_jalan.show', $sj->id) }}"
                                                        class="btn btn-info btn-sm">Detail / QR</a>
                                                    @if($sj->status == 'DRAFT')
                                                        @can('surat-jalan.update')
                                                            <a href="{{ route('surat_jalan.edit', $sj->id) }}"
                                                                class="btn btn-warning btn-sm">Edit</a>
                                                        @endcan
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Modal Add --}}
    <div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="addModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Buat Surat Jalan Baru</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="formSuratJalan" method="POST" action="{{ route('surat_jalan.store') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Alamat Asal</label>
                                    <textarea name="origin_address" class="form-control" required rows="3"></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Alamat Tujuan</label>
                                    <textarea name="destination_address" class="form-control" required rows="3"></textarea>
                                </div>
                            </div>
                        </div>

                        <hr>
                        <h6>Daftar Barang</h6>
                        <table class="table table-sm" id="table-items">
                            <thead>
                                <tr>
                                    <th>Nama Barang</th>
                                    <th>Qty</th>
                                    <th>Satuan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="item-list">
                                <tr class="item-row">
                                    <td>
                                        <div class="form-group mb-0">
                                            <input type="text" name="items[0][name]" class="form-control" required>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="form-group mb-0">
                                            <input type="number" name="items[0][qty]" class="form-control" required min="1">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="form-group mb-0">
                                            <input type="text" name="items[0][uom]" class="form-control" placeholder="PCS">
                                        </div>
                                    </td>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                        <button type="button" class="btn btn-success btn-sm" id="add-item">Tambah Baris</button>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


@endsection
@push('scripts')
    <script>
        $(document).ready(function () {
            let itemIndex = 1;
            $('#add-item').on('click', function () {
                let html = `
                                    <tr>
                                        <td>
                                            <div class="form-group mb-0">
                                                <input type="text" name="items[${itemIndex}][name]" class="form-control" required>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="form-group mb-0">
                                                <input type="number" name="items[${itemIndex}][qty]" class="form-control" required min="1">
                                            </div>
                                        </td>
                                        <td>
                                            <div class="form-group mb-0">
                                                <input type="text" name="items[${itemIndex}][uom]" class="form-control" placeholder="PCS">
                                            </div>
                                        </td>
                                        <td><button type="button" class="btn btn-danger btn-sm remove-item">X</button></td>
                                    </tr>
                                `;
                $('#item-list').append(html);
                itemIndex++;
            });

            $(document).on('click', '.remove-item', function () {
                $(this).closest('tr').remove();
            });
        })
    </script>
@endpush