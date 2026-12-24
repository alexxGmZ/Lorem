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

    <div class="container-fluid">
        <div class="d-flex flex-nowrap min-vh-100">
            <nav id="adminSidebar" x-data="{ open: $persist(true).as('adminSidebarOpen') }" x-cloak :class="{ collapsed: !open }"
                aria-label="Admin navigation"
                class="admin-sidebar my-3 bg-body shadow rounded rounded-4 d-flex flex-column z-3">
                <ul class="nav flex-column flex-nowrap flex-grow-1 p-3">
                    <li class="nav-item">
                        <button @click="open = !open" :aria-expanded="open" type="button" aria-controls="adminSidebar"
                            aria-label="Toggle sidebar" class="nav-link link-body-emphasis">
                            <i class="bi bi-list fs-4" aria-hidden="true"></i>
                        </button>
                    </li>
                    <li class="nav-item">
                        <a @if (request()->routeIs('home')) aria-current="page" @endif href="{{ route('home') }}"
                            class="nav-link link-body-emphasis d-flex align-items-center gap-2 link-opacity-50-hover">
                            <i class="bi bi-house-dash-fill fs-4" aria-hidden="true"></i>
                            <span class="sidebar-label">Home</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif
                            href="{{ route('admin.dashboard') }}"
                            class="nav-link link-body-emphasis d-flex align-items-center gap-2 link-opacity-50-hover">
                            <i class="bi bi-bar-chart-line-fill text-warning fs-4" aria-hidden="true"></i>
                            <span class="sidebar-label">Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#"
                            class="nav-link link-body-emphasis d-flex align-items-center gap-2 link-opacity-50-hover">
                            <i class="bi bi-calendar3 text-secondary fs-4" aria-hidden="true"></i>
                            <span class="sidebar-label">Reservations</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a @if (request()->routeIs('admin.posts')) aria-current="page" @endif
                            href="{{ route('admin.posts') }}"
                            class="nav-link link-body-emphasis d-flex align-items-center gap-2 link-opacity-50-hover">
                            <i class="bi bi-card-text text-secondary fs-4" aria-hidden="true"></i>
                            <span class="sidebar-label">Posts</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a @if (request()->routeIs('admin.client-accounts')) aria-current="page" @endif
                            href="{{ route('admin.client-accounts') }}"
                            class="nav-link link-body-emphasis d-flex align-items-center gap-2 link-opacity-50-hover">
                            <i class="bi bi-person-fill-check text-primary fs-4" aria-hidden="true"></i>
                            <span class="sidebar-label">Clients</span>
                        </a>
                    </li>
                    @if (auth()->user()?->userRole?->role === 'Admin')
                        <li>
                            <hr>
                        </li>
                        <li class="nav-item">
                            <a @if (request()->routeIs('admin.staff-accounts')) aria-current="page" @endif
                                href="{{ route('admin.staff-accounts') }}"
                                class="nav-link link-body-emphasis d-flex align-items-center gap-2 link-opacity-50-hover">
                                <i class="bi bi-person-fill-gear text-success fs-4" aria-hidden="true"></i>
                                <span class="sidebar-label">Staff</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a @if (request()->routeIs('admin.logs')) aria-current="page" @endif
                                href="{{ route('admin.logs') }}"
                                class="nav-link link-body-emphasis d-flex align-items-center gap-2 link-opacity-50-hover">
                                <i class="bi bi-list-ul fs-4" aria-hidden="true"></i>
                                <span class="sidebar-label">Logs</span>
                            </a>
                        </li>
                    @endif

                    @auth
                        <li class="nav-item mt-auto pt-3 border-top">
                            <div class="dropdown dropup">
                                <button type="button" data-bs-toggle="dropdown" aria-expanded="false"
                                    data-bs-popper-config='{"strategy":"fixed"}'
                                    class="btn border-0 p-0 d-flex align-items-center ms-2 gap-2 w-100">
                                    @if (auth()->user()->profile_pic)
                                        <img src="{{ asset('storage/' . auth()->user()->profile_pic) }}" alt=""
                                            width="38" height="38"
                                            class="rounded-circle object-fit-cover flex-shrink-0">
                                    @else
                                        <i class="bi bi-person-circle flex-shrink-0" aria-hidden="true"
                                            style="font-size: 38px; line-height: 1;"></i>
                                    @endif
                                    <span title="{{ auth()->user()->name }}" class="sidebar-label text-truncate">
                                        {{ auth()->user()->name }}
                                    </span>
                                </button>
                                <ul class="dropdown-menu shadow-sm">
                                    <li>
                                        <a href="#" class="dropdown-item">
                                            <i class="bi bi-person me-2" aria-hidden="true"></i>Profile
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#" class="dropdown-item">
                                            <i class="bi bi-gear me-2" aria-hidden="true"></i>Settings
                                        </a>
                                    </li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li>
                                        <button type="button" @click="dark = !dark" class="dropdown-item">
                                            <i x-show="dark" x-cloak class="bi bi-sun me-2" aria-hidden="true"></i>
                                            <i x-show="!dark" x-cloak class="bi bi-moon-stars-fill me-2"
                                                aria-hidden="true"></i>
                                            <span x-text="dark ? 'Light mode' : 'Dark mode'"></span>
                                        </button>
                                    </li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item">
                                                <i class="bi bi-box-arrow-right me-2" aria-hidden="true"></i>Logout
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endauth
                </ul>
            </nav>

            <main id="main-content" tabindex="-1" style="min-width: 0;" class="flex-grow-1 p-3">
                <div>
                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>

    @livewireScripts
    @flasher_render
</body>

</html>
