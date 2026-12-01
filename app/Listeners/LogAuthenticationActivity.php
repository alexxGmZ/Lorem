<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class LogAuthenticationActivity
{
    /**
     * Create the listener.
     */
    public function __construct(private readonly Request $request) {}

    /**
     * Record a successful login.
     */
    public function handleLogin(Login $event): void
    {
        activity('auth')
            ->causedBy($this->resolveCauser($event->user))
            ->event('login')
            ->withProperties([
                'guard' => $event->guard,
                'remember' => $event->remember,
                'ip' => $this->request->ip(),
                'user_agent' => $this->request->userAgent(),
            ])
            ->log('Logged in');
    }

    /**
     * Record a failed login attempt without storing the submitted password.
     */
    public function handleFailed(Failed $event): void
    {
        activity('auth')
            ->event('failed_login')
            ->withProperties([
                'guard' => $event->guard,
                'email' => $event->credentials['email'] ?? null,
                'ip' => $this->request->ip(),
                'user_agent' => $this->request->userAgent(),
            ])
            ->log('Failed login attempt');
    }

    /**
     * Record a logout.
     */
    public function handleLogout(Logout $event): void
    {
        activity('auth')
            ->causedBy($this->resolveCauser($event->user))
            ->event('logout')
            ->withProperties([
                'guard' => $event->guard,
                'ip' => $this->request->ip(),
                'user_agent' => $this->request->userAgent(),
            ])
            ->log('Logged out');
    }

    /**
     * Narrow the auth contract to the Eloquent model expected by the activity logger.
     */
    private function resolveCauser(?Authenticatable $user): ?Model
    {
        return $user instanceof Model ? $user : null;
    }
}
