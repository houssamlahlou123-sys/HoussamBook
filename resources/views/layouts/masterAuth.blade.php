@extends('layouts.master')
@section('footer', '')

@section('content')
    <div class="cnt-log-pj">
        
        <div class="img">
            <img src=" @yield('image') " alt="HoussamBook Login">
            <div class="img-glass-card">
                <p>@yield('page-context')</p>
            </div>
        </div>

        
        <div class="cnt-log">
            @yield('contentAuth')
        </div>
        </div>
    </div>
@endsection