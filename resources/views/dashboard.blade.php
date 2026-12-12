@extends('layouts.app')

@section('title', 'Ringkasan | VetCare')
@section('page-title', 'Ringkasan klinik')

@section('content')
    <section class="dashboard-welcome">
        <div class="dashboard-welcome-content">
            <div class="welcome-kicker">Ruang kerja klinik</div>
            <h1>Selamat datang, {{ auth()->user()->name }}.</h1>
            <p>Pantau aktivitas klinik dan pastikan setiap pasien mendapat perawatan terbaik.</p>
        </div>
        <a href="{{ route('consultations.create') }}" class="btn px-3 py-2">
            <i class="bi bi-plus-lg me-2"></i>Jadwalkan pemeriksaan
        </a>
    </section>

    <section class="row g-3 mb-4" aria-label="Statistik klinik">
        <div class="col-6 col-xl-3">
            <a href="{{ route('tutors.index') }}" class="card stat-card h-100 text-decoration-none">
                <div>
                    <div class="stat-label">Pemilik terdaftar</div>
                    <div class="stat-value">{{ number_format($totalTutors, 0, ',', '.') }}</div>
                    <div class="stat-footnote">Total pemilik pasien</div>
                </div>
                <span class="stat-icon"><i class="bi bi-people"></i></span>
            </a>
        </div>
        <div class="col-6 col-xl-3">
            <a href="{{ route('animals.index') }}" class="card stat-card h-100 text-decoration-none">
                <div>
                    <div class="stat-label">Pasien hewan</div>
                    <div class="stat-value">{{ number_format($totalAnimals, 0, ',', '.') }}</div>
                    <div class="stat-footnote">Terdaftar di klinik</div>
                </div>
                <span class="stat-icon coral"><i class="bi bi-heart-pulse"></i></span>
            </a>
        </div>
        <div class="col-6 col-xl-3">
            <a href="{{ route('consultations.index') }}" class="card stat-card h-100 text-decoration-none">
                <div>
                    <div class="stat-label">Pemeriksaan hari ini</div>
                    <div class="stat-value">{{ number_format($todayAppointments, 0, ',', '.') }}</div>
                    <div class="stat-footnote">Jadwal untuk hari ini</div>
                </div>
                <span class="stat-icon"><i class="bi bi-calendar2-check"></i></span>
            </a>
        </div>
        <div class="col-6 col-xl-3">
            <a href="{{ route('reports.index') }}" class="card stat-card h-100 text-decoration-none">
                <div>
                    <div class="stat-label">Pendapatan bulan ini</div>
                    <div class="stat-value fs-4">Rp {{ number_format($monthRevenue, 0, ',', '.') }}</div>
                    <div class="stat-footnote">Dari pemeriksaan selesai</div>
                </div>
                <span class="stat-icon coral"><i class="bi bi-cash-coin"></i></span>
            </a>
        </div>
    </section>

    <section class="row g-3 mb-4" aria-label="Grafik klinik">
        <div class="col-xl-8">
            <div class="card chart-card h-100">
                <div class="card-header px-4 py-3">
                    <h2 class="dashboard-section-title">Aktivitas pemeriksaan</h2>
                    <p class="dashboard-section-subtitle">Jumlah kunjungan selama enam bulan terakhir</p>
                </div>
                <div class="card-body">
                    <canvas id="chartPemeriksaan" role="img" aria-label="Grafik jumlah pemeriksaan per bulan"></canvas>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="card chart-card h-100">
                <div class="card-header px-4 py-3">
                    <h2 class="dashboard-section-title">Pasien per spesies</h2>
                    <p class="dashboard-section-subtitle">Komposisi hewan yang terdaftar</p>
                </div>
                <div class="card-body">
                    <canvas id="chartEspecies" role="img" aria-label="Grafik komposisi pasien berdasarkan spesies"></canvas>
                </div>
            </div>
        </div>
    </section>

    <section class="card schedule-card">
        <div class="card-header">
            <div>
                <h2 class="dashboard-section-title">Jadwal pemeriksaan hari ini</h2>
                <p class="dashboard-section-subtitle">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</p>
            </div>
            <a href="{{ route('consultations.index') }}" class="btn btn-sm btn-outline-primary">
                Semua jadwal <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Pasien</th>
                            <th>Pemilik</th>
                            <th>Dokter</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($consultationOfDay as $consultation)
                            @php
                                $statusLabels = [
                                    'agendada' => 'Terjadwal',
                                    'em_andamento' => 'Sedang berlangsung',
                                    'concluida' => 'Selesai',
                                    'cancelada' => 'Dibatalkan',
                                ];
                            @endphp
                            <tr>
                                <td class="schedule-time">{{ $consultation->date_time->format('H:i') }}</td>
                                <td>
                                    <div class="schedule-patient">{{ $consultation->animal->name }}</div>
                                    <div class="schedule-owner">{{ $consultation->animal->specie->name }}</div>
                                </td>
                                <td>{{ $consultation->animal->tutor->name }}</td>
                                <td>{{ $consultation->veterinarian->name }}</td>
                                <td><span class="status-pill status-{{ $consultation->status }}">{{ $statusLabels[$consultation->status] ?? ucfirst($consultation->status) }}</span></td>
                                <td class="text-end">
                                    <a href="{{ route('consultations.edit', $consultation) }}" class="btn btn-sm btn-light border" aria-label="Ubah pemeriksaan {{ $consultation->animal->name }}">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-5 text-center">
                                    <i class="bi bi-calendar2-x d-block mb-2 fs-3 text-secondary"></i>
                                    <span class="fw-semibold">Belum ada pemeriksaan terjadwal hari ini</span>
                                    <div class="small text-muted mt-1">Jadwal baru akan tampil di sini.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const chartColors = ['#183c36', '#d97757', '#7da494', '#e3b764', '#6f8995', '#a6b8ad'];
            const appointmentsCanvas = document.getElementById('chartPemeriksaan');
            const speciesCanvas = document.getElementById('chartEspecies');

            if (appointmentsCanvas) {
                new Chart(appointmentsCanvas, {
                    type: 'bar',
                    data: {
                        labels: @json($labelsMonths),
                        datasets: [{
                            label: 'Pemeriksaan',
                            data: @json($dataAppointments),
                            backgroundColor: '#7da494',
                            hoverBackgroundColor: '#183c36',
                            borderRadius: 6,
                            maxBarThickness: 36
                        }]
                    },
                    options: {
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            x: { grid: { display: false } },
                            y: {
                                beginAtZero: true,
                                ticks: { precision: 0 },
                                grid: { color: '#edf1ef' }
                            }
                        }
                    }
                });
            }

            if (speciesCanvas) {
                new Chart(speciesCanvas, {
                    type: 'doughnut',
                    data: {
                        labels: @json($labelsSpecies),
                        datasets: [{
                            data: @json($speciesData),
                            backgroundColor: chartColors,
                            borderWidth: 3,
                            borderColor: '#fff',
                            hoverOffset: 5
                        }]
                    },
                    options: {
                        maintainAspectRatio: false,
                        cutout: '67%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: { usePointStyle: true, boxWidth: 8, padding: 16 }
                            }
                        }
                    }
                });
            }
        });
    </script>
@endsection
