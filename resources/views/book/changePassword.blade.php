@extends('layouts.masterProfile')
@section('profileContent')



<div class="row">
    <div class="col-12">
        <h3>Change Password :</h3>
        <form action="{{ route('profile.changePassword') }}" method="POST">
            @csrf
            @method('PUT')
            <label for="current_password">Current Password:</label>
            <input type="password" id="current_password" name="current_password" class="form-control mb-3 border border-dark rounded bg-light" required>
            @error('current_password')
                @foreach($errors->get('current_password') as $message)
                    <x-alert type="danger" :message="$message" />
                @endforeach
            @enderror
            <label for="password">New Password:</label>
            <input type="password" id="password" name="password" class="form-control mb-3 border border-dark rounded bg-light" required>
            <label for="password_confirmation">Confirm New Password:</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control mb-3 border border-dark rounded bg-light" required>
            @error('password')
                @foreach ($errors->get('password') as $message)
                    <x-alert type="danger" :message="$message" />
                @endforeach
            @enderror
            @error('password_confirmation')
                @foreach ($errors->get('password_confirmation') as $message)
                    <x-alert type="danger" :message="$message" />
                @endforeach
            @enderror
            <button type="submit" class="btn btn-primary">Change Password</button>
        </form>
    </div>
@endsection