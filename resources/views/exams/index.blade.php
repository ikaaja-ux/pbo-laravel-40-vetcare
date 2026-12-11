
@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center my-4">
        <h1 class="h3 text-gray-800">Pemeriksaan Laboratorium</h1>
        <a href="{{ route('exams.create') }}" class="btn btn-primary">
            <i class="bi bi-file-earmark-medical"></i> Tambah Pemeriksaan
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('exams.index') }}" method="GET" class="row g-2 mb-3">
                <div class="col-md-10">
                    <input type="text" name="search" class="form-control"
                           placeholder="Cari nama pemeriksaan, laboratorium, atau hewan..."
                           value="{{ $search ?? '' }}">
                </div>
                <div class="col-md-2 d-grid gap-2 d-md-flex">
                    <button type="submit" class="btn btn-secondary w-100">Cari</button>
                    @if($search)
                        <a href="{{ route('exams.index') }}" class="btn btn-outline-secondary">Bersihkan</a>
                    @endif
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th class="px-3 py-3">Tanggal</th>
                            <th class="px-3 py-3">Nama Pemeriksaan</th>
                            <th class="px-3 py-3">Hewan / Pemilik</th>
                            <th class="px-3 py-3">Laboratorium</th>
                            <th class="px-3 py-3">File Lampiran</th>
                            <th class="px-3 py-3 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($exams as $exam)
                            <tr>
                                <td class="px-3 py-3">{{ $exam->exam_date->format('d/m/Y') }}</td>
                                <td class="px-3 py-3 fw-bold">{{ $exam->name }}</td>
                                <td class="px-3 py-3">
                                    {{ $exam->animal->name }}
                                    <br>
                                    <small class="text-muted">Pemilik: {{ $exam->animal->tutor->name }}</small>
                                </td>
                                <td class="px-3 py-3">{{ $exam->laboratory ?? 'Tidak diisi' }}</td>
                                <td class="px-3 py-3">
                                    <a href="{{ asset('storage/' . $exam->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-file-earmark-arrow-down"></i> Lihat Lampiran
                                    </a>
                                </td>
                                <td class="px-3 py-3 text-end">
                                    <a href="{{ route('exams.show', $exam) }}" class="btn btn-sm btn-info text-white me-1">Lihat</a>
                                    <a href="{{ route('exams.edit', $exam) }}" class="btn btn-sm btn-warning me-1">Ubah</a>

                                    <form action="{{ route('exams.destroy', $exam) }}" method="POST" class="d-inline form-delete">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger btn-delete">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    Belum ada data pemeriksaan laboratorium.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $exams->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
