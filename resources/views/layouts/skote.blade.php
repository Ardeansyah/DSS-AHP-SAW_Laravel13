<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <title>@yield('title', 'SPK Hybrid AHP & SAW') — Arsipa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Google Fonts: Plus Jakarta Sans & Inter (Tegas, Bersih, Mudah Dibaca) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Bootstrap 5 & Boxicons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

    <!-- MathJax untuk Notasi Matematis AHP & SAW -->
    <script>
        window.MathJax = {
            tex: {
                inlineMath: [
                    ['$', '$'],
                    ['\\(', '\\)']
                ],
                displayMath: [
                    ['$$', '$$'],
                    ['\\[', '\\]']
                ]
            },
            svg: {
                fontCache: 'global'
            }
        };
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-svg.js"></script>

    <style>
        :root {
            --ed-alabaster: #F7F5F0;
            --ed-surface: #FFFFFF;
            --ed-stone: #EFECE6;
            --ed-border: #DFDBD2;
            --ed-charcoal: #1A1B19;
            --ed-charcoal-soft: #262824;
            --ed-ink: #1F211E;
            --ed-muted: #5F635C;
            --ed-olive: #4E613C;
            --ed-olive-hover: #3E4E2F;
            --ed-olive-light: #EBF0E6;
            --ed-sage-bg: #E4EFE2;
            --ed-sage-text: #275429;
            --ed-clay-bg: #F6E4E1;
            --ed-clay-text: #8B2E24;
            --ed-amber-bg: #F7EEDB;
            --ed-amber-text: #7A5214;
            --sidebar-width: 280px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background-color: var(--ed-alabaster);
            color: var(--ed-ink);
            font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            font-size: 14.5px;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        /* Angka rata kolom (Tabular Numerals) agar desimal mudah dibandingkan */
        .num-tabular,
        table td,
        table th,
        input[type="number"],
        select {
            font-variant-numeric: tabular-nums;
            font-feature-settings: "tnum" 1, "cv05" 1;
        }

        /* Layout Utama: Sidebar Kiri + Area Konten */
        .app-shell {
            display: flex;
            min-height: 100vh;
        }

        /* Left Sidebar Navigation */
        .ed-sidebar {
            width: var(--sidebar-width);
            background-color: var(--ed-charcoal);
            color: #F4F2ED;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 1040;
            border-right: 1px solid #2D2F2B;
            transition: transform 0.25s ease;
        }

        .ed-sidebar-brand {
            padding: 1.5rem 1.35rem 1.25rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.09);
        }

        .ed-brand-badge {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #B7CC9E;
            background: rgba(143, 168, 118, 0.16);
            padding: 3px 8px;
            border-radius: 4px;
            margin-bottom: 0.5rem;
        }

        .ed-brand-title {
            font-size: 1.25rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: #FFFFFF;
            margin: 0;
            line-height: 1.25;
        }

        .ed-brand-sub {
            font-size: 12.5px;
            color: #A5A8A1;
            margin-top: 0.25rem;
        }

        .ed-sidebar-section-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #8C9087;
            padding: 1.15rem 1.35rem 0.5rem;
        }

        .ed-nav-list {
            list-style: none;
            margin: 0;
            padding: 0 0.75rem;
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
            flex: 1;
            overflow-y: auto;
        }

        .ed-nav-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.75rem 0.85rem;
            border-radius: 8px;
            text-decoration: none;
            color: #D7D9D3;
            font-size: 13.5px;
            font-weight: 500;
            transition: all 0.16s ease;
            border: 1px solid transparent;
        }

        .ed-nav-link:hover:not(.is-locked) {
            background-color: var(--ed-charcoal-soft);
            color: #FFFFFF;
        }

        .ed-nav-link.is-active {
            background-color: var(--ed-olive);
            color: #FFFFFF;
            font-weight: 600;
            border-color: rgba(255, 255, 255, 0.14);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.22);
        }

        .ed-nav-link.is-locked {
            opacity: 0.48;
            cursor: not-allowed;
            pointer-events: none;
        }

        .ed-nav-step {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 26px;
            height: 26px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            background-color: rgba(255, 255, 255, 0.08);
            color: #E5E7E2;
            flex-shrink: 0;
        }

        .ed-nav-link.is-active .ed-nav-step {
            background-color: rgba(255, 255, 255, 0.2);
            color: #FFFFFF;
        }

        .ed-nav-link.is-completed:not(.is-active) .ed-nav-step {
            background-color: rgba(143, 168, 118, 0.2);
            color: #B7CC9E;
        }

        .ed-sidebar-footer {
            padding: 1rem 1.15rem 1.25rem;
            border-top: 1px solid rgba(255, 255, 255, 0.09);
            background-color: #151614;
        }

        .btn-sidebar-reset {
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            padding: 0.6rem 0.9rem;
            font-size: 13px;
            font-weight: 600;
            color: #E4B4AE;
            background-color: rgba(180, 68, 56, 0.14);
            border: 1px solid rgba(212, 108, 96, 0.3);
            border-radius: 7px;
            cursor: pointer;
            transition: all 0.16s ease;
        }

        .btn-sidebar-reset:hover {
            background-color: rgba(180, 68, 56, 0.26);
            color: #FFFFFF;
        }

        /* Area Konten Utama di Sebelah Kanan Sidebar */
        .ed-main-wrapper {
            margin-left: var(--sidebar-width);
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .ed-mobile-header {
            display: none;
            background-color: var(--ed-charcoal);
            color: #FFFFFF;
            padding: 0.85rem 1.25rem;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        .ed-content-container {
            padding: 2rem 2.25rem 3rem;
            max-width: 1440px;
            width: 100%;
            margin: 0 auto;
        }

        /* Header Halaman yang Jelas & Mudah Dibaca */
        .ed-page-header {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: flex-end;
            gap: 1.25rem;
            padding-bottom: 1.25rem;
            margin-bottom: 1.75rem;
            border-bottom: 1px solid var(--ed-border);
        }

        .ed-eyebrow-script {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            font-style: normal;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--ed-olive);
            margin-bottom: 0.35rem;
        }

        .ed-display-title {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            font-style: normal;
            font-size: 1.65rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--ed-charcoal);
            margin: 0 0 0.4rem 0;
            line-height: 1.25;
        }

        .ed-subtitle {
            font-size: 14px;
            color: var(--ed-muted);
            max-width: 780px;
            line-height: 1.6;
        }

        /* Kartu & Tabel Editorial yang Bersih */
        .ed-card {
            background-color: var(--ed-surface);
            border: 1px solid var(--ed-border);
            border-radius: 10px;
            margin-bottom: 1.5rem;
            box-shadow: 0 1px 3px rgba(26, 27, 25, 0.04);
            overflow: hidden;
        }

        .ed-card-header {
            padding: 1.05rem 1.35rem;
            background-color: #FAF9F6;
            border-bottom: 1px solid var(--ed-border);
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 0.75rem;
        }

        .ed-card-title {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            font-size: 15px;
            font-weight: 700;
            color: var(--ed-charcoal);
            margin: 0;
            letter-spacing: -0.01em;
        }

        .ed-card-body {
            padding: 1.35rem;
        }

        .table-editorial {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
            font-size: 13.5px;
        }

        .table-editorial thead th {
            background-color: var(--ed-stone);
            color: var(--ed-charcoal);
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            padding: 0.8rem 1rem;
            border-bottom: 1px solid var(--ed-border);
            white-space: nowrap;
        }

        .table-editorial tbody td {
            padding: 0.8rem 1rem;
            border-bottom: 1px solid #ECE9E2;
            vertical-align: middle;
            color: var(--ed-ink);
        }

        .table-editorial tbody tr:hover {
            background-color: #FAF8F4;
        }

        .table-editorial tfoot th,
        .table-editorial tfoot td {
            padding: 0.8rem 1rem;
            border-top: 1.5px solid var(--ed-border);
            font-weight: 700;
        }

        /* Tombol & Badge */
        .btn-olive {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            background-color: var(--ed-olive);
            color: #FFFFFF;
            border: 1px solid var(--ed-olive);
            padding: 0.6rem 1.15rem;
            font-size: 13.5px;
            font-weight: 600;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.16s ease;
        }

        .btn-olive:hover {
            background-color: var(--ed-olive-hover);
            color: #FFFFFF;
        }

        .btn-editorial-outline {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            background-color: #FFFFFF;
            color: var(--ed-charcoal);
            border: 1px solid var(--ed-border);
            padding: 0.55rem 1rem;
            font-size: 13px;
            font-weight: 600;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.16s ease;
        }

        .btn-editorial-outline:hover {
            background-color: var(--ed-stone);
            color: var(--ed-charcoal);
        }

        .ed-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            padding: 0.25rem 0.65rem;
            font-size: 11.5px;
            font-weight: 700;
            border-radius: 999px;
            letter-spacing: 0.02em;
        }

        .ed-pill-sage {
            background-color: var(--ed-sage-bg);
            color: var(--ed-sage-text);
        }

        .ed-pill-clay {
            background-color: var(--ed-clay-bg);
            color: var(--ed-clay-text);
        }

        .ed-pill-amber {
            background-color: var(--ed-amber-bg);
            color: var(--ed-amber-text);
        }

        .ed-pill-stone {
            background-color: var(--ed-stone);
            color: var(--ed-charcoal);
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.45);
            z-index: 1035;
        }

        @media (max-width: 991.98px) {
            .ed-sidebar {
                transform: translateX(-100%);
            }

            .ed-sidebar.show {
                transform: translateX(0);
            }

            .sidebar-backdrop.show {
                display: block;
            }

            .ed-main-wrapper {
                margin-left: 0;
            }

            .ed-mobile-header {
                display: flex;
            }

            .ed-content-container {
                padding: 1.25rem 1rem 2.5rem;
            }
        }
    </style>
    @stack('styles')
</head>

<body>
    @php
        $milestones = app(\App\Services\MilestoneGatekeeper::class)->getMilestones();
        $resetAction = \Illuminate\Support\Facades\Route::has('spk.reset') ? route('spk.reset') : url('/spk/reset');
    @endphp

    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <div class="app-shell">
        <!-- Left Sidebar Navigation -->
        <aside class="ed-sidebar" id="edSidebar">
            <div class="ed-sidebar-brand">
                <span class="ed-brand-badge">SPK Hybrid AHP &amp; SAW</span>
                <h2 class="ed-brand-title">Ardina DSS</h2>
                <div class="ed-brand-sub">Seleksi Siswa Eligible SNBP</div>
            </div>

            <div class="ed-sidebar-section-label"></div>
            <ul class="ed-nav-list" style="flex: 0 0 auto; margin-bottom: 0.25rem;">
                <li>
                    <a href="{{ \Illuminate\Support\Facades\Route::has('spk.welcome') ? route('spk.welcome') : url('/spk/welcome') }}"
                        class="ed-nav-link {{ request()->routeIs('spk.welcome') || request()->is('/') ? 'is-active' : '' }}">
                        <span class="d-flex align-items-center gap-2 text-truncate">
                            <span class="ed-nav-step"><i class="bx bx-home-alt-2"></i></span>
                            <span class="text-truncate">Beranda</span>
                        </span>
                        <i class="bx bx-chevron-right fs-5 opacity-75"></i>
                    </a>
                </li>
            </ul>

            <div class="ed-sidebar-section-label">Tahapan Keputusan</div>

            <ul class="ed-nav-list">
                @foreach ($milestones as $m)
                    @php
                        $isActive = request()->routeIs($m['route'] . '*');
                        $isUnlocked = (bool) ($m['unlocked'] ?? false);
                        $isCompleted = (bool) ($m['completed'] ?? false);
                    @endphp
                    <li>
                        <a href="{{ $isUnlocked ? route($m['route']) : '#' }}"
                            class="ed-nav-link {{ $isActive ? 'is-active' : '' }} {{ $isCompleted ? 'is-completed' : '' }} {{ !$isUnlocked ? 'is-locked' : '' }}"
                            title="{{ $isUnlocked ? $m['title'] : 'Selesaikan tahap sebelumnya terlebih dahulu' }}">
                            <span class="d-flex align-items-center gap-2 text-truncate">
                                <span class="ed-nav-step">0{{ $m['step'] }}</span>
                                <span class="text-truncate">{{ $m['title'] }}</span>
                            </span>

                            @if (!$isUnlocked)
                                <i class="bx bx-lock-alt fs-6"></i>
                            @elseif($isCompleted)
                                <i class="bx bx-check-circle fs-5 {{ $isActive ? 'text-white' : 'text-success' }}"></i>
                            @else
                                <i class="bx bx-chevron-right fs-5 opacity-75"></i>
                            @endif
                        </a>
                    </li>
                @endforeach
            </ul>

            <div class="ed-sidebar-footer">
                <form action="{{ $resetAction }}" method="POST"
                    onsubmit="return confirm('Reset data alternatif dan perhitungan SAW saja? (Data kriteria dan bobot AHP tetap disimpan)');">
                    @csrf
                    <button type="submit" class="btn-sidebar-reset">
                        <i class="bx bx-refresh fs-5"></i> Reset Data SAW
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="ed-main-wrapper">
            <!-- Mobile Top Bar -->
            <header class="ed-mobile-header">
                <div class="fw-bold">Arsipa — SPK Hybrid AHP &amp; SAW</div>
                <button type="button" class="btn btn-sm btn-outline-light" id="btnToggleSidebar">
                    <i class="bx bx-menu fs-4"></i>
                </button>
            </header>

            <main class="ed-content-container">
                @if (session('success'))
                    <div class="alert alert-success border-0 shadow-sm mb-4 d-flex align-items-center gap-2"
                        role="alert">
                        <i class="bx bx-check-circle fs-5"></i>
                        <div>{{ session('success') }}</div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger border-0 shadow-sm mb-4 d-flex align-items-center gap-2"
                        role="alert">
                        <i class="bx bx-error-circle fs-5"></i>
                        <div>{{ session('error') }}</div>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm mb-4" role="alert">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const sidebar = document.getElementById('edSidebar');
        const backdrop = document.getElementById('sidebarBackdrop');
        const toggleBtn = document.getElementById('btnToggleSidebar');

        if (toggleBtn) {
            toggleBtn.addEventListener('click', () => {
                sidebar.classList.toggle('show');
                backdrop.classList.toggle('show');
            });
        }
        if (backdrop) {
            backdrop.addEventListener('click', () => {
                sidebar.classList.remove('show');
                backdrop.classList.remove('show');
            });
        }
    </script>
    @stack('scripts')
</body>

</html>
