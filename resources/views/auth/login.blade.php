@extends('layouts.app')
@section('title', 'Login')

@section('content')
    <style>
        .auth-hero {
            background: linear-gradient(135deg, #0f1e64 0%, #4b67a2 100%);
            color: white;
            padding: 22px 20px;
            border-radius: 12px;
            margin-bottom: 14px;
            box-shadow: 0 10px 25px rgba(15, 30, 100, .18);
        }

        .card-soft {
            border: none;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
        }

        .btn-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 999px;
            padding: 10px 16px;
            font-weight: 800;
            box-shadow: 0 8px 20px rgba(102, 126, 234, .35);
            transition: transform .2s ease, box-shadow .2s ease;
            color: #fff;
        }

        .btn-gradient:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 26px rgba(102, 126, 234, .5);
            color: #fff;
        }

        .form-control {
            border-radius: 12px;
            padding: 12px 14px;
        }

        .muted-link a {
            text-decoration: none;
        }

        .muted-link a:hover {
            text-decoration: underline;
        }
    </style>

    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">

            <div class="auth-hero">
                <div class="fw-bold" style="font-size: 1.35rem;">👋 Selamat Datang</div>
                <div class="opacity-75">Silakan login untuk melanjutkan booking pendakian Gunung Buthak.</div>
            </div>

            <div class="card card-soft">
                <div class="card-body p-4">
                    <div class="mb-3">
                        <h4 class="mb-1 fw-bold">Login</h4>
                        <p class="text-muted small mb-0">Masuk untuk melakukan booking.</p>
                    </div>

                    <form method="POST" action="{{ route('login.post') }}" class="row g-3" novalidate>
                        @csrf

                        <div class="col-12">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control" required placeholder="nama@email.com"
                                value="{{ old('email') }}">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Password</label>
                            <input type="password" name="password" class="form-control" required placeholder="••••••••">
                        </div>

                        <div class="col-12 d-flex justify-content-between align-items-center">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label" for="remember">Remember</label>
                            </div>

                            <button class="btn btn-gradient">
                                Login →
                            </button>
                        </div>
                    </form>

                    <div class="mt-3 text-muted small muted-link">
                        Belum punya akun? <a href="{{ route('register') }}">Register</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
