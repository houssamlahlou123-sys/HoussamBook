<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>HoussamBook - @yield('title')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="{{ Request::routeIs('loginForm', 'signupForm') ? 'auth-body' : '' }}">
    <header>
        <nav class="navbar navbar-expand-lg bg-white px-3 py-2">
            <div class="container-fluid">
                <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" width="28" height="28" class="d-inline-block">
                    <span class="brand-top fw-bold">HoussamBook</span>
                </a>

                <div class="d-flex align-items-center serch">
                    @if (Route::currentRouteName() == 'home')
                    <form action="" method="GET" class="fr-search">
                        @csrf
                        <span class="input-group-append">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" name="search" class="form-control border border-dark rounded bg-light" placeholder="Search..." aria-label="Search">
                    </form>
                    @endif
                </div>

                <div class="navbar" id="navbarNav">
                    <ul class="navbar-nav ms-auto align-items-center gap-3">
                        @auth
                        <li class="nav-item">
                            <a class="nav-link auth-nav-link {{ Request::routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                        </li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-link nav-link auth-nav-link">Logout</button>
                            </form>
                        </li>
                        <li class="nav-item rounded-circle overflow-hidden" style="width: 45px; height: 45px;">
                            <a class="nav-link p-0 {{ Request::routeIs('profile','profile.*') ? 'active' : '' }}" href="{{ route('profile') }}">
                                <img src="{{ isset(auth()->user()->picture) ? asset('images/' . auth()->user()->picture) : asset('images/user-placeholder.png') }}" alt="User Image" class="img-fluid rounded-circle" style="width: 100%; height: 100%; object-fit: cover;">
                            </a>
                        </li>
                        @else
                        <li class="nav-item">
                            <a class="nav-link auth-nav-link {{ Request::routeIs('loginForm') ? 'active' : '' }}" href="{{ route('loginForm') }}">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link auth-nav-link {{ Request::routeIs('signupForm') ? 'active' : '' }}" href="{{ route('signupForm') }}">Sign Up</a>
                        </li>
                        @endauth
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    @unless(Request::routeIs('loginForm', 'signupForm','email.verify'))
    @section('footer')
    <footer class="bg-light text-center text-lg-start">
        <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.2);">
            © {{ date('Y') }} HoussamBook. All rights reserved.
        </div>
    </footer>
    @show
    @endunless
</body>
</html>