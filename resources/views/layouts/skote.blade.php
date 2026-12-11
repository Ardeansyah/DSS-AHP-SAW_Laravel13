<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SPK Hybrid AHP–SAW') — SMKN 8 Surabaya</title>

    <!-- Editorial Typography: Cormorant Garamond & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,400;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Bootstrap 5 & Boxicons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

    <!-- KaTeX Auto-Render -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/katex@0.16.11/dist/katex.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/katex@0.16.11/dist/katex.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/katex@0.16.11/dist/contrib/auto-render.min.js" onload="renderMathInElement(document.body, {
                        delimiters: [
                            {left: '$$', right: '$$', display: true},
                            {left: '$', right: '$', display: false}
                        ]
                    });"></script>

    <style>
        :root {
            --ed-obsidian: #1A1A19;
            --ed-charcoal: #2B2A28;
            --ed-alabaster: #F7F5F0;
            --ed-paper: #FCFBF8;
            --ed-stone: #EFECE4;
            --ed-medallion: #E9E4D8;
            --ed-border: #DED8CC;
            --ed-olive: #5C623D;
            --ed-olive-hover: #494E2F;
            --ed-muted: #6E6A61;
            --ed-sage-bg: #E8EDE0;
            --ed-sage-text: #394426;
            --ed-amber-bg: #F6EEDB;
            --ed-amber-text: #6B5019;
            --ed-clay-bg: #F4E4E2;
            --ed-clay-text: #7A2E28;
        }

        body {
            background-color: var(--ed-alabaster);
            color: var(--ed-obsidian);
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            font-size: 0.9rem;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        .num-tabular {
            font-variant-numeric: tabular-nums;
        }

        /* Top Obsidian Bar (Inspired by Gilded Spur / Echolot Reference) */
        .ed-topbar {
            background-color: var(--ed-obsidian);
            color: #F4F1EA;
            border-bottom: 1px solid #2D2C29;
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        .ed-topbar-inner {
            max-width: 1360px;
            margin: 0 auto;
            padding: 0 2rem;
            min-height: 64px;
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
            gap: 1rem;
        }

        .ed-brand {
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-style: italic;
            font-weight: 600;
            font-size: 1.55rem;
            letter-spacing: 0.02em;
            color: #F7F5F0;
            text-decoration: none;
            text-align: center;
            white-space: nowrap;
        }

        .ed-nav-group {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .ed-nav-group.left {
            justify-content: flex-start;
        }

        .ed-nav-group.right {
            justify-content: flex-end;
        }

        .ed-nav-link {
            color: #C7C2B8;
            text-decoration: none;
            font-size: 0.78rem;
            font-weight: 500;
            letter-spacing: 0.04em;
            padding: 0.35rem 0;
            border-bottom: 1.5px solid transparent;
            transition: color 0.18s ease, border-color 0.18s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            white-space: nowrap;
        }

        .ed-nav-link:hover {
            color: #FFFFFF;
        }

        .ed-nav-link.active {
            color: #FFFFFF;
            border-bottom-color: #B4BA94;
        }

        .ed-nav-link.locked {
            color: #6B6860;
            pointer-events: none;
        }

        /* Editorial Page Header */
        .ed-page-header {
            padding: 2.25rem 0 1.5rem;
            border-bottom: 1px solid var(--ed-border);
            margin-bottom: 2rem;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: flex-end;
            gap: 1.25rem;
        }

        .ed-eyebrow-script {
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-style: italic;
            font-size: 1.35rem;
            color: var(--ed-muted);
            line-height: 1.2;
            margin-bottom: 0.25rem;
        }

        .ed-display-title {
            font-size: 1.35rem;
            font-weight: 600;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--ed-obsidian);
            margin: 0;
        }

        .ed-subtitle {
            color: var(--ed-muted);
            font-size: 0.86rem;
            margin-top: 0.35rem;
            max-width: 68ch;
        }

        /* Surfaces & Architectural Cards */
        .ed-card {
            background-color: var(--ed-paper);
            border: 1px solid var(--ed-border);
            border-radius: 3px;
            margin-bottom: 1.5rem;
        }

        .ed-card-header {
            padding: 1.15rem 1.5rem;
            border-bottom: 1px solid var(--ed-border);
            background-color: transparent;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
        }

        .ed-card-title {
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            margin: 0;
            color: var(--ed-obsidian);
        }

        .ed-card-body {
            padding: 1.5rem;
        }

        /* Circular Medallion Motif (from Reference) */
        .ed-medallion {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background-color: var(--ed-medallion);
            color: var(--ed-obsidian);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        /* Olive Moss Primary Button ("DISCOVER MORE ->" Style) */
        .btn-olive {
            background-color: var(--ed-olive);
            border: 1px solid var(--ed-olive);
            color: #F7F5F0;
            border-radius: 2px;
            padding: 0.62rem 1.35rem;
            font-size: 0.74rem;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            transition: background-color 0.18s ease, border-color 0.18s ease;
        }

        .btn-olive:hover,
        .btn-olive:focus {
            background-color: var(--ed-olive-hover);
            border-color: var(--ed-olive-hover);
            color: #FFFFFF;
        }

        .btn-editorial-outline {
            background-color: transparent;
            border: 1px solid var(--ed-obsidian);
            color: var(--ed-obsidian);
            border-radius: 2px;
            padding: 0.56rem 1.2rem;
            font-size: 0.74rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            transition: all 0.18s ease;
        }

        .btn-editorial-outline:hover {
            background-color: var(--ed-obsidian);
            color: #F7F5F0;
        }

        .btn-icon-nav {
            background: transparent;
            border: 1px solid #3A3935;
            color: #D9D4CA;
            border-radius: 2px;
            padding: 0.35rem 0.65rem;
            font-size: 0.72rem;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            transition: all 0.18s ease;
        }

        .btn-icon-nav:hover {
            border-color: #8D887D;
            color: #FFFFFF;
        }

        /* Editorial Tables */
        .table-editorial {
            width: 100%;
            border-collapse: collapse;
            font-variant-numeric: tabular-nums;
        }

        .table-editorial thead th {
            background-color: var(--ed-stone);
            color: var(--ed-obsidian);
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.09em;
            text-transform: uppercase;
            padding: 0.85rem 1rem;
            border-bottom: 1px solid var(--ed-border);
            white-space: nowrap;
        }

        .table-editorial tbody td {
            padding: 0.8rem 1rem;
            border-bottom: 1px solid #ECE7DC;
            vertical-align: middle;
            color: var(--ed-obsidian);
        }

        .table-editorial tbody tr:hover {
            background-color: #F4F0E7;
        }

        /* Forms & Inputs */
        .form-control,
        .form-select {
            background-color: #FFFFFF;
            border: 1px solid #CFC9BC;
            border-radius: 2px;
            color: var(--ed-obsidian);
            font-size: 0.86rem;
            padding: 0.52rem 0.78rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--ed-olive);
            box-shadow: 0 0 0 2px rgba(92, 98, 61, 0.14);
        }

        .form-label {
            font-size: 0.73rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--ed-muted);
            margin-bottom: 0.4rem;
        }

        /* Calm Status Pills */
        .ed-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.28rem 0.7rem;
            border-radius: 2px;
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .ed-pill-sage {
            background-color: var(--ed-sage-bg);
            color: var(--ed-sage-text);
        }

        .ed-pill-amber {
            background-color: var(--ed-amber-bg);
            color: var(--ed-amber-text);
        }

        .ed-pill-clay {
            background-color: var(--ed-clay-bg);
            color: var(--ed-clay-text);
        }

        .ed-pill-stone {
            background-color: var(--ed-stone);
            color: var(--ed-charcoal);
        }

        /* Alerts & Reminders */
        .ed-notice {
            padding: 0.95rem 1.25rem;
            border-radius: 2px;
            border-left: 3px solid var(--ed-olive);
            background-color: var(--ed-stone);
            color: var(--ed-obsidian);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
        }

        .ed-notice.reminder {
            border-left-color: #9A7426;
            background-color: var(--ed-amber-bg);
            color: var(--ed-amber-text);
        }

        .ed-notice.error {
            border-left-color: #8E3730;
            background-color: var(--ed-clay-bg);
            color: var(--ed-clay-text);
        }

        .ed-container {
            max-width: 1360px;
            margin: 0 auto;
            padding: 0 2rem 4rem;
        }

        @media (max-width: 991.98px) {
            .ed-topbar-inner {
                grid-template-columns: 1fr;
                padding: 0.85rem 1rem;
                text-align: center;
            }

            .ed-nav-group.left,
            .ed-nav-group.right {
                justify-content: center;
                flex-wrap: wrap;
                gap: 0.9rem;
            }

            .ed-container {
                padding: 0 1rem 3rem;
            }
        }
    </style>
    @stack('styles')
</head>

<body>
    @php
        $navState = app(\App\Services\MilestoneGatekeeper::class)->getState();
        $m2Open = (bool) $navState->m1_kriteria_valid;
        $m3Open = $m2Open && (bool) $navState->m2_ahp_konsisten;
        $m4Open = $m3Open && (bool) $navState->m3_alternatif_tervalidasi;
        $m5Open = $m4Open && (bool) $navState->m4_saw_terhitung;
    @endphp

    <header class="ed-topbar">
        <div class="ed-topbar-inner">
            <nav class="ed-nav-group left">
                <a href="{{ route('spk.kriteria') }}"
                    class="ed-nav-link {{ request()->routeIs('spk.kriteria') ? 'active' : '' }}">
                    01 Kriteria
                </a>
                <a href="{{ $m2Open ? route('spk.ahp') : '#' }}"
                    class="ed-nav-link {{ request()->routeIs('spk.ahp') ? 'active' : '' }} {{ !$m2Open ? 'locked' : '' }}">
                    02 Pembobotan AHP
                </a>
                <a href="{{ $m3Open ? route('spk.alternatif') : '#' }}"
                    class="ed-nav-link {{ request()->routeIs('spk.alternatif') ? 'active' : '' }} {{ !$m3Open ? 'locked' : '' }}">
                    03 Data Alternatif
                </a>
            </nav>

            <a href="{{ route('spk.kriteria') }}" class="ed-brand">
                Ardina — SPK Hybrid AHP &amp; SAW
            </a>

            <div class="ed-nav-group right">
                <a href="{{ $m4Open ? route('spk.perhitungan') : '#' }}"
                    class="ed-nav-link {{ request()->routeIs('spk.perhitungan') ? 'active' : '' }} {{ !$m4Open ? 'locked' : '' }}">
                    04 Perhitungan SAW
                </a>
                <a href="{{ $m5Open ? route('spk.hasil') : '#' }}"
                    class="ed-nav-link {{ request()->routeIs('spk.hasil') ? 'active' : '' }} {{ !$m5Open ? 'locked' : '' }}">
                    05 Hasil &amp; Evaluasi
                </a>

                <form action="{{ route('spk.reset') }}" method="POST" class="m-0"
                    onsubmit="return confirm('Mulai dari awal? Seluruh data kriteria, bobot AHP, dan data alternatif saat ini akan dihapus.');">
                    @csrf
                    <button type="submit" class="btn-icon-nav" title="Mulai dari Awal">
                        <i class="bx bx-reset"></i> Reset
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="ed-container">
        @if (session('success'))
            <div class="ed-notice mt-4">
                <i class="bx bx-check-circle fs-5 mt-1"></i>
                <div class="flex-grow-1">{{ session('success') }}</div>
            </div>
        @endif

        @if (session('error'))
            <div class="ed-notice error mt-4">
                <i class="bx bx-error-circle fs-5 mt-1"></i>
                <div class="flex-grow-1">{{ session('error') }}</div>
            </div>
        @endif

        @if ($errors->any())
            <div class="ed-notice error mt-4">
                <i class="bx bx-error-circle fs-5 mt-1"></i>
                <div>
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            if (typeof renderMathInElement === "function") {
                renderMathInElement(document.body, {
                    delimiters: [{
                            left: '$$',
                            right: '$$',
                            display: true
                        },
                        {
                            left: '$',
                            right: '$',
                            display: false
                        }
                    ]
                });
            }
        });
    </script>
    @stack('scripts')
</body>

</html>
