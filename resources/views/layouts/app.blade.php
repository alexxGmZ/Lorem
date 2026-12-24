<!DOCTYPE html>
<html x-data="{ dark: $persist(false).as('dark') }" :data-bs-theme="dark ? 'dark' : 'light'"
    lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? config('app.name') }}</title>

    <script>
        try {
            document.documentElement.dataset.bsTheme =
                JSON.parse(localStorage.getItem('dark') ?? 'false') ? 'dark' : 'light';
        } catch (error) {
            document.documentElement.dataset.bsTheme = 'light';
        }
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
</head>

<body class="bg-body-tertiary">
    <a href="#main-content" class="visually-hidden-focusable position-absolute top-0 start-0 p-2 bg-body">
        Skip to main content
    </a>

    @unless (request()->routeIs('login'))
        <nav class="navbar navbar-expand-lg bg-body-tertiary" aria-label="Main">
            <div class="container">
                <a class="navbar-brand fw-semibold" href="{{ route('home') }}">Lorem</a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
                    aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="mainNavbar">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        @auth
                            @if (auth()->user()?->userRole?->role !== 'Client')
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a>
                                </li>
                            @endif
                        @endauth
                    </ul>

                    <div class="d-flex align-items-center gap-2">
                        <div class="form-check form-switch mb-0">
                            <input x-model="dark" type="checkbox" role="switch" id="themeSwitch"
                                :aria-label="dark ? 'Switch to light mode' : 'Switch to dark mode'"
                                class="form-check-input">
                            <label for="themeSwitch" class="form-check-label">
                                <i x-show="!dark" x-cloak class="bi bi-sun" aria-hidden="true"></i>
                                <i x-show="dark" x-cloak class="bi bi-moon-stars-fill" aria-hidden="true"></i>
                            </label>
                        </div>

                        @auth
                            <span class="navbar-text">
                                <a href="{{ route('client.profile') }}" class="text-decoration-none">
                                    {{ auth()->user()->name }}
                                </a>
                            </span>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-outline-primary btn-sm">Logout</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-success btn-sm">Login</a>
                            <a href="#" class="btn btn-outline-success btn-sm">Register</a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>
    @endunless

    <main id="main-content" tabindex="-1" class="container-fluid">
        {{ $slot }}
    </main>

    <footer class="p-3">
        <h2 class="h6">Social Media:</h2>
        <ul class="list-unstyled ms-2">
            <li class="">
                <a href="https://www.facebook.com/" class="text-decoration-none">
                    <i class="bi bi-facebook text-primary me-2" aria-hidden="true"></i>
                    Lorem Ipsum
                </a>
            </li>
            <li>
                <a href="https://www.youtube.com/" class="text-decoration-none">
                    <i class="bi bi-youtube text-danger me-2" aria-hidden="true"></i>
                    LoremIpsum
                </a>
            </li>
            <li>
                <a href="https://github.com/alexxGmZ" class="text-decoration-none">
                    <i class="bi bi-github text-dark me-2" aria-hidden="true"></i>
                    alexxGmZ
                </a>
            </li>
        </ul>

        <p>
            &copy; 2026
        </p>
    </footer>

    @livewireScripts
    @flasher_render
</body>

</html>
