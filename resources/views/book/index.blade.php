@extends('layouts.master')
@section('title', 'Home')
@section('content')
    <div>
        <h1>Welcome {{ auth()->user()->name ?? 'Guest' }}</h1>
        <p>This is the home page of the HoussamBook application.</p>
    </div>
@endsection