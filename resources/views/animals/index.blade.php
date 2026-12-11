
@extends('layouts.app')

@section('content')
<div class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Data Hewan</h2>
        <a href="{{ route('animals.create') }}" class="btn btn-primary">Tambah Hewan</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="GET" action="{{ route('animals.index') }}" class="mb-3">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Cari nama hewan, spesies, ras, atau pemilik..." value="{{ $search }}">
            <button class="btn btn-outline-secondary" type="submit">Cari</button>
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="px-3 py-3">No.</th>
                        <th class="px-3 py-3">Nama Hewan</th>
                        <th class="px-3 py-3">Spesies / Ras</th>
                        <th class="px-3 py-3">Jenis Kelamin</th>
                        <th class="px-3 py-3">Pemilik Hewan</th>
                        <th class="text-end px-3 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($animals as $animal)
                        <tr>
                            <td class="px-3 py-3">{{ $animal->id }}</td>
                            <td class="px-3 py-3"><strong>{{ $animal->name }}</strong></td>
                            <td class="px-3 py-3">
                                <span class="badge bg-secondary">{{ $animal->specie->name }}</span>
                                <small class="text-muted">{{ $animal->race ? '('.$animal->race->name.')' : '' }}</small>
                            </td>
                            <td class="px-3 py-3">{{ ($animal->gender) === 'male' ? 'Jantan' : 'Betina' }}</td>
                            <td class="px-3 py-3">{{ $animal->tutor->name }}</td>
                            <td class="text-end px-3 py-3">
                                <a href="{{ route('animals.show', $animal) }}" class="btn btn-sm btn-info text-white">Lihat</a>
                                <a href="{{ route('animals.edit', $animal) }}" class="btn btn-sm btn-warning">Ubah</a>
                                <form action="{{ route('animals.destroy', $animal) }}" method="POST" class="d-inline form-delete" data-resource="hewan ini">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted">Belum ada hewan yang terdaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $animals->links() }}</div>
</div>
@endsection
