<div class="d-flex min-vh-100 align-items-center justify-content-center p-3 bg-light">
    <div class="card w-100 border border-0 rounded-4 p-5 bg-body shadow" style="max-width: 42rem;">
        <div class="card-body p-4">
            <h1>Welcome back</h1>
            <p>Sign in to your account to continue.</p>
        </div>

        @if ($errors->has('email'))
            <div role="alert">
                {{ $errors->first('email') }}
            </div>
        @endif

        <form wire:submit.prevent="login" novalidate>
            <div>
                <label for="email">Email address</label>
                <input id="email" name="email" type="email" autocomplete="username" wire:model.blur="email"
                    aria-invalid="@error('email') true @enderror" />
                @error('email')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password">Password</label>
                <input id="password" name="password" type="password" autocomplete="current-password"
                    wire:model.blur="password" aria-invalid="@error('password') true @enderror" />
                @error('password')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label>
                    <input type="checkbox" wire:model="remember" />
                    Remember me
                </label>

                <a href="#">Forgot password?</a>
            </div>

            <button type="submit" wire:loading.attr="disabled" wire:target="login">
                <span wire:loading.remove wire:target="login">Sign in</span>
                <span wire:loading wire:target="login">Signing in...</span>
            </button>

            <p>
                Don't have an account?
                <a href="#">Get started</a>
            </p>
        </form>
        </div>
    </div>
</div>
