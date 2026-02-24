<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'Booking Buthak'))</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Optional: Bootstrap Icons (kalau butuh icon) --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --bb-primary: #0d6efd;
            --bb-dark: #0f1e64;
            --bb-grad-a: #667eea;
            --bb-grad-b: #764ba2;
        }

        body {
            background: #f6f7fb;
        }

        .bb-navbar {
            background: linear-gradient(135deg, var(--bb-dark) 0%, #355aa8 55%, var(--bb-primary) 100%);
            box-shadow: 0 10px 25px rgba(13, 110, 253, .18);
        }

        .bb-brand {
            letter-spacing: -0.01em;
        }

        .bb-pill {
            border-radius: 999px !important;
        }

        .bb-card {
            border: 1px solid rgba(0, 0, 0, .06);
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
            background: #fff;
        }

        .bb-link-active {
            color: #fff !important;
            font-weight: 700;
            position: relative;
        }

        .bb-link-active::after {
            content: "";
            position: absolute;
            left: .35rem;
            right: .35rem;
            bottom: .25rem;
            height: 2px;
            border-radius: 2px;
            background: rgba(255, 255, 255, .85);
        }

        .bb-btn-gradient {
            background: linear-gradient(135deg, var(--bb-grad-a) 0%, var(--bb-grad-b) 100%);
            border: none;
            color: #fff;
            box-shadow: 0 8px 20px rgba(102, 126, 234, .35);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .bb-btn-gradient:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 26px rgba(102, 126, 234, .5);
            color: #fff;
        }

        .bb-alert {
            border-radius: 14px;
            border: 1px solid rgba(0, 0, 0, .06);
            box-shadow: 0 8px 20px rgba(0, 0, 0, .06);
        }

        .bb-footer {
            color: #6c757d;
        }
    </style>

    @stack('styles')
</head>

<body>

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg navbar-dark bb-navbar py-2">
        <div class="container">
            <a class="navbar-brand fw-bold bb-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                <span class="d-inline-flex align-items-center justify-content-center bg-white text-primary rounded-3"
                    style="width:34px;height:34px;box-shadow:0 8px 18px rgba(0,0,0,.12);">
                    <i class="bi bi-geo-alt-fill"></i>
                </span>
                <span>Booking Buthak</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="nav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-1 gap-lg-2">

                    @auth
                        @if (auth()->user()->role === 'admin')
                            {{-- ===== ADMIN NAV ===== --}}
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'bb-link-active' : '' }}"
                                    href="{{ route('admin.dashboard') }}">
                                    Dashboard
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.jalur.*') ? 'bb-link-active' : '' }}"
                                    href="{{ route('admin.jalur.index') }}">
                                    Kelola Jalur
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.pemesanan.*') ? 'bb-link-active' : '' }}"
                                    href="{{ route('admin.pemesanan.index') }}">
                                    Data Pemesanan
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.redeem.*') ? 'bb-link-active' : '' }}"
                                    href="{{ route('admin.redeem.form') }}">
                                    Redeem Kode
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.monitoring.*') ? 'bb-link-active' : '' }}"
                                    href="{{ route('admin.monitoring.index') }}">
                                    Monitoring
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.chat.*') ? 'bb-link-active' : '' }}"
                                    href="{{ route('admin.chat.index') }}">
                                    Chat <span id="chatUnreadBadge" class="badge bg-danger ms-1" style="display: none;"></span>
                                </a>
                            </li>

                            <li class="nav-item d-none d-lg-block">
                                <span class="text-white-50 mx-2">|</span>
                            </li>
                        @else
                            {{-- ===== USER NAV ===== --}}
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('jalur.index') ? 'bb-link-active' : '' }}"
                                    href="{{ route('jalur.index') }}">
                                    Jalur
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('hari_ini.index') ? 'bb-link-active' : '' }}"
                                    href="{{ route('hari_ini.index') }}">
                                    Hari Ini
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('booking.syarat*', 'booking.form*', 'booking.step*') ? 'bb-link-active' : '' }}"
                                    href="{{ route('booking.syarat') }}">
                                    Booking
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('pemesanan.*') ? 'bb-link-active' : '' }}"
                                    href="{{ route('pemesanan.index') }}">
                                    Pemesanan Saya
                                </a>
                            </li>

                            <li class="nav-item d-none d-lg-block">
                                <span class="text-white-50 mx-2">|</span>
                            </li>
                        @endif

                        {{-- ===== PROFILE DROPDOWN (UNTUK SEMUA YANG LOGIN) ===== --}}
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-1"></i> {{ auth()->user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <form method="POST" action="{{ route('logout') }}" class="px-3">
                                        @csrf
                                        <button class="btn btn-outline-danger w-100 bb-pill">
                                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        {{-- ===== GUEST NAV ===== --}}
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('jalur.index') ? 'bb-link-active' : '' }}"
                                href="{{ route('jalur.index') }}">
                                Jalur
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('hari_ini.index') ? 'bb-link-active' : '' }}"
                                href="{{ route('hari_ini.index') }}">
                                Hari Ini
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('booking.syarat*', 'booking.form*', 'booking.step*') ? 'bb-link-active' : '' }}"
                                href="{{ route('booking.syarat') }}">
                                Booking
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('login') ? 'bb-link-active' : '' }}"
                                href="{{ route('login') }}">
                                Login
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="btn btn-light btn-sm bb-pill px-3 fw-semibold" href="{{ route('register') }}">
                                Register
                            </a>
                        </li>
                    @endauth
                </ul>

            </div>
        </div>
    </nav>

    {{-- MAIN --}}
    <main class="py-4">
        <div class="container">

            {{-- FLASH --}}
            @if (session('success'))
                <div class="alert alert-success bb-alert alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-1"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger bb-alert alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger bb-alert">
                    <div class="fw-bold mb-1"><i class="bi bi-x-circle-fill me-1"></i> Terjadi kesalahan:</div>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')

            <div class="py-4 text-center bb-footer small">
                Booking Buthak • Sistem booking & pendataan pendakian
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')

    {{-- Chat Unread Badge Script --}}
    @auth
        @if(auth()->user()->role === 'admin')
            <script>
                function updateChatUnreadBadge() {
                    fetch('{{ route("admin.chat.unread.count") }}')
                        .then(response => response.json())
                        .then(data => {
                            const badge = document.getElementById('chatUnreadBadge');
                            if (data.count > 0) {
                                badge.textContent = data.count > 99 ? '99+' : data.count;
                                badge.style.display = 'inline';
                            } else {
                                badge.style.display = 'none';
                            }
                        })
                        .catch(error => console.error('Error fetching unread count:', error));
                }

                // Update badge on page load and every 30 seconds
                document.addEventListener('DOMContentLoaded', updateChatUnreadBadge);
                setInterval(updateChatUnreadBadge, 30000);
            </script>
        @endif
    @endauth

    {{-- Floating Chat Button for Users --}}
    @auth
        @if(auth()->user()->role !== 'admin')
            <a href="{{ route('chat.index') }}" class="btn btn-success rounded-circle position-fixed bottom-0 end-0 m-4 shadow-lg" style="width: 60px; height: 60px; z-index: 1050;" title="Chat dengan Admin">
                <i class="bi bi-chat-dots-fill fs-4 text-white"></i>
            </a>
        @endif
    @endauth
</body>

</html>
