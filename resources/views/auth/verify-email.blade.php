@extends('layouts.master')
@section('title', 'Verify Email')
@section('content')
<p>Siftna lik lien f email dyalk, cliki 3lih bach t-confirmer l-compte.</p>

@if (session('status') == 'verification-link-sent')
    <p>Lien jdid tsift l email dyalk!</p>
@endif

<form method="POST" action="{{ route('verification.send') }}">
    @csrf
    <button type="submit">3awed sift l-email</button>
</form>
@endsection