<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#B91C1C">
    <title>@yield('title', 'Sistem Informasi UKS')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v={{ filemtime(public_path('favicon.svg')) }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v={{ filemtime(public_path('favicon-32x32.png')) }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}?v={{ filemtime(public_path('favicon-16x16.png')) }}">
    <link rel="icon" type="image/x-icon" sizes="16x16 32x32 48x48" href="{{ asset('favicon.ico') }}?v={{ filemtime(public_path('favicon.ico')) }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v={{ filemtime(public_path('apple-touch-icon.png')) }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}?v={{ filemtime(public_path('manifest.json')) }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <a href="#main-content" class="skip-link">Langsung ke konten utama</a>

    <div class="app-shell">
        <aside id="app-sidebar" class="sidebar" aria-label="Menu navigasi utama">
            <div class="sidebar-brand">
                <span class="brand-mark" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M9 3h6v6h6v6h-6v6H9v-6H3V9h6V3z"/>
                    </svg>
                </span>
                <div>
                    <span class="brand-title">UKS Sekolah</span>
                    <span class="brand-subtitle">Administrasi UKS</span>
                </div>
                <button type="button" id="sidebar-close" class="sidebar-close" aria-label="Tutup menu">
                    Tutup
                </button>
            </div>

            <nav class="sidebar-nav" aria-label="Navigasi aplikasi">
                <ul class="nav-list">
                    <li>
                        <a href="{{ route('dashboard') }}" class="nav-link" @if (request()->routeIs('dashboard')) aria-current="page" @endif>
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('siswa.index') }}" class="nav-link" @if (request()->routeIs('siswa.*')) aria-current="page" @endif>
                            Data Siswa
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('obat.index') }}" class="nav-link" @if (request()->routeIs('obat.*')) aria-current="page" @endif>
                            Data Obat
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('kunjungan.index') }}" class="nav-link" @if (request()->routeIs('kunjungan.*')) aria-current="page" @endif>
                            Data Kunjungan
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>

        <div id="sidebar-backdrop" class="sidebar-backdrop" aria-hidden="true"></div>

        <div class="main-area">
            <header class="topbar">
                <div class="topbar-left">
                    <button
                        type="button"
                        id="menu-toggle"
                        class="menu-toggle"
                        aria-controls="app-sidebar"
                        aria-expanded="false"
                    >
                        Menu
                    </button>
                    <p class="topbar-title">@yield('topbar_title', 'Sistem Informasi UKS')</p>
                </div>
                <div class="topbar-meta">
                    {{ now()->format('d/m/Y') }}
                </div>
            </header>

            <main id="main-content" class="page-content" tabindex="-1">
                @if (session('success'))
                    <div class="alert alert-success" role="status" aria-live="polite">
                        <span class="alert-tag">Berhasil:</span>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-error" role="alert">
                        <span class="alert-tag">Gagal:</span>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-error" role="alert">
                        <div>
                            <span class="alert-tag">Periksa kembali data yang diisi:</span>
                            <ul class="alert-list">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <dialog id="delete-confirm-dialog" class="confirm-dialog" aria-labelledby="delete-confirm-title">
        <h2 id="delete-confirm-title" class="confirm-dialog-title">Konfirmasi Hapus Data</h2>
        <p id="delete-confirm-message" class="confirm-dialog-message">Data yang dihapus tidak dapat dikembalikan.</p>
        <div class="confirm-dialog-actions">
            <button type="button" id="delete-confirm-cancel" class="btn btn-secondary">Batal</button>
            <button type="button" id="delete-confirm-submit" class="btn btn-primary">Ya, Hapus</button>
        </div>
    </dialog>

    <script src="{{ asset('js/app.js') }}" defer></script>
    <script>
        (function () {
            if (!('serviceWorker' in navigator) || !window.isSecureContext) {
                return;
            }
            navigator.serviceWorker.getRegistrations().then(function (registrations) {
                var hadRegistration = registrations.length > 0;
                var unregisterTasks = registrations.map(function (registration) {
                    return registration.unregister();
                });
                var cacheTasks = 'caches' in window
                    ? caches.keys().then(function (names) {
                        return Promise.all(names.map(function (name) {
                            return caches.delete(name);
                        }));
                    })
                    : Promise.resolve();

                return Promise.all([Promise.all(unregisterTasks), cacheTasks]).then(function () {
                    if (!hadRegistration) {
                        return;
                    }
                    try {
                        if (!sessionStorage.getItem('uks_sw_cleaned')) {
                            sessionStorage.setItem('uks_sw_cleaned', '1');
                            window.location.reload();
                        }
                    } catch (e) {
                        // Abaikan jika sessionStorage tidak tersedia.
                    }
                });
            }).catch(function () {
                // Abaikan jika Service Worker API dibatasi oleh browser.
            });
        })();
    </script>
</body>
</html>
