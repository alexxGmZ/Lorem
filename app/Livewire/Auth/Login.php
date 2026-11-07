<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class Login extends Component
{
    public string $email = '';

    public string $password = '';

    public bool $remember = false;

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ];
    }

    public function mount(): void
    {
        $this->email = old('email', '');
    }

    /**
     * Validate credentials, authenticate the user, and redirect based on role.
     *
     * Rate-limits login attempts per email + IP (5 attempts).
     * Clients are redirected to the client profile, others to home.
     * Regenerates the session to prevent fixation.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function login(): void
    {
        $this->validate();

        $throttleKey = strtolower($this->email) . '|' . request()->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            throw ValidationException::withMessages([
                'email' => __('Too many login attempts. Please try again in :seconds seconds.', [
                    'seconds' => RateLimiter::availableIn($throttleKey),
                ]),
            ]);
        }

        if (! Auth::attempt([
            'email' => $this->email,
            'password' => $this->password,
        ], $this->remember)) {
            RateLimiter::hit($throttleKey);

            $this->reset('password');

            throw ValidationException::withMessages([
                'email' => __('These credentials do not match our records.'),
            ]);
        }

        RateLimiter::clear($throttleKey);

        session()->regenerate();

        $user = Auth::user();

        if ($user->userRole?->role === 'Client') {
            $this->redirect(route('client.profile'), navigate: true);

            return;
        }

        $this->redirect(route('home'), navigate: true);
    }

    public function render()
    {
        return view('livewire.auth.login')
            ->title(__('Login'))
            ->layout('layouts.app');
    }
}
