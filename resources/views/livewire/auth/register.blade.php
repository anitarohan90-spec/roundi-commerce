<?php

namespace App\Livewire\Auth;

use App\Helpers\AuthRedirect;
use App\Models\User;
use App\Models\Driver;
use App\Models\Customer;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Laravel\Socialite\Facades\Socialite;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    // Common fields
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public string $role = '';

    // Driver-specific fields
    public string $license_number = '';
    public string $vehicle_type = '';
    public string $vehicle_plate = '';

    // Modal visibility state
    public bool $showDriverModal = false;

    /**
     * Open the modal to collect driver-specific details.
     * It sets the role and validates common fields first.
     */
    public function openDriverModal(): void
    {
        // First, validate the common fields before showing the modal
        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        // If common fields are valid, set role and show the modal
        $this->role = 'driver';
        $this->showDriverModal = true;
    }

    /**
     * Close the driver details modal and reset the role.
     */
    public function closeModal(): void
    {
        $this->showDriverModal = false;
        $this->role = ''; // Reset role if registration is cancelled
    }

    public function register(): void
    {
        if (empty($this->role)) {
            $this->role = 'customer';
        }

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:customer,driver'],

            'license_number' => ['required_if:role,driver', 'string', 'max:255', 'unique:drivers'],
            'vehicle_type' => ['required_if:role,driver', 'string', 'max:255'],
            'vehicle_plate' => ['required_if:role,driver', 'string', 'max:255'],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        event(new Registered(($user = User::create($validated))));

        if ($this->role === 'driver') {
            Driver::create([
                'user_id' => $user->id,
                'license_number' => $this->license_number,
                'vehicle_type' => $this->vehicle_type,
                'vehicle_plate' => $this->vehicle_plate,
                'address' => null,
                'is_available' => true,
                'collection_point_id' => null,
                'latitude' => null,
                'longitude' => null,
                'is_online' => true,
            ]);
        }

        if ($this->role === 'customer') {
            Customer::create([
                'user_id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => null, // extend later
                'city' => null,
                'address' => null,
            ]);
        }

        Auth::login($user);

        $this->redirectIntended(AuthRedirect::for($user), navigate: true);

        //     Auth::login($user);

        //    redirect('/');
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
     * Handle callback for Google/Facebook register
     */
    public function mount()
    {
        if (request()->routeIs('auth.google.callback.register')) {
            $this->handleProviderCallback('google');
        }

        if (request()->routeIs('auth.facebook.callback.register')) {
            $this->handleProviderCallback('facebook');
        }
    }

    protected function handleProviderCallback(string $provider): void
    {
        $socialUser = Socialite::driver($provider)->user();

        $user = User::firstOrCreate(
            ['email' => $socialUser->getEmail()],
            [
                'name' => $socialUser->getName() ?? $socialUser->getNickname(),
                'password' => Hash::make(Str::random(16)),
                'role' => User::ROLE_CUSTOMER, // default social role
                'email_verified_at' => now(),
                'profile_photo' => $socialUser->getAvatar(),
            ],
        );

        // 🔹 Ensure a Customer profile exists for new social users
        if ($user->role === User::ROLE_CUSTOMER && !$user->customer) {
            Customer::create([
                'user_id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => null,
                'city' => null,
                'address' => null,
            ]);
        }

        Auth::login($user);

        $this->redirect(AuthRedirect::for($user), navigate: true);
    }
};
?>
<div class="flex flex-col gap-6">
    {{-- Authentication Header --}}
    <x-auth-header :title="__('Create an account')" :description="__('Sign up with email or a provider')" />

    {{-- Main Registration Form --}}
    <form wire:submit="register" class="flex flex-col gap-6">
        {{-- Common Fields --}}
        <flux:input wire:model="name" :label="__('Name')" type="text" required autofocus autocomplete="name" />
        @error('name')
            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
        @enderror

        <flux:input wire:model="email" :label="__('Email address')" type="email" required autocomplete="email" />
        @error('email')
            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
        @enderror

        <flux:input wire:model="password" :label="__('Password')" type="password" required autocomplete="new-password"
            viewable />
        @error('password')
            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
        @enderror

        <flux:input wire:model="password_confirmation" :label="__('Confirm password')" type="password" required
            autocomplete="new-password" viewable />

        {{-- Action Buttons --}}
        <div class="flex flex-col sm:flex-row gap-4 mt-2">
            <flux:button type="submit" variant="primary" class="w-full">
                {{ __('Register as Customer') }}
            </flux:button>

            <flux:button wire:click="openDriverModal" type="button" variant="primary" class="w-full">
                {{ __('Register as Driver') }}
            </flux:button>
        </div>
    </form>

    {{-- Driver Details Modal --}}
    @if ($showDriverModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50" x-data="{ show: @entangle('showDriverModal') }"
            x-show="show" x-transition>
            <div class="bg-blue-400 rounded-lg shadow-xl p-6 w-full max-w-md mx-4" @click.away="show = false">
                <h2 class="text-xl font-bold mb-4 text-gray-800">{{ __('Driver Details') }}</h2>
                <p class="text-gray-600 mb-6">{{ __('Please provide your license and vehicle information.') }}</p>

                <form wire:submit="register" class="flex flex-col gap-4 bg-blue-300">
                    <flux:input wire:model="license_number" :label="__('License Number')" type="text" required />
                    @error('license_number')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror

                    <flux:input wire:model="vehicle_type" :label="__('Vehicle Type')" type="text"
                        placeholder="e.g., Sedan, SUV, Truck" required />
                    @error('vehicle_type')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror

                    <flux:input wire:model="vehicle_plate" :label="__('Vehicle Plate')" type="text" required />
                    @error('vehicle_plate')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror

                    <div class="flex justify-end gap-4 mt-6">
                        <flux:button wire:click="closeModal" type="button" variant="danger">
                            {{ __('Cancel') }}
                        </flux:button>
                        <flux:button type="submit" variant="primary">
                            {{ __('Complete Registration') }}
                        </flux:button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Social Login Separator --}}
    <div class="relative flex items-center justify-center my-2">
        <div class="absolute inset-0 flex items-center">
            <span class="w-full border-t border-gray-300"></span>
        </div>
        <div class="relative flex justify-center text-xs uppercase">
            <span class="bg-white px-2 text-gray-500">{{ __('Or continue with') }}</span>
        </div>
    </div>

    {{-- Social Login Buttons --}}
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

    {{-- Existing Account Link --}}
    <div class="flex justify-center text-sm mt-4">
        <p class="text-gray-500">{{ __('Already have an account?') }}</p>
        <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:underline ml-1">
            {{ __('Log in') }}
        </a>
    </div>
</div>
