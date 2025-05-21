<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Custom CSS -->
    <link href="{{ asset('css/custom.css') }}?v={{ time() }}" rel="stylesheet">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Tailwind & Bootstrap CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @yield('scripts')


    <!-- Bootstrap JS -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
</head>
<body class="text-gray-900 bg-gray-100 @yield('auth-bg')">

    <div id="app">
        <nav class="shadow-md bg-olive navbar navbar-expand-lg navbar-light">
            <div class="container">
                <img src="{{ asset('images/Group.png') }}" alt="Logo" width="40" height="40" class="align-text-top d-inline-block">
                <a class="text-lg font-bold text-white navbar-brand" href="{{ url('/') }}">
                    {{ config('app.name', 'Laravel') }}
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
             

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <a href="{{ url('/') }}" class="px-4 text-white nav-link btn btn-success ms-2">Home</a>
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="px-4 text-white nav-link btn btn-success ms-2" href="{{ route('login') }}">{{ __('Login') }}</a>
                                </li>
                            @endif
                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="px-4 text-white nav-link btn btn-success ms-2" href="{{ route('register') }}">{{ __('Register') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="font-semibold text-white nav-link dropdown-toggle" href="#" role="button"
                                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                 {{ Auth::user()->name }} ({{ Auth::user()->role ?? 'User' }}) - ID: {{ Auth::user()->id }}
                             </a>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                 document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                            <!-- Role-based Links -->
                            @if(Auth::check())
                                @if(Auth::user()->isFarmer())
                                    <li class="nav-item">
                                        <a href="{{ route('farmer.dashboard') }}" style="color: white;" class="nav-link">📊 Farmer Dashboard</a>
                                    </li>
                                @elseif(Auth::user()->isBuyer())
                                    <li class="nav-item">
                                        <a href="{{ route('buyer.dashboard') }}"  style="color: white;" class="nav-link">📊 Buyer Dashboard</a>
                                    </li>
                                @endif
                            @endif
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>
        
        <style>
            .bg-olive {
                background-color:  #143a02 !important;
            }
        </style>

        <!-- Main Content -->
        <main class="container py-8 mx-auto">
            <div class="p-6 bg-white rounded-lg shadow-md">
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>