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
            <div id="adminSidebar" x-data="{ open: $persist(true).as('adminSidebarOpen') }" x-cloak :class="{ collapsed: !open }"
                class="admin-sidebar my-3 bg-white shadow rounded rounded-4">
                <div style="width: 16rem;">
                    <ul class="nav flex-column p-3">
                        <li class="nav-item">
                            <button @click="open = !open" :aria-expanded="open" type="button"
                                aria-controls="adminSidebar" aria-label="Toggle sidebar" class="nav-link link-dark">
                                <i class="bi bi-list fs-4"></i>
                            </button>
                        </li>
                        <li class="nav-item">
                            <a aria-current="page" href="{{ route('home') }}"
                                class="nav-link link-dark link-opacity-50-hover">
                                <i class="bi bi-house-dash-fill me-2 fs-4"></i>
                                <span class="sidebar-label">Home</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a aria-current="page" href="{{ route('admin.dashboard') }}"
                                class="nav-link link-dark link-opacity-50-hover">
                                <i class="bi bi-bar-chart-line-fill me-2 text-warning fs-4"></i>
                                <span class="sidebar-label">Dashboard</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a aria-current="page" href="#"
                                class="nav-link link-dark link-opacity-50-hover">
                                <i class="bi bi-calendar3 me-2 text-secondary fs-4"></i>
                                <span class="sidebar-label">Reservations</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a aria-current="page" href="{{ route('admin.client-accounts')}}"
                                class="nav-link link-dark link-opacity-50-hover">
                                <i class="bi bi-person-fill-check me-2 text-primary fs-4"></i>
                                <span class="sidebar-label">Clients</span>
                            </a>
                        </li>
                        @if (auth()->user()?->userRole?->role === 'Admin')
                            <li class="nav-item">
                                <a aria-current="page" href="{{ route('admin.staff-accounts')}}"
                                    class="nav-link link-dark link-opacity-50-hover">
                                    <i class="bi bi-person-fill-gear me-2 text-success fs-4"></i>
                                    <span class="sidebar-label">Staff</span>
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>

            <main style="min-width: 0;" class="flex-grow-1 p-4">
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

    @livewireScripts
    @flasher_render
</body>

</html>
