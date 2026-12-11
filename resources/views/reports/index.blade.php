
@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center my-4">
        <h1 class="h3 text-gray-800">Laporan Pemeriksaan</h1>
    </div>

    {{-- KARTU FILTER --}}
    <div class="card shadow mb-4">
        <div class="card-header bg-dark text-white fw-bold">
            <i class="bi bi-filter-square me-1"></i> Filter Laporan
        </div>
        <div class="card-body">
            <form action="{{ route('reports.index') }}" method="GET" id="formFiltro" class="row g-3">
                <div class="col-md-3">
                    <label for="start_date" class="form-label">Tanggal Awal</label>
                    <input type="date" name="start_date" id="start_date" class="form-control" value="{{ $startDate ?? '' }}">
                </div>

                <div class="col-md-3">
                    <label for="finish_date" class="form-label">Tanggal Akhir</label>
                    <input type="date" name="finish_date" id="finish_date" class="form-control" value="{{ $finishDate ?? '' }}">
                </div>

                <div class="col-md-3">
                    <label for="status" class="form-label">Status Pemeriksaan</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">-- Semua Status --</option>
                        <option value="agendada" {{ ($status ?? '') == 'agendada' ? 'selected' : '' }}>Terjadwal</option>
                        <option value="em_andamento" {{ ($status ?? '') == 'em_andamento' ? 'selected' : '' }}>Sedang Berlangsung</option>
                        <option value="concluida" {{ ($status ?? '') == 'concluida' ? 'selected' : '' }}>Selesai</option>
                        <option value="cancelada" {{ ($status ?? '') == 'cancelada' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="veterinarian_id" class="form-label">Dokter Hewan</label>
                    <select name="veterinarian_id" id="veterinarian_id" class="form-select">
                        <option value="">-- Semua Dokter Hewan --</option>
                        @foreach($veterinarians as $vet)
                            <option value="{{ $vet->id }}" {{ ($veterinarianId ?? '') == $vet->id ? 'selected' : '' }}>
                                {{ $vet->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 d-flex justify-content-between align-items-center mt-4">
                    <div>
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="bi bi-search"></i> Terapkan Filter
                        </button>
                        <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary">Reset Filter</a>
                    </div>

                    {{-- TOMBOL EKSPOR PDF --}}
                    <button type="submit" formmethod="GET" formaction="{{ route('reports.pdf') }}" formtarget="_blank" class="btn btn-danger">
                        <i class="bi bi-file-earmark-pdf"></i> Ekspor PDF
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- TABEL LAPORAN --}}
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th class="px-3 py-3">Tanggal / Waktu</th>
                            <th class="px-3 py-3">Hewan / Pemilik</th>
                            <th class="px-3 py-3">Dokter Hewan</th>
                            <th class="px-3 py-3">Status</th>
                            <th class="text-end px-3 py-3">Biaya (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($consultations as $consultation)
                            <tr>
                                <td class="px-3 py-3">{{ $consultation->date_time->format('d/m/Y H:i') }}</td>
                                <td class="px-3 py-3">
                                    <strong>{{ $consultation->animal->name }}</strong>
                                    <br>
                                    <small class="text-muted">Pemilik: {{ $consultation->animal->tutor->name }}</small>
                                </td>
                                <td class="px-3 py-3">{{ $consultation->veterinarian->name }}</td>
                                <td class="px-3 py-3">
                                    <span class="badge bg-secondary">{{ ucfirst($consultation->status) }}</span>
                                </td>
                                <td class="text-end px-3 py-3">Rp {{ number_format($consultation->value, 2, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Tidak ada data yang sesuai dengan filter yang dipilih.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
