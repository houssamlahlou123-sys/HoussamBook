@extends('layouts.master')
@section('title', 'Sign In')
@section('content')
    <div>
        <h1>Sign In</h1>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label" value="{{ old('name') }}">Name</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            @error('name')
                <x-alert type="danger" :message="$message" />  
            @enderror
            <div class="mb-3">
                <label for="email" class="form-label" value="{{ old('email') }}">Email address</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            @error('email')
                <x-alert type="danger" :message="$message" />
            @enderror
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            @error('password')
                <x-alert type="danger" :message="$message" />
            @enderror
            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Confirm Password</label>
                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
            </div>
            @error('password_confirmation')
                <x-alert type="danger" :message="$message" />
            @enderror
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
        <p>Already have an account? <a href="{{ route('login') }}">Login</a></p>
    </div>
@endsection