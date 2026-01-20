@extends('layouts.app')
@section('title', 'Register')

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
        <div class="col-md-8 col-lg-6">

            <div class="auth-hero">
                <div class="fw-bold" style="font-size: 1.35rem;">✨ Buat Akun</div>
                <div class="opacity-75">Daftar untuk melakukan booking pendakian Gunung Buthak.</div>
            </div>

            <div class="card card-soft">
                <div class="card-body p-4">
                    <div class="mb-3">
                        <h4 class="mb-1 fw-bold">Register</h4>
                        <p class="text-muted small mb-0">Buat akun untuk booking.</p>
                    </div>

                    <form method="POST" action="{{ route('register.post') }}" class="row g-3" novalidate>
                        @csrf

                        <div class="col-12">
                            <label class="form-label fw-semibold">Nama</label>
                            <input type="text" name="name" class="form-control" required placeholder="Nama lengkap"
                                value="{{ old('name') }}">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control" required placeholder="nama@email.com"
                                value="{{ old('email') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Password</label>
                            <input type="password" name="password" class="form-control" required placeholder="••••••••">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="form-control" required
                                placeholder="••••••••">
                        </div>

                        <div class="col-12 d-flex justify-content-end mt-2">
                            <button class="btn btn-gradient">
                                Register →
                            </button>
                        </div>
                    </form>

                    <div class="mt-3 text-muted small muted-link">
                        Sudah punya akun? <a href="{{ route('login') }}">Login</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
