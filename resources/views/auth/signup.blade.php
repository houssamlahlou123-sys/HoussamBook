@extends('layouts.master')
@section('title', 'Sign Up')
@section('content')
    <div class="container mt-5">
        <h1>Sign Up</h1>
        <form method="POST" action="{{ route('signup') }}">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label" value="{{ old('name') }}">Full Name</label>
                <input type="text" class="form-control border-dark" id="name" name="name" required>
            </div>
            @error('name')
                <x-alert type="danger" :message="$message" />  
            @enderror
            <div class="mb-3">
                <label for="email" class="form-label" value="{{ old('email') }}">Email address</label>
                <input type="email" class="form-control border-dark" id="email" name="email" required>
            </div>
            @error('email')
                <x-alert type="danger" :message="$message" />
            @enderror
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control border-dark" id="password" name="password" required>
            </div>
            @error('password')
                <x-alert type="danger" :message="$message" />
            @enderror
            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Confirm Password</label>
                <input type="password" class="form-control border-dark" id="password_confirmation" name="password_confirmation" required>
            </div>
            @error('password_confirmation')
            <x-alert type="danger" :message="$message" />
            @enderror
            <div class="mb-3">
                <label for="date" class="form-label">Date of Birth</label>
                <input type="date" class="form-control border-dark" id="date" name="date">
            </div>
            @error('date')
                <x-alert type="danger" :message="$message" />
            @enderror
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
        <div class="mt-3">
            <p>Already have an account? <a href="{{ route('login') }}">Login</a></p>
        </div>
    </div>
@endsection