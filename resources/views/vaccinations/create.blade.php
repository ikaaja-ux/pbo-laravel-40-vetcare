
@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 mt-4">
    <div class="card mb-4 border-start border-success border-4 shadow-sm">
        <div class="card-body">
            <h2 class="h4 mb-1 fw-bold text-dark">Catat Vaksinasi</h2>
            <p class="text-muted mb-0">Pilih hewan dan lengkapi informasi vaksin yang telah diberikan.</p>
        </div>
    </div>

    <form action="{{ route('vaccinations.store') }}" method="POST" class="card shadow-sm border-0">
        @csrf

        <div class="card-body bg-white rounded p-4">
            <div class="row g-3">
                <div class="col-md-12">
                    <label class="form-label small fw-bold">Pilih Hewan <span class="text-danger">*</span></label>
                    <select name="animal_id" class="form-select @error('animal_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Hewan --</option>
                        @foreach($animals as $animal)
                            <option value="{{ $animal->id }}" {{ old('animal_id', $selectedAnimalId) == $animal->id ? 'selected' : '' }}>
                                {{ $animal->name }} ({{ $animal->specie->name ?? 'Tidak diketahui' }}) — Pemilik: {{ $animal->tutor->name ?? 'Tidak diketahui' }}
                            </option>
                        @endforeach
                    </select>
                    @error('animal_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-bold">Nama Vaksin <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Contoh: Vaksin Rabies, V10, Vaksin Kucing" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-bold">Tanggal Pemberian <span class="text-danger">*</span></label>
                    <input type="date" name="application_date" class="form-control @error('application_date') is-invalid @enderror" value="{{ old('application_date', date('Y-m-d')) }}" required>
                    @error('application_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-bold">Jadwal Dosis Berikutnya</label>
                    <input type="date" name="next_dose_date" class="form-control @error('next_dose_date') is-invalid @enderror" value="{{ old('next_dose_date') }}">
                    @error('next_dose_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-bold">Nomor Batch</label>
                    <input type="text" name="batch" class="form-control @error('batch') is-invalid @enderror" value="{{ old('batch') }}" placeholder="Contoh: L74829">
                    @error('batch')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-bold">Produsen Vaksin</label>
                    <input type="text" name="manufacturer" class="form-control @error('manufacturer') is-invalid @enderror" value="{{ old('manufacturer') }}" placeholder="Contoh: Zoetis, Boehringer Ingelheim">
                    @error('manufacturer')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-12">
                    <label class="form-label small fw-bold">Catatan Tambahan</label>
                    <textarea name="observations" class="form-control @error('observations') is-invalid @enderror" rows="3" placeholder="Tambahkan catatan mengenai reaksi setelah vaksinasi, berat badan hewan, atau cara pemberian vaksin...">{{ old('observations') }}</textarea>
                    @error('observations')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        <div class="card-footer bg-light d-flex justify-content-end gap-2 p-3">
            <a href="{{ route('vaccinations.index') }}" class="btn btn-secondary btn-sm fw-bold">Batal</a>
            <button type="submit" class="btn btn-success btn-sm fw-bold">Simpan Vaksinasi</button>
        </div>
    </form>
</div>
@endsection
