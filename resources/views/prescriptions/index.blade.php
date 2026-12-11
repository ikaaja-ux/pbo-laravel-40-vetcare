
@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center my-4">
        <h1 class="h3 text-gray-800 mb-0">Buku Resep Obat</h1>
        <a href="{{ route('prescriptions.create', 'animal') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Resep
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('prescriptions.index') }}" method="GET" class="d-flex gap-2 mb-3">
                <input type="text" name="search" class="form-control" placeholder="Cari nama hewan..." value="{{ $search ?? '' }}">
                <button type="submit" class="btn btn-secondary">Cari</button>
            </form>

            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th class="px-3 py-3">Tanggal Penerbitan</th>
                            <th class="px-3 py-3">Hewan</th>
                            <th class="px-3 py-3">Pemilik Hewan</th>
                            <th class="px-3 py-3">Dokter Hewan</th>
                            <th class="px-3 py-3">Riwayat Pemeriksaan</th>
                            <th class="px-3 py-3 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($prescriptions as $presc)
                            <tr>
                                <td class="px-3 py-3">{{ date('d/m/Y', strtotime($presc->date)) }}</td>
                                <td class="px-3 py-3 fw-bold">{{ $presc->animal->name }}</td>
                                <td class="px-3 py-3">{{ $presc->animal->tutor->name }}</td>
                                <td class="px-3 py-3">{{ $presc->veterinarian->name }}</td>
                                <td class="px-3 py-3">
                                    <span class="badge bg-{{ $presc->consultation_id ? 'info' : 'secondary' }}">
                                        {{ $presc->consultation_id ? 'Pemeriksaan #' . $presc->consultation_id : 'Resep Terpisah' }}
                                    </span>
                                </td>
                                <td class="px-3 py-3 text-end">
                                    <a href="{{ route('prescriptions.show', $presc) }}" class="btn btn-sm btn-primary">Lihat Resep</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-3 text-muted">
                                    Belum ada data resep obat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-2">{{ $prescriptions->links() }}</div>
        </div>
    </div>
</div>
@endsection
