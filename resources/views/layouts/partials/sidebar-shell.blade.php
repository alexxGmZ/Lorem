<div class="container-fluid">
    <div class="d-flex flex-nowrap min-vh-100">
        <nav id="appSidebar" x-data="{ open: $persist(true).as('sidebarOpen') }" x-cloak
            :class="{ collapsed: !open }" aria-label="{{ $sidebarLabel }}"
            class="admin-sidebar my-3 bg-body shadow rounded rounded-4 d-flex flex-column z-3">
            <ul class="nav flex-column flex-nowrap flex-grow-1 p-3">
                <li class="nav-item">
                    <button @click="open = !open" :aria-expanded="open" type="button" aria-controls="appSidebar"
                        aria-label="Toggle sidebar" class="nav-link link-body-emphasis">
                        <i class="bi bi-list fs-4" aria-hidden="true"></i>
                    </button>
                </li>

                @include($sidebarNav)

                @auth
                    <li class="nav-item mt-auto pt-3 border-top">
                        <div class="dropdown dropup">
                            <button type="button" data-bs-toggle="dropdown" aria-expanded="false"
                                data-bs-popper-config='{"strategy":"fixed"}'
                                class="btn border-0 p-0 d-flex align-items-center ms-2 gap-2 w-100">
                                @if (auth()->user()->profile_pic)
                                    <img src="{{ asset('storage/' . auth()->user()->profile_pic) }}" alt=""
                                        width="38" height="38"
                                        class="rounded-circle object-fit-cover flex-shrink-0"/>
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
                                    <a href="{{ route('client.profile') }}" class="dropdown-item">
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

            @if ($showFooter ?? false)
                @include('layouts.partials.footer')
            @endif
        </main>
    </div>
</div>
