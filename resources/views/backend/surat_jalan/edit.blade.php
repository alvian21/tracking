@extends('backend.main')
@section('title', 'Edit Surat Jalan')
@section('content')
    <section class="section">
        <div class="section-header">
            <div class="section-header-back">
                <a href="{{ route('surat_jalan.index') }}" class="btn btn-icon"><i class="fas fa-arrow-left"></i></a>
            </div>
            <h1>Edit Surat Jalan</h1>
        </div>

        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Form Edit {{ $sj->sj_number }}</h4>
                        </div>
                        <form method="POST" action="{{ route('surat_jalan.update', $sj->id) }}">
                            @csrf
                            @method('PUT')
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Alamat Asal</label>
                                            <textarea name="origin_address" class="form-control" required
                                                rows="3">{{ old('origin_address', $sj->origin_address) }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Alamat Tujuan</label>
                                            <textarea name="destination_address" class="form-control" required
                                                rows="3">{{ old('destination_address', $sj->destination_address) }}</textarea>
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
                                        @foreach($sj->items as $index => $item)
                                            <tr>
                                                <td>
                                                    <div class="form-group mb-0">
                                                        <input type="text" name="items[{{ $index }}][name]" class="form-control"
                                                            value="{{ $item->item_name }}" required>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group mb-0">
                                                        <input type="number" name="items[{{ $index }}][qty]" class="form-control"
                                                            value="{{ $item->qty }}" required min="1">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group mb-0">
                                                        <input type="text" name="items[{{ $index }}][uom]" class="form-control"
                                                            value="{{ $item->uom }}">
                                                    </div>
                                                </td>
                                                <td>
                                                    @if($index > 0)
                                                        <button type="button" class="btn btn-danger btn-sm remove-item">X</button>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <button type="button" class="btn btn-success btn-sm" id="add-item">Tambah Baris</button>
                            </div>
                            <div class="card-footer text-right">
                                <a href="{{ route('surat_jalan.index') }}" class="btn btn-secondary">Batal</a>
                                <button type="submit" class="btn btn-primary">Perbarui</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            let itemIndex = {{ $sj->items->count() }};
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