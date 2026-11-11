<div class="d-flex min-vh-100 align-items-center justify-content-center bg-light p-3">
    <main class="card w-100 border-0 rounded-4 shadow bg-body" style="max-width: 26rem;">
        <div class="card-body p-4 p-sm-5">
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary-subtle text-primary-emphasis fw-bold fs-4 mb-3"
                    style="width: 3.5rem; height: 3.5rem;">
                    {{ mb_substr(config('app.name'), 0, 1) }}
                </div>

                <h1 class="h3 mb-1">Welcome back</h1>
                <p class="text-body-secondary mb-0">Sign in to your account to continue.</p>
            </div>

            <form wire:submit.prevent="login" novalidate>
                <div class="mb-3">
                    <label for="email" class="form-label">Email address</label>

                    <input id="email" name="email" type="email" class="form-control @error('email') is-invalid @enderror"
                        autocomplete="username" wire:model.blur="email"
                        @error('email') aria-invalid="true" aria-describedby="email-error" @enderror />

                    @error('email')
                        <div class="invalid-feedback" id="email-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>

                    <input id="password" name="password" type="password"
                        class="form-control @error('password') is-invalid @enderror"
                        autocomplete="current-password" wire:model.blur="password"
                        @error('password') aria-invalid="true" aria-describedby="password-error" @enderror />

                    @error('password')
                        <div class="invalid-feedback" id="password-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between align-items-center flex-column flex-sm-row gap-2 mb-4">
                    <div class="form-check mb-0">
                        <input type="checkbox" id="remember" class="form-check-input" wire:model="remember" />
                        <label class="form-check-label" for="remember">Remember me</label>
                    </div>

                    <a href="#" class="small">Forgot password?</a>
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-100" wire:loading.attr="disabled"
                    wire:target="login">
                    <span wire:loading.remove wire:target="login">Sign in</span>

                    <span wire:loading.inline-flex wire:target="login" class="align-items-center gap-2">
                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                        Signing in...
                    </span>
                </button>
            </form>

            <p class="text-center text-body-secondary mt-4 mb-0">
                Don't have an account?
                <a href="#">Get started</a>
            </p>
        </div>
    </main>
</div>
