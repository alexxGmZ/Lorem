@extends('layouts.base')

@section('body')
    @auth
        @include('layouts.partials.sidebar-shell', [
            'sidebarNav'   => 'layouts.partials.client-nav',
            'sidebarLabel' => 'Client navigation',
            'showFooter'   => true,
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
