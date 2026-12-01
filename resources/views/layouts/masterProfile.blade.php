@extends('layouts.master')
@section('title', 'Book Profile')
@section('content')
    <div class="container mt-5">
        <h1>User Profile :</h1>
        <div class="container mt-5 mb-5 bg-light">
            <nav class="navbar navbar-expand-lg bg-body-tertiary mb-3 border-bottom border-dark">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link text-decoration-underline link-offset-2 link-underline-dark link-underline-opacity-0 link-underline-opacity-100-hover  {{ Request::routeIs('profile') ? 'active link-underline-opacity-100' : '' }}" href="{{ route('profile') }}">Profile</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-decoration-underline link-offset-2 link-underline-dark link-underline-opacity-0 link-underline-opacity-100-hover {{ Request::routeIs('profile.changePasswordForm') ? 'active link-underline-opacity-100' : '' }}" href="{{ route('profile.changePasswordForm') }}">Change Password</a>
                    </li>
                </ul>
            </nav>
            @if (session('successModification'))
                    <x-alert type="success" :message="session('successModification')" />
                    @endif
                    @if (session('error'))
                    <x-alert type="error" :message="session('error')" />
            @endif
            @yield('profileContent')
        </div>
    </div>
@endsection