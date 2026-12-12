@extends('layouts.app')

@section('title', 'Masuk | VetCare')

@section('content')
    <div class="auth-page">
        <section class="auth-story">
            <a href="{{ route('login') }}" class="brand-lockup">
                <span class="brand-mark"><i class="bi bi-heart-pulse-fill"></i></span>
                <span>
                    <strong>VetCare</strong>
                    <small>KLINIK HEWAN</small>
                </span>
            </a>

            <div class="auth-story-copy">
                <span class="auth-kicker"><i class="bi bi-stars"></i> Perawatan yang terorganisir</span>
                <h1>Semua kebutuhan klinik, dalam satu tempat.</h1>
                <p>Kelola pasien, jadwal, dan catatan kesehatan dengan alur kerja yang sederhana untuk seluruh tim klinik.</p>
                <div class="auth-feature-list">
                    <div class="auth-feature"><i class="bi bi-calendar2-check"></i><span>Jadwal pemeriksaan lebih tertata</span></div>
                    <div class="auth-feature"><i class="bi bi-journal-medical"></i><span>Riwayat kesehatan pasien terhubung</span></div>
                    <div class="auth-feature"><i class="bi bi-shield-check"></i><span>Akses sesuai peran setiap staf</span></div>
                </div>
            </div>

            <div class="auth-story-footer">&copy; {{ date('Y') }} VetCare <span aria-hidden="true">&middot;</span> Sistem informasi klinik hewan</div>
        </section>

        <section class="auth-form-wrap">
            <div class="auth-form">
                <div class="auth-mobile-brand">
                    <span class="brand-mark"><i class="bi bi-heart-pulse-fill"></i></span>
                    <strong>VetCare</strong>
                </div>

                <div class="auth-form-heading">
                    <div class="eyebrow">Selamat datang kembali</div>
                    <h2>Masuk ke akun</h2>
                    <p>Gunakan akun klinik Anda untuk melanjutkan ke ruang kerja.</p>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger border-0 small" role="alert">
                        <i class="bi bi-exclamation-circle me-1"></i>
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Alamat email</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="form-control @error('email') is-invalid @enderror"
                                id="email"
                                placeholder="nama@klinik.com"
                                autocomplete="username"
                                required
                                autofocus
                            >
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Kata sandi</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input
                                type="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                id="password"
                                placeholder="Masukkan kata sandi"
                                autocomplete="current-password"
                                required
                            >
                        </div>
                    </div>

                    <div class="form-check my-3">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember" value="1">
                        <label for="remember" class="form-check-label text-secondary small">Ingat saya di perangkat ini</label>
                    </div>

                    <button type="submit" class="btn auth-submit w-100 fw-semibold">
                        Masuk ke VetCare <i class="bi bi-arrow-right ms-2"></i>
                    </button>
                </form>

                <div class="auth-security-note">
                    <i class="bi bi-shield-lock"></i>
                    <span>Akun klinik dilindungi dengan akses berbasis peran.</span>
                </div>
            </div>
        </section>
    </div>
@endsection
