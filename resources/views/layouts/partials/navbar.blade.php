<nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top" aria-label="Main">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="{{ route('home') }}">Lorem</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
            aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <div class="d-flex align-items-center gap-2 ms-auto">
                <div class="form-check form-switch mb-0">
                    <input x-model="dark" type="checkbox" role="switch" id="themeSwitch"
                        :aria-label="dark ? 'Switch to light mode' : 'Switch to dark mode'" class="form-check-input">
                    <label for="themeSwitch" class="form-check-label">
                        <i x-show="!dark" x-cloak class="bi bi-sun" aria-hidden="true"></i>
                        <i x-show="dark" x-cloak class="bi bi-moon-stars-fill" aria-hidden="true"></i>
                    </label>
                </div>

                <a href="{{ route('login') }}" class="btn btn-success btn-sm">Login</a>
                <a href="#" class="btn btn-outline-success btn-sm">Register</a>
            </div>
        </div>
    </div>
</nav>
