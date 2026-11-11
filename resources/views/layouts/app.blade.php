<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
</head>

<body>
    @unless (request()->routeIs('login'))
        <header>
            <div class="">
                <a href="{{ route('home') }}">
                    Lorem
                </a>

                @auth
                    <span>{{ auth()->user()->name }}</span>

                    <br>

                    <a href="{{ route('admin.dashboard') }}">
                        <button type="button">Dashboard</button>
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">Logout</button>
                    </form>
                @endauth

                @guest
                    <header>
                        <a href="{{ route('login') }}">
                            <button type="button">Login</button>
                        </a>

                        <a href="#">
                            <button type="button">Register</button>
                        </a>
                    </header>
                @endguest
            </div>
        </header>
    @endunless

    {{ $slot }}

    @livewireScripts
</body>

</html>
