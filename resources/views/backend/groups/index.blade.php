@extends('backend.main')
@section('title', 'Daftar Group (Department)')
@section('content')
    <section class="section">
        <div class="section-header">
            <h1>Daftar Group</h1>
        </div>
        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header container-fluid d-flex justify-content-between">
                            <h4 class="text-dark"><i class="fas fa-users-cog pr-2"></i> Daftar Group</h4>
                            <div class="row">
                                <div class="col-md-12 text-right">
                                    <a href="{{ route('groups.create') }}" class="btn btn-primary">Tambah Group</a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Nama Group</th>
                                            <th>Keterangan</th>
                                            <th>Jumlah User</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($groups as $index => $group)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $group->name }}</td>
                                                <td>{{ $group->description }}</td>
                                                <td>{{ $group->users_count }}</td>
                                                <td>
                                                    <a href="{{ route('groups.edit', $group->id) }}"
                                                        class="btn btn-warning btn-sm">Edit</a>
                                                    <form action="{{ route('groups.destroy', $group->id) }}" method="POST"
                                                        class="d-inline"
                                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus group ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                                    </form>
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
@endsection