@extends('layouts.guest.app')

@section('title', 'Login - LaFemme Florist')

@section('content')
    <section class="section bg-cream2 py-5" style="min-height: 75vh; display: flex; align-items: center;">
        <div class="container py-4">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-5">
                    <div class="card border-0 shadow-sm p-4 p-md-5" style="border-radius: 16px; background: #ffffff;">
                        <div class="text-center mb-4">
                            <span class="eyebrow center" style="font-size: 0.8rem; letter-spacing: 2px;">LAFEMME
                                FLORIST</span>
                            <h2 class="section-title mb-1"
                                style="font-family: 'Cormorant Garamond', serif; font-size: 2.2rem;">Login Akun</h2>
                            <p class="text-muted small">Silakan masuk menggunakan akun Anda</p>
                        </div>

                        {{-- Pesan Sukses (misal setelah register / logout) --}}
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show small py-2 mb-3" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        {{-- Pesan Error Login --}}
                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show small py-2 mb-3" role="alert">
                                <ul class="mb-0 ps-3">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form action="{{ route('auth.login') }}" method="POST">
                            @csrf
                            <div class="mb-3 text-start">
                                <label for="email" class="form-label small fw-semibold text-secondary">Email</label>
                                <input type="email" name="email" id="email" class="form-control px-3 py-2"
                                    value="{{ old('email') }}" placeholder="alamat@email.com"
                                    style="border-radius: 8px; border: 1px solid #e2e8f0;" required autofocus>
                            </div>

                            <div class="mb-3 text-start">
                                <label for="password" class="form-label small fw-semibold text-secondary">Password</label>
                                <input type="password" name="password" id="password" class="form-control px-3 py-2"
                                    placeholder="Password" style="border-radius: 8px; border: 1px solid #e2e8f0;" required>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember">
                                    <label class="form-check-label small text-secondary" for="remember">
                                        Remember me
                                    </label>
                                </div>
                                <a href="{{ route('password.request') }}"
                                    class="small text-decoration-none text-secondary">Lupa password?</a>
                            </div>

                            <button type="submit" class="btn btn-rose w-100 py-2 fw-semibold" style="border-radius: 8px;">
                                LOGIN SEKARANG
                            </button>

                            <div class="mt-3 text-center">
                                <a href="{{ route('redirect.google') }}" class="btn btn-outline-secondary w-100">
                                    Login with Google
                                </a>
                            </div>
                        </form>

                        <div class="text-center mt-4">
                            <span class="small text-muted">
                                Belum punya akun?
                                <a href="{{ route('register') }}" class="fw-semibold text-decoration-none"
                                    style="color: #b54865;">Daftar Akun</a>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection