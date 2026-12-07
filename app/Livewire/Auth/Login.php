<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class Login extends Component
{
    // Login form fields.
    public string $email = '';
    public string $password = '';
    public bool $remember = false;

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'email'    => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ];
    }

    public function mount(): void
    {
        $this->email = old('email', '');
    }

    public function render()
    {
        return view('livewire.auth.login')
            ->title(__('Login'))
            ->layout('layouts.app');
    }

    /**
     * Validate credentials, authenticate the user, and redirect based on role.
     *
     * Rate-limits login attempts per email + IP (5 attempts, 10-minute lockout).
     * Blocked accounts cannot authenticate and receive the generic
     * credentials error.
     * Clients are redirected to the client profile, Admin/Staff to the
     * admin dashboard, everyone else to home.
     * Regenerates the session to prevent fixation.
     *
     * @throws ValidationException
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
            'email'    => $this->email,
            'password' => $this->password,
            'blocked'  => false,
        ], $this->remember)) {
            RateLimiter::hit($throttleKey, 10 * 60);

            $this->reset('password');

            throw ValidationException::withMessages([
                'email' => __('These credentials do not match our records.'),
            ]);
        }

        RateLimiter::clear($throttleKey);

        session()->regenerate();

        $user = Auth::user();
        $role = $user->userRole?->role;

        if ($role === 'Client') {
            $this->redirect(route('client.profile'), navigate: true);

            return;
        }

        if (in_array($role, ['Admin', 'Staff'], true)) {
            $this->redirect(route('admin.dashboard'), navigate: true);

            return;
        }

        $this->redirect(route('home'), navigate: true);
    }
}
