@extends('layouts.base')

@section('body')
    @auth
        @php
            $adminSidebar = in_array(auth()->user()?->userRole?->role, ['Admin', 'Staff'], true);
        @endphp

        @include('layouts.partials.sidebar-shell', [
            'sidebarNav'   => $adminSidebar ? 'layouts.partials.admin-nav' : 'layouts.partials.client-nav',
            'sidebarLabel' => $adminSidebar ? 'Admin navigation' : 'Client navigation',
            'showFooter'   => false,
        ])
    @else
        @unless (request()->routeIs('login'))
            @include('layouts.partials.navbar')
        @endunless

        <main id="main-content" tabindex="-1" class="container-fluid">
            {{ $slot }}
        </main>

        @include('layouts.partials.footer')
    @endauth
@endsection
