@extends('layouts.masterAuth')
@section('image', asset('images/bg-lgn3.png'))
@section('title', 'signup')
@section('page-context','Join HoussamBook today and start sharing your moments with friends.')

@section('contentAuth')
            <div class="login-box signup-box">
                <h1>Create account</h1>
                <p class="login-subtitle">Fill in your details below to join the community.</p>

                @if (session('error'))
                    <x-alert type="danger" :message="session('error')" />
                @endif

                <form method="POST" action="{{ route('signup') }}" novalidate>
                    @csrf

                    <!-- Full Name -->
                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name</label>
                        <input
                            type="text"
                            class="form-control custom-input @error('name') is-invalid @enderror"
                            id="name"
                            name="name"
                            placeholder="e.g. Houssam Benali"
                            value="{{ old('name') }}"
                            required
                        >
                        @error('name')
                            <div class="field-error">
                                <i class="bi bi-exclamation-circle"></i>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <!-- Email & Date of Birth -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-7">
                            <label for="email" class="form-label">Email address</label>
                            <input
                                type="email"
                                class="form-control custom-input @error('email') is-invalid @enderror"
                                id="email"
                                name="email"
                                placeholder="you@example.com"
                                value="{{ old('email') }}"
                                required
                            >
                            @error('email')
                                <div class="field-error">
                                    <i class="bi bi-exclamation-circle"></i>
                                    <span>{{ $message }}</span>
                                </div>
                            @enderror
                        </div>

                        <div class="col-md-5">
                            <label for="date" class="form-label">Date of Birth</label>
                            <input
                                type="date"
                                class="form-control custom-input @error('date') is-invalid @enderror"
                                id="date"
                                name="date"
                                value="{{ old('date') }}"
                            >
                            @error('date')
                                <div class="field-error">
                                    <i class="bi bi-exclamation-circle"></i>
                                    <span>{{ $message }}</span>
                                </div>
                            @enderror
                        </div>
                    </div>

                    <!-- Password & Confirm Password -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="password" class="form-label">Password</label>
                            <input
                                type="password"
                                class="form-control custom-input @error('password') is-invalid @enderror"
                                id="password"
                                name="password"
                                placeholder="••••••••••"
                                required
                                oncopy="return false;"
                                oncut="return false;"
                            >
                            @error('password')
                                <div class="field-error">
                                    <i class="bi bi-exclamation-circle"></i>
                                    <span>{{ $message }}</span>
                                </div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label">Confirm Password</label>
                            <input
                                type="password"
                                class="form-control custom-input @error('password_confirmation') is-invalid @enderror"
                                id="password_confirmation"
                                name="password_confirmation"
                                placeholder="••••••••••"
                                required
                                oncopy="return false;" 
                                oncut="return false;"
                            >
                            @error('password_confirmation')
                                <div class="field-error">
                                    <i class="bi bi-exclamation-circle"></i>
                                    <span>{{ $message }}</span>
                                </div>
                            @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn btn-login">Create Account</button>
                </form>
                <div class="auth-divider">
                    <span>or</span>
                </div>

                <!-- زر التسجيل بحساب Google -->
                <a href="#" class="btn-google">
                    <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="Google" width="20" height="20">
                    <span>Sign up with Google</span>
                </a>

                <div class="signup-prompt">
                    <p>Already have an account? <a href="{{ route('loginForm') }}">Login</a></p>
                </div>
            </div>

            <div class="login-footer">
                © {{ date('Y') }} HoussamBook. All rights reserved.
            </div>
@endsection