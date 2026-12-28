<!DOCTYPE html>
<html x-data="{ dark: $persist(false).as('dark') }" :data-bs-theme="dark ? 'dark' : 'light'"
    lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? config('app.name') }}</title>

    <script>
        (() => {
            const applyTheme = () => {
                try {
                    document.documentElement.dataset.bsTheme =
                        JSON.parse(localStorage.getItem('dark') ?? 'false') ? 'dark' : 'light';
                } catch (error) {
                    document.documentElement.dataset.bsTheme = 'light';
                }
            };

            applyTheme();
            document.addEventListener('livewire:navigated', applyTheme);
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
</head>

<body class="bg-body-tertiary">
    <a href="#main-content" class="visually-hidden-focusable position-absolute top-0 start-0 p-2 bg-body">
        Skip to main content
    </a>

    @yield('body')

    @livewireScripts
    @flasher_render
</body>

</html>
