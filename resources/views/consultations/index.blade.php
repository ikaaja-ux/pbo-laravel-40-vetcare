
@extends('layouts.app')

@section('content')

    <div class="container-fluid px-4">
        <div class="d-flex justify-content-between align-items-center my-4">
            <h1 class="h3 text-gray-800">Data Pemeriksaan</h1>
            <a href="{{ route('consultations.create') }}" class="btn btn-primary">
                <i class="bi bi-calendar-plus"></i> Tambah Pemeriksaan
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        <div class="card shadow mb-4">
            <div class="card-body">
                <form action="{{ route('consultations.index') }}" method="get" class="row g-2 mb-3">
                    <div class="col-md-6">
                        <input type="text" name="search" class="form-control"
                            placeholder="Cari nama hewan, pemilik, atau dokter hewan..."
                            value="{{ $search ?? '' }}">
                    </div>

                    <div class="col-md-4">
                        <select name="status" class="form-select">
                            <option value="">-- Semua Status --</option>
                            <option value="agendada" {{ ($status ?? '') == 'agendada' ? 'selected' : '' }}>Terjadwal</option>
                            <option value="em_andamento" {{ ($status ?? '') == 'em_andamento' ? 'selected' : '' }}>Sedang Berlangsung</option>
                            <option value="concluida" {{ ($status ?? '') == 'concluida' ? 'selected' : '' }}>Selesai</option>
                            <option value="cancelada" {{ ($status ?? '') == 'cancelada' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                    </div>

                    <div class="col-md-2 d-grid gap-2 d-md-flex">
                        <button type="submit" class="btn btn-secondary w-100">Filter</button>
                        @if($search || $status)
                            <a href="{{ route('consultations.index') }}" class="btn btn-outline-secondary">Bersihkan</a>
                        @endif
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>Tanggal / Waktu</th>
                                <th>Hewan / Pemilik</th>
                                <th>Dokter Hewan</th>
                                <th>Keluhan</th>
                                <th>Status</th>
                                <th>Biaya</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($consultations as $consultation)
                                <tr>
                                    <td class="fw-bold">{{ $consultation->date_time->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <strong>{{ $consultation->animal->name }}</strong>
                                        <small class="text-muted">({{ $consultation->animal->specie->name }})</small>
                                        <br>
                                        <small class="text-secondary">Pemilik: {{ $consultation->animal->tutor->name }}</small>
                                    </td>
                                    <td>{{ $consultation->veterinarian->name }}</td>
                                    <td>{{ Str::limit($consultation->reason, 30) }}</td>
                                    <td>
                                        @switch($consultation->status)
                                            @case('agendada')
                                                <span class="badge bg-warning text-dark">Terjadwal</span>
                                                @break
                                            @case('em_andamento')
                                                <span class="badge bg-info text-white">Sedang Berlangsung</span>
                                                @break
                                            @case('concluida')
                                                <span class="badge bg-success">Selesai</span>
                                                @break
                                            @case('cancelada')
                                                <span class="badge bg-danger">Dibatalkan</span>
                                                @break
                                        @endswitch
                                    </td>
                                    <td>Rp {{ number_format($consultation->value, 2, ',', '.') }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('consultations.show', $consultation) }}" class="btn btn-sm btn-info text-white me-1">Lihat</a>
                                        <a href="{{ route('consultations.edit', $consultation) }}" class="btn btn-sm btn-warning me-1">Ubah</a>
                                        <form action="{{ route('consultations.destroy', $consultation) }}" method="POST" class="d-inline form-delete">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger btn-delete">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-muted py-4 text-center">Belum ada data pemeriksaan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $consultations->links() }}
                </div>
            </div>
        </div>
    </div>

@endsection
