@extends('layouts.masterAuth')
@section('image',  asset('images/bg-lgn3.png') )
@section('title', 'login')
@section('page-context','Connect, share, and stay close with the people in your life.')

@section('contentAuth')
        <div class="login-box">
        <h1>Login</h1>
        <p class="login-subtitle">Welcome back! Please enter your details to access your account.</p>

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input
                    type="email"
                    class="form-control custom-input"
                    id="email"
                    name="email"
                    placeholder="Enter your email address"
                    value="{{ old('email') }}"
                >
                @error('email')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label for="password" class="form-label mb-0">Password</label>
                    <a href="{{ route('email.email') }}" role="button" class="forgot-link">Forgot password?</a>
                </div>
                <input
                    type="password"
                    class="form-control custom-input"
                    id="password"
                    name="password"
                    placeholder="••••••••••"
                    oncopy="return false;"
                    oncut="return false;"
                >
                @error('password')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="remember-wrap mb-4">
                <input type="checkbox" class="remember-checkbox" id="remember" name="remember" checked>
                <label for="remember" class="remember-label">Remember me</label>
            </div>

            <button type="submit" class="btn btn-login">Submit</button>

        </form>
        
        @if ($errors->any())
            @foreach ($errors->all() as $mesg)
                <small style="color: red;">{{ $mesg }}</small>
            @endforeach
        @endif
        <div class="auth-divider">
            <span>or</span>
        </div>
        <a href="{{ route('redirect') }}" class="btn-google">
                <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="Google" width="20" height="20">
            <span>Login with Google</span>
        </a>
        @error('login')
            <div class="mt-3">
                <x-alert type="danger" :message="$message" />
            </div>
        @enderror

        <div class="signup-prompt">
            <p>Don't have an account? <a href="{{ route('signupForm') }}">Sign up</a></p>
        </div>
    </div>
    <div class="login-footer">
        © {{ date('Y') }} HoussamBook. All rights reserved.
    </div>
</div>
@endsection

