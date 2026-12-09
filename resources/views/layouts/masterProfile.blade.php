@extends('layouts.master')
@section('title', 'Account Settings')

@section('content')
<div class="profile-page-wrapper">
    <h1 class="profile-page-title">Account Settings</h1>
    <p class="profile-page-subtitle">Manage your profile information and security preferences.</p>

    <div class="profile-card">
        <div class="profile-tabs">
            <a href="{{ route('profile') }}" class="profile-tab-link {{ Request::routeIs('profile') ? 'active' : '' }}">
                <i class="bi bi-person"></i>
                <span>Profile</span>
            </a>
            <a href="{{ route('profile.changePassword') }}" class="profile-tab-link {{ Request::routeIs('profile.changePassword*') ? 'active' : '' }}">
                <i class="bi bi-shield-lock"></i>
                <span>Change Password</span>
            </a>
        </div>

        <div class="profile-card-body">
        
                @if (session('successModification'))
                    <x-alert type="success" :message="session('successModification')" />
                @elseif (session('status'))
                    <x-alert type="success" :message="session('status')" />
                @elseif (session('message'))
                    <x-alert type="success" :message="session('message')" />
                @endif
            
            @yield('profileContent')
        </div>
    </div>
</div>
@endsection