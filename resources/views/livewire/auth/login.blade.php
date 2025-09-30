<?php

namespace App\Livewire\Auth;

use App\Models\User;
use App\Helpers\AuthRedirect;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Socialite\Facades\Socialite;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    #[Validate('required|string|email')]
    public string $email = '';

    #[Validate('required|string')]
    public string $password = '';

    public bool $remember = false;

    /**
     * Email/password login
     */
    public function login(): void
    {
        $this->validate();
        $this->ensureIsNotRateLimited();

        if (!Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        RateLimiter::clear($this->throttleKey());
        Session::regenerate();

        $this->redirectIntended(route('/', absolute: false), navigate: true);
    }

    /**
     * Redirect to OAuth providers
     */
    public function redirectToGoogle()
    {
        return $this->redirectToProvider('google');
    }
    public function redirectToFacebook()
    {
        return $this->redirectToProvider('facebook');
    }

    protected function redirectToProvider(string $provider)
    {
        return redirect()->away(Socialite::driver($provider)->redirect()->getTargetUrl());
    }

    /**
     * Handle callback for Google/Facebook login
     */
    public function mount()
    {
        if (request()->routeIs('auth.google.callback')) {
            $this->handleProviderCallback('google');
        }

        if (request()->routeIs('auth.facebook.callback')) {
            $this->handleProviderCallback('facebook');
        }
    }

    // protected function handleProviderCallback(string $provider): void
    // {
    //     $socialUser = Socialite::driver($provider)->user();

    //     $user = User::firstOrCreate(
    //         ['email' => $socialUser->getEmail()],
    //         [
    //             'name' => $socialUser->getName() ?? $socialUser->getNickname(),
    //             'password' => Hash::make(Str::random(16)),
    //             'role' => User::ROLE_CUSTOMER,
    //             'email_verified_at' => now(),
    //             'profile_photo' => $socialUser->getAvatar(),
    //         ],
    //     );

    //     // Auth::login($user);
    //     // $this->redirectRoute('dashboard', navigate: true);
    //     Auth::login($user);

    //     $this->redirectIntended(AuthRedirect::for($user), navigate: true);
    // }

    protected function handleProviderCallback(string $provider): void
    {
        $socialUser = Socialite::driver($provider)->user();

        $user = User::firstOrCreate(
            ['email' => $socialUser->getEmail()],
            [
                'name' => $socialUser->getName() ?? $socialUser->getNickname(),
                'password' => Hash::make(Str::random(16)),
                'role' => User::ROLE_CUSTOMER,
                'email_verified_at' => now(),
                'profile_photo' => $socialUser->getAvatar(),
            ],
        );

        Auth::login($user);

        $this->redirect(AuthRedirect::for($user), navigate: true);
    //     Auth::login($user);

    //    redirect('/');
    }

    protected function ensureIsNotRateLimited(): void
    {
        if (!RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout(request()));
        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => __('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    protected function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->email) . '|' . request()->ip());
    }
};
?>


<div class="flex flex-col gap-6">
    <x-auth-header :title="'Log in to your account'" :description="'Enter your credentials or continue with a provider'" />

    <form wire:submit="login" class="flex flex-col gap-6">
        <flux:input wire:model="email" :label="__('Email address')" type="email" required autofocus
            autocomplete="email" />
        <flux:input wire:model="password" :label="__('Password')" type="password" required autocomplete="current-password"
            viewable />
        <div class="flex items-center justify-between">
            <flux:checkbox wire:model="remember" :label="__('Remember me')" />
            <a href="{{ route('password.request') }}"
                class="text-xs text-gray-500 hover:underline">{{ __('Forgot password?') }}</a>
        </div>

        <flux:button variant="primary" type="submit" class="w-full">{{ __('Log in') }}</flux:button>
    </form>

    <div class="relative flex items-center justify-center my-2">
        <div class="absolute inset-0 flex items-center">
            <span class="w-full border-t border-gray-300"></span>
        </div>
        <div class="relative flex justify-center text-xs uppercase">
            <span class="bg-white px-2 text-gray-500">{{ __('Or continue with') }}</span>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <flux:button wire:click="redirectToGoogle" variant="primary"
            class="w-full flex items-center justify-center gap-2 bg-yellow-400 text-white hover:bg-yellow-600">
            <x-icons.google class="w-5 h-5" />
            <span>{{ __('Google') }}</span>
        </flux:button>

        <flux:button wire:click="redirectToFacebook" variant="primary"
            class="w-full flex items-center justify-center gap-2 bg-blue-600 text-white hover:bg-blue-700">
            <x-icons.facebook class="w-5 h-5" />
            <span>{{ __('Facebook') }}</span>
        </flux:button>
    </div>

    <div class="flex justify-center text-sm mt-4">
        <p class="text-gray-500">{{ __("Don't have an account?") }}</p>
        <a href="{{ route('register') }}"
            class="font-semibold text-blue-600 hover:underline ml-1">{{ __('Register') }}</a>
    </div>
</div>
