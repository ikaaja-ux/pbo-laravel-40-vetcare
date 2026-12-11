
@extends('layouts.app')

@section('content')
<div class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Data Spesies Hewan</h2>
        <a href="{{ route('species.create') }}" class="btn btn-primary">Tambah Spesies</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form method="GET" action="{{ route('species.index') }}" class="mb-3">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Cari nama spesies..." value="{{ $search }}">
            <button class="btn btn-outline-secondary" type="submit">Cari</button>
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="px-3 py-3">No.</th>
                        <th class="px-3 py-3">Nama Spesies</th>
                        <th class="px-3 py-3">Jumlah Ras</th>
                        <th class="px-3 py-3">Jumlah Hewan</th>
                        <th class="text-end px-3 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($species as $specie)
                        <tr>
                            <td class="px-3 py-3">{{ $specie->id }}</td>
                            <td class="px-3 py-3"><strong>{{ $specie->name }}</strong></td>
                            <td class="px-3 py-3">
                                <span class="badge bg-info text-dark">{{ $specie->races_count }}</span>
                            </td>
                            <td class="px-3 py-3">
                                <span class="badge bg-secondary">{{ $specie->animals_count }}</span>
                            </td>
                            <td class="text-end px-3 py-3">
                                <a href="{{ route('species.edit', $specie) }}" class="btn btn-sm btn-warning">Ubah</a>
                                <form action="{{ route('species.destroy', $specie) }}" method="POST" class="d-inline form-delete">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted">Belum ada spesies yang terdaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $species->links() }}</div>
</div>
@endsection
