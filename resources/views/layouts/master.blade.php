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
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <a class="navbar-brand" href="{{ route('home') }}">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" width="30" height="24" class="d-inline-block align-text-top">
                    HoussamBook
                </a>
                
                <div class=" navbar" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        @auth
                        <li class="nav-item">
                            <a class="nav-link text-decoration-underline link-offset-2 link-underline-dark link-underline-opacity-0 link-underline-opacity-100-hover {{ Request::routeIs('home') ? 'active  link-underline-opacity-100' : '' }}" href="{{ route('home') }}">Home</a>
                        </li>
                        <li class="nav-item">
                            
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-link nav-link text-decoration-underline link-offset-2 link-underline-dark link-underline-opacity-0 link-underline-opacity-100-hover">Logout</button>
                            </form>
                        </li>
                        <li class="nav-item rounded-circle overflow-hidden" style="width: 50px; height: 50px;">
                            <a class="nav-link text-decoration-underline link-offset-2 link-underline-dark link-underline-opacity-0 link-underline-opacity-100-hover {{ Request::routeIs('profile','profile.*') ? 'active  link-underline-opacity-100 bg-secondary' : '' }}" href="{{ route('profile') }}"><img src="{{ isset(auth()->user()->picture) ? asset('images/' . auth()->user()->picture) : asset('images/user-placeholder.png') }}" alt="User Image" class="img-fluid rounded-circle hover" style="width: 100%; height: 100%; object-fit: cover;"></a>
                        </li>
                        @else
                        <li class="nav-item">
                            <a class="nav-link text-decoration-underline link-offset-2 link-underline-dark link-underline-opacity-0 link-underline-opacity-100-hover {{ Request::routeIs('loginForm') ? 'active link-underline-opacity-100' : '' }} " href="{{ route('loginForm') }}">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-decoration-underline link-offset-2 link-underline-dark link-underline-opacity-0 link-underline-opacity-100-hover {{ Request::routeIs('signupForm') ? 'active link-underline-opacity-100' : '' }} " href="{{ route('signupForm') }}">Sign Up</a>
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
    <footer class="bg-light text-center text-lg-start">
        <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.2);">
            © {{ date('Y') }} HoussamBook. All rights reserved.
        </div>
    </footer>
</body>
</html>