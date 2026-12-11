
@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center my-4">
        <h1 class="h3 text-gray-800 mb-0">
            Riwayat Vaksinasi
        </h1>
        <a href="{{ route('vaccinations.create', 'animal') }}" class="btn btn-success">
            <i class="bi bi-shield-plus me-1"></i> Tambah Vaksin
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('vaccinations.index') }}" method="GET" class="d-flex gap-2 mb-3">
                <input type="text" name="search" class="form-control"
                    placeholder="Cari nama vaksin atau hewan..."
                    value="{{ $search ?? '' }}">
                <button type="submit" class="btn btn-secondary">Cari</button>
            </form>

            <div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th class="px-3 py-3">Tanggal Pemberian</th>
                <th class="px-3 py-3">Hewan</th>
                <th class="px-3 py-3">Nama Vaksin</th>
                <th class="px-3 py-3">Nomor Batch / Produsen</th>
                <th class="px-3 py-3">Dokter Hewan</th>
                <th class="px-3 py-3">Jadwal Dosis Berikutnya</th>
            </tr>
        </thead>
        <tbody>
                        @forelse($vaccinations as $vax)
                            <tr>
                                <td>{{ date('d/m/Y', strtotime($vax->application_date)) }}</td>
                                <td class="fw-bold">{{ $vax->animal->name }}</td>
                                <td>{{ $vax->name }}</td>
                                <td>{{ $vax->batch ?? 'Tidak tersedia' }} / {{ $vax->manufacturer ?? 'Tidak tersedia' }}</td>
                                <td>{{ $vax->veterinarian->name }}</td>
                                <td>
                                    <span class="badge bg-{{ $vax->next_dose_date ? 'success' : 'secondary' }}">
                                        {{ $vax->next_dose_date ? date('d/m/Y', strtotime($vax->next_dose_date)) : 'Dosis Tunggal' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-3 text-muted">
                                    Belum ada data vaksinasi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-2">{{ $vaccinations->links() }}</div>
        </div>
    </div>
</div>
@endsection
