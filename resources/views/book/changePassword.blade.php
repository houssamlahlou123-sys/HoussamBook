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
            <label for="new_password">New Password:</label>
            <input type="password" id="new_password" name="new_password" class="form-control mb-3 border border-dark rounded bg-light" required>
            <label for="new_password_confirmation">Confirm New Password:</label>
            <input type="password" id="new_password_confirmation" name="new_password_confirmation" class="form-control mb-3 border border-dark rounded bg-light" required>
            <button type="submit" class="btn btn-primary">Change Password</button>
        </form>
    </div>
@endsection