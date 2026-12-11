@extends('layouts.app')

@section('content')
<div class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Prontuário do Paciente: {{ $animal->name }}</h2>
        <div>
            <a href="{{ route('animals.edit', $animal) }}" class="btn btn-warning">Ubah</a>
            <a href="{{ route('animals.history', $animal->id) }}" class="btn btn-info">Riwayat Pasien</a>
            <a href="{{ route('animals.index') }}" class="btn btn-secondary">Voltar</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-light"><strong>Informasi Hewan</strong></div>
                <div class="card-body">
                    <table class="table table-borderless mb-0">
                        <tr><th>Nome:</th><td>{{ $animal->name }}</td></tr>
                        <tr><th>Spesies:</th><td>{{ $animal->specie->name }}</td></tr>
                        <tr><th>Ras:</th><td>{{ $animal->race->name ?? 'Tidak diisi' }}</td></tr>
                        <tr><th>Sexo:</th><td>{{ ($animal->gender) === 'male' ? 'Jantan' : 'Betina' }}</td></tr>
                        <tr><th>Tanggal Lahir:</th><td>{{ $animal->birth_date ? date('d/m/Y', strtotime($animal->birth_date)) : 'Tidak diisi' }}</td></tr>
                        <tr><th>Peso:</th><td>{{ $animal->weight ? $animal->weight . ' kg' : 'Tidak diisi' }}</td></tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-light"><strong>Informasi Pemilik</strong></div>
                <div class="card-body">
                    <table class="table table-borderless mb-0">
                        <tr><th>Tutor:</th><td>{{ $animal->tutor->name }}</td></tr>
                        <tr><th>Nomor Identitas:</th><td>{{ $animal->tutor->cpf }}</td></tr>
                        <tr><th>Telefone:</th><td>{{ $animal->tutor->phone ?? 'Tidak diisi' }}</td></tr>
                        <tr><th>Alamat:</th><td>{{ $animal->tutor->address ?? 'Tidak diisi' }}</td></tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-light"><strong>Catatan Medis</strong></div>
        <div class="card-body">
            <p class="mb-0">{{ $animal->observation ?? 'Belum ada catatan.' }}</p>
        </div>
    </div>
</div>
@endsection