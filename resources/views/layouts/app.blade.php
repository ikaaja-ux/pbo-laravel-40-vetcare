<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#183c36">
    <title>@yield('title', 'VetCare | Klinik Hewan')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
</head>
<body>
    @auth
        @php
            $sectionTitles = [
                'dashboard' => 'Ringkasan klinik',
                'consultations' => 'Pemeriksaan',
                'animals' => 'Pasien hewan',
                'tutors' => 'Pemilik hewan',
                'exams' => 'Pemeriksaan laboratorium',
                'vaccinations' => 'Vaksinasi',
                'prescriptions' => 'Resep obat',
                'species' => 'Spesies',
                'races' => 'Ras hewan',
                'reports' => 'Laporan klinik',
                'users' => 'Pengguna',
            ];
            $routeSection = explode('.', request()->route()->getName() ?? '')[0];
            $currentSectionTitle = $sectionTitles[$routeSection] ?? 'VetCare';
        @endphp
        <div class="app-shell">
            <aside class="app-sidebar" id="appSidebar" aria-label="Navigasi utama">
                <a href="{{ route('dashboard') }}" class="brand-lockup">
                    <span class="brand-mark"><i class="bi bi-heart-pulse-fill"></i></span>
                    <span>
                        <strong>VetCare</strong>
                        <small>KLINIK HEWAN</small>
                    </span>
                </a>

                <div class="sidebar-caption">MENU UTAMA</div>
                <nav class="sidebar-nav">
                    <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid-1x2"></i><span>Ringkasan</span>
                    </a>
                    <a href="{{ route('consultations.index') }}" class="sidebar-link {{ request()->routeIs('consultations.*') ? 'active' : '' }}">
                        <i class="bi bi-calendar2-heart"></i><span>Pemeriksaan</span>
                    </a>
                    <a href="{{ route('animals.index') }}" class="sidebar-link {{ request()->routeIs('animals.*') ? 'active' : '' }}">
                        <i class="bi bi-heart-fill"></i><span>Pasien hewan</span>
                    </a>
                    <a href="{{ route('tutors.index') }}" class="sidebar-link {{ request()->routeIs('tutors.*') ? 'active' : '' }}">
                        <i class="bi bi-people"></i><span>Pemilik</span>
                    </a>
                    <a href="{{ route('exams.index') }}" class="sidebar-link {{ request()->routeIs('exams.*') ? 'active' : '' }}">
                        <i class="bi bi-clipboard2-pulse"></i><span>Pemeriksaan lab</span>
                    </a>
                </nav>

                @if(in_array(auth()->user()->role, ['admin', 'veterinario']))
                    <div class="sidebar-caption">PERAWATAN</div>
                    <nav class="sidebar-nav">
                        <a href="{{ route('vaccinations.index') }}" class="sidebar-link {{ request()->routeIs('vaccinations.*') ? 'active' : '' }}">
                            <i class="bi bi-shield-plus"></i><span>Vaksinasi</span>
                        </a>
                        <a href="{{ route('prescriptions.index') }}" class="sidebar-link {{ request()->routeIs('prescriptions.*') ? 'active' : '' }}">
                            <i class="bi bi-capsule"></i><span>Resep obat</span>
                        </a>
                    </nav>
                @endif

                <div class="sidebar-caption">DATA & LAPORAN</div>
                <nav class="sidebar-nav">
                    <a href="{{ route('species.index') }}" class="sidebar-link {{ request()->routeIs('species.*') ? 'active' : '' }}">
                        <i class="bi bi-tags"></i><span>Spesies</span>
                    </a>
                    <a href="{{ route('races.index') }}" class="sidebar-link {{ request()->routeIs('races.*') ? 'active' : '' }}">
                        <i class="bi bi-bookmark-star"></i><span>Ras hewan</span>
                    </a>
                    <a href="{{ route('reports.index') }}" class="sidebar-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-bar-graph"></i><span>Laporan</span>
                    </a>
                </nav>

                @if(auth()->user()->role === 'admin')
                    <div class="sidebar-caption">ADMINISTRASI</div>
                    <nav class="sidebar-nav">
                        <a href="{{ route('users.index') }}" class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                            <i class="bi bi-person-gear"></i><span>Pengguna</span>
                        </a>
                    </nav>
                @endif

                <div class="sidebar-note">
                    <i class="bi bi-heart-pulse"></i>
                    <span>Merawat dengan sepenuh hati.</span>
                </div>
            </aside>

            <button type="button" class="sidebar-backdrop" id="sidebarBackdrop" aria-label="Tutup menu"></button>

            <div class="app-main">
                <header class="topbar">
                    <div class="d-flex align-items-center gap-3">
                        <button class="menu-toggle" type="button" id="menuToggle" aria-label="Buka menu" aria-controls="appSidebar" aria-expanded="false">
                            <i class="bi bi-list"></i>
                        </button>
                        <div class="topbar-heading">
                            <span class="topbar-eyebrow">RUANG KERJA KLINIK</span>
                            <span class="topbar-title">@yield('page-title', $currentSectionTitle)</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <span class="topbar-date d-none d-md-inline">
                            <i class="bi bi-calendar3 me-1"></i>{{ now()->locale('id')->translatedFormat('l, d F Y') }}
                        </span>
                        <div class="dropdown">
                            <button class="user-menu dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="user-avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                                <span class="user-details">
                                    <strong>{{ auth()->user()->name }}</strong>
                                    <small>{{ ucfirst(auth()->user()->role) }}</small>
                                </span>
                                <i class="bi bi-chevron-down user-chevron"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end user-dropdown shadow" aria-labelledby="userDropdown">
                                <li class="dropdown-header">Masuk sebagai {{ ucfirst(auth()->user()->role) }}</li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right me-2"></i>Keluar dari akun
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </header>

                <main class="page-content">
                    @yield('content')
                </main>
                <footer class="app-footer">VetCare <span aria-hidden="true">&middot;</span> Sistem informasi klinik hewan</footer>
            </div>
        </div>
    @else
        <main class="guest-content">
            @yield('content')
        </main>
    @endauth

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('appSidebar');
            const toggle = document.getElementById('menuToggle');
            const backdrop = document.getElementById('sidebarBackdrop');

            function closeSidebar() {
                if (!sidebar || !toggle || !backdrop) return;
                sidebar.classList.remove('is-open');
                backdrop.classList.remove('is-visible');
                toggle.setAttribute('aria-expanded', 'false');
            }

            if (sidebar && toggle && backdrop) {
                toggle.addEventListener('click', function () {
                    const isOpen = sidebar.classList.toggle('is-open');
                    backdrop.classList.toggle('is-visible', isOpen);
                    toggle.setAttribute('aria-expanded', String(isOpen));
                });
                backdrop.addEventListener('click', closeSidebar);
                document.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape') closeSidebar();
                });
            }

            document.querySelectorAll('.form-delete').forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    event.preventDefault();
                    Swal.fire({
                        title: 'Hapus data ini?',
                        text: 'Data yang sudah dihapus tidak dapat dikembalikan.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#bd4c3b',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, hapus',
                        cancelButtonText: 'Batal',
                        reverseButtons: true
                    }).then(function (result) {
                        if (result.isConfirmed) form.submit();
                    });
                });
            });

            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: @json(session('success')),
                    timer: 2800,
                    showConfirmButton: false
                });
            @endif

            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi kesalahan',
                    text: @json(session('error'))
                });
            @endif
        });
    </script>
</body>
</html>
