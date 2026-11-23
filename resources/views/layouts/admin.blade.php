<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
</head>

<body class="bg-light">
    <div class="container-fluid">
        <div class="d-flex flex-nowrap min-vh-100">
            <div class="admin-sidebar my-3 bg-white shadow rounded rounded-4" id="adminSidebar">
                <div style="width: 16rem;">
                    <ul class="nav flex-column p-3 fs-5">
                        <li class="nav-item">
                            <button class="nav-link link-dark" type="button" id="sidebarToggle" aria-expanded="true"
                                aria-controls="adminSidebar" aria-label="Toggle sidebar">
                                <i class="bi bi-list"></i>
                            </button>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link link-dark" aria-current="page" href="{{ route('home') }}">
                                <i class="bi bi-house-dash-fill me-2"></i>
                                <span class="sidebar-label">Homepage</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link link-dark" aria-current="page" href="{{ route('admin.dashboard') }}">
                                <i class="bi bi-speedometer2 me-2"></i>
                                <span class="sidebar-label">Dashboard</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <main class="flex-grow-1 p-4" style="min-width: 0;">
                <div class="d-flex align-items-center justify-content-end gap-3 mb-4">
                    @auth
                        <span>{{ auth()->user()->name }}</span>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-primary btn-sm">Logout</button>
                        </form>
                    @endauth
                </div>

                {{ $slot }}
            </main>
        </div>
    </div>

    <script>
        document.getElementById('sidebarToggle').addEventListener('click', (event) => {
            const sidebar = document.getElementById('adminSidebar');
            sidebar.classList.toggle('collapsed');
            event.currentTarget.setAttribute('aria-expanded', !sidebar.classList.contains('collapsed'));
        });
    </script>

    @livewireScripts
</body>

</html>
