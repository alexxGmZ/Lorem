<li class="nav-item">
    <a @if (request()->routeIs('home')) aria-current="page" @endif href="{{ route('home') }}"
        class="nav-link link-body-emphasis d-flex align-items-center gap-2 link-opacity-50-hover">
        <i class="bi bi-house-dash-fill fs-4" aria-hidden="true"></i>
        <span class="sidebar-label">Home</span>
    </a>
</li>
<li class="nav-item">
    <a @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif href="{{ route('admin.dashboard') }}"
        class="nav-link link-body-emphasis d-flex align-items-center gap-2 link-opacity-50-hover">
        <i class="bi bi-bar-chart-line-fill text-warning fs-4" aria-hidden="true"></i>
        <span class="sidebar-label">Dashboard</span>
    </a>
</li>
<li class="nav-item">
    <a href="#" class="nav-link link-body-emphasis d-flex align-items-center gap-2 link-opacity-50-hover">
        <i class="bi bi-calendar3 text-secondary fs-4" aria-hidden="true"></i>
        <span class="sidebar-label">Reservations</span>
    </a>
</li>
<li class="nav-item">
    <a @if (request()->routeIs('admin.posts')) aria-current="page" @endif href="{{ route('admin.posts') }}"
        class="nav-link link-body-emphasis d-flex align-items-center gap-2 link-opacity-50-hover">
        <i class="bi bi-card-text text-secondary fs-4" aria-hidden="true"></i>
        <span class="sidebar-label">Posts</span>
    </a>
</li>
<li class="nav-item">
    <a @if (request()->routeIs('admin.client-accounts')) aria-current="page" @endif href="{{ route('admin.client-accounts') }}"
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
        <a @if (request()->routeIs('admin.staff-accounts')) aria-current="page" @endif href="{{ route('admin.staff-accounts') }}"
            class="nav-link link-body-emphasis d-flex align-items-center gap-2 link-opacity-50-hover">
            <i class="bi bi-person-fill-gear text-success fs-4" aria-hidden="true"></i>
            <span class="sidebar-label">Staff</span>
        </a>
    </li>
    <li class="nav-item">
        <a @if (request()->routeIs('admin.logs')) aria-current="page" @endif href="{{ route('admin.logs') }}"
            class="nav-link link-body-emphasis d-flex align-items-center gap-2 link-opacity-50-hover">
            <i class="bi bi-list-ul fs-4" aria-hidden="true"></i>
            <span class="sidebar-label">Logs</span>
        </a>
    </li>
@endif
