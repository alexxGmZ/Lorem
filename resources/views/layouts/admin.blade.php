@extends('layouts.base')

@section('body')
    @include('layouts.partials.sidebar-shell', [
        'sidebarNav'   => 'layouts.partials.admin-nav',
        'sidebarLabel' => 'Admin navigation',
        'showFooter'   => false,
    ])
@endsection
