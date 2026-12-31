<?php

namespace VentureDrake\LaravelCrm\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Mary\Traits\Toast;

#[Layout('laravel-crm::layouts.auth')]
class Login extends Component
{
    use Toast;

    public string $email = '';

    public string $password = '';

    public bool $remember = false;

    protected function rules()
    {
        return [
            'email' => 'required|email',
            'password' => 'required|string',
        ];
    }

    public function login()
    {
        $this->validate();

        $throttleKey = Str::transliterate(Str::lower($this->email).'|'.request()->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            $this->addError('email', trans('auth.throttle', ['seconds' => $seconds]));

            return;
        }

        if (! Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            RateLimiter::hit($throttleKey);

            $this->addError('email', trans('auth.failed'));

            return;
        }

        RateLimiter::clear($throttleKey);

        session()->regenerate();

        // Les clients vont dans leur espace, l'équipe sur le tableau de bord.
        $this->redirect(route(auth()->user()->crm_access ? 'laravel-crm.dashboard' : 'studio.space'));
    }

    public function render()
    {
        return view('laravel-crm::livewire.auth.login');
    }
}
