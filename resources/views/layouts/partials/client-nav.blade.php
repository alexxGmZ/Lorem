<li class="nav-item">
    <a @if (request()->routeIs('home')) aria-current="page" @endif href="{{ route('home') }}"
        class="nav-link link-body-emphasis d-flex align-items-center gap-2 link-opacity-50-hover">
        <i class="bi bi-house-dash-fill fs-4" aria-hidden="true"></i>
        <span class="sidebar-label">Home</span>
    </a>
</li>
<li class="nav-item">
    <a @if (request()->routeIs('client.profile')) aria-current="page" @endif href="{{ route('client.profile') }}"
        class="nav-link link-body-emphasis d-flex align-items-center gap-2 link-opacity-50-hover">
        <i class="bi bi-person-circle text-primary fs-4" aria-hidden="true"></i>
        <span class="sidebar-label">Profile</span>
    </a>
</li>
