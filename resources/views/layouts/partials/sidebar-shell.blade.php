<nav class="navbar bg-body-tertiary sticky-top d-md-none" aria-label="Mobile navigation">
    <div class="container-fluid justify-content-start gap-2">
        <button type="button" data-bs-toggle="offcanvas" data-bs-target="#appMobileSidebar"
            aria-controls="appMobileSidebar" aria-label="Open navigation" class="btn btn-outline-secondary">
            <i class="bi bi-list fs-4" aria-hidden="true"></i>
        </button>
        <a class="navbar-brand fw-semibold" href="{{ route('home') }}">Lorem</a>
    </div>
</nav>

<div class="container-fluid">
    <div class="d-flex flex-nowrap min-vh-100">
        <nav id="appSidebar" x-data="{ open: $persist(true).as('sidebarOpen') }" x-cloak :class="{ collapsed: !open }"
            aria-label="{{ $sidebarLabel }}"
            class="admin-sidebar my-3 bg-body shadow rounded rounded-4 d-none d-md-flex flex-column z-3">
            @include('layouts.partials.sidebar-nav', [
                'sidebarNav' => $sidebarNav,
                'showCollapseToggle' => true,
            ])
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

<div id="appMobileSidebar" tabindex="-1" aria-label="{{ $sidebarLabel }}"
    class="offcanvas offcanvas-start app-mobile-sidebar d-md-none">
    <div class="offcanvas-header">
        <button type="button" data-bs-dismiss="offcanvas" data-bs-target="#appMobileSidebar" aria-label="Close sidebar"
            class="btn-close"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column p-0">
        @include('layouts.partials.sidebar-nav', [
            'sidebarNav' => $sidebarNav,
            'showCollapseToggle' => false,
        ])
    </div>
</div>
