
@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center my-4">
        <h1 class="h3 text-gray-800 mb-0">Data Pemilik Hewan</h1>
        <a href="{{ route('tutors.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Pemilik
        </a>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('tutors.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="search" class="form-control"
                       placeholder="Cari nama atau nomor identitas..."
                       value="{{ $search ?? '' }}">
                <button type="submit" class="btn btn-secondary">Cari</button>
                <a href="{{ route('tutors.index') }}" class="btn btn-outline-secondary">Reset</a>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-3 py-3">Nama Pemilik</th>
                            <th class="px-3 py-3">Nomor Identitas</th>
                            <th class="px-3 py-3">Nomor Telepon</th>
                            <th class="px-3 py-3">Alamat</th>
                            <th class="px-3 py-3 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tutors as $tutor)
                            <tr>
                                <td class="px-3 py-3">{{ $tutor->name }}</td>
                                <td class="px-3 py-3">{{ $tutor->cpf }}</td>
                                <td class="px-3 py-3">{{ $tutor->phone }}</td>
                                <td class="px-3 py-3">{{ $tutor->address }}</td>
                                <td class="px-3 py-3 text-end">
                                    <a href="{{ route('tutors.show', $tutor) }}" class="btn btn-sm btn-info text-white">Lihat</a>
                                    <a href="{{ route('tutors.edit', $tutor) }}" class="btn btn-sm btn-warning">Ubah</a>
                                    <form action="{{ route('tutors.destroy', $tutor) }}" method="POST" class="d-inline form-delete">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    Belum ada data pemilik hewan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($tutors->hasPages())
            <div class="card-footer">
                {{ $tutors->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
