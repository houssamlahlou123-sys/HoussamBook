@extends('layouts.master')
@section('title', 'Login')
@section('content')
    <div class="container mt-5">
        <h1>Login</h1>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input type="text" class="form-control border-dark" id="email" name="email" aria-describedby="emailHelp" value={{ old('login')}}>
                <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
                @error('email')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control border-dark" id="password" name="password" >
                @error('password')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
        @error('login')
            <x-alert type="danger" :message="$message" />
        @enderror
        <div class="mt-3">
            <p>Don't have an account? <a href="{{ route('signupForm') }}">Sign up</a></p>
        </div>
    </div>
@endsection