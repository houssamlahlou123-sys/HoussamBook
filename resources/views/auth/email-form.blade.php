@extends('layouts.masterAuth')
@section('image',  asset('images/bg-lgn3.png') )
@section('title', 'email-form')
@section('description', 'Forgot your password? Enter your email and we’ll help you back in.')

@section('contentAuth')
    <div class="login-box form-box verfy">
        <div class="step">
            <span>Step 1 of 3 • Account Recovery</span>
        </div>
        <div class="iconSec key">
            <i class="bi bi-key"></i>
        </div>
        <h1>Forgot your password ?</h1>
        <p class="p-dt">Enter the email address associated with your account and we'll send you a 6-digit code to reset your password</p>
        <form action="{{ route('email.emailSend') }}" method="post" class="form-verfy"> 
            @csrf
            <div class="inp">

                <i class="bi bi-envelope"></i>
                <input type="text" name="email" placeholder="your email..." class="email-input" value="{{ old('email') }}">
            </div>
            <input type="submit" value="Verify & Continue">
        </form>
        @error('email')
            <div class="mt-3">
                <p style="color: red;">{{$message}} </p>
            </div>
        @enderror
        <small>remember your password? <a href="{{ route('loginForm') }}">Back to login</a></small>
    </div>

@endsection