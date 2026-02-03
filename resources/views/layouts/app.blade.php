<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>

<body>
<div id="app">

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
        <div class="container">

            {{-- LOGO --}}
            <a class="navbar-brand" href="{{ url('/') }}">
                {{ config('app.name', 'Laravel') }}
            </a>


            {{-- TOGGLER --}}
            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent">

                <span class="navbar-toggler-icon"></span>
            </button>


            <div class="collapse navbar-collapse" id="navbarSupportedContent">

                {{-- LEFT MENU --}}
                <ul class="navbar-nav me-auto">

                    @auth

                    {{-- HOME --}}
                    <li class="nav-item">
                        <a class="nav-link
                           {{ request()->is('/') ? 'active fw-bold' : '' }}"
                           href="{{ url('/') }}">

                            Home
                        </a>
                    </li>


                    {{-- MASTER ITEM --}}
                    <li class="nav-item">
                        <a class="nav-link
                           {{ request()->is('master-items*') ? 'active fw-bold' : '' }}"
                           href="{{ route('master-items.index') }}">

                            Master Item
                        </a>
                    </li>


                    {{-- CATEGORY --}}
                    <li class="nav-item">
                        <a class="nav-link
                           {{ request()->is('categories*') ? 'active fw-bold' : '' }}"
                           href="{{ route('categories.index') }}">

                            Categories
                        </a>
                    </li>

                    @endauth

                </ul>


                {{-- RIGHT MENU --}}
                <ul class="navbar-nav ms-auto">

                    {{-- LOGIN / REGISTER --}}
                    @guest

                        @if (Route::has('login'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                Login
                            </a>
                        </li>
                        @endif


                        @if (Route::has('register'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">
                                Register
                            </a>
                        </li>
                        @endif


                    @else

                    {{-- USER DROPDOWN --}}
                    <li class="nav-item dropdown">

                        <a id="navbarDropdown"
                           class="nav-link dropdown-toggle"
                           href="#"
                           role="button"
                           data-bs-toggle="dropdown">

                            {{ Auth::user()->name }}
                        </a>


                        <div class="dropdown-menu dropdown-menu-end">

                            <a class="dropdown-item"
                               href="{{ route('logout') }}"
                               onclick="event.preventDefault();
                               document.getElementById('logout-form').submit();">

                                Logout
                            </a>


                            <form id="logout-form"
                                  action="{{ route('logout') }}"
                                  method="POST"
                                  class="d-none">

                                @csrf

                            </form>

                        </div>

                    </li>

                    @endguest

                </ul>

            </div>
        </div>
    </nav>


    {{-- CONTENT --}}
    <main class="py-4">
        @yield('content')
    </main>

</div>

@yield('js')

</body>
</html>
