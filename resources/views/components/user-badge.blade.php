@props(['user' => auth()->user()])

@if ($user)
    <flux:dropdown placement="top-start">
        <flux:avatar :src="$user->avatar_url ?: $user->profile_photo_url"
            :alt="$user->name"
            initials="{{ strtoupper(substr($user->name, 0, 2)) }}"
            class="size-10 cursor-pointer" />

        <flux:menu>
            <flux:menu.item icon="user" href="{{ route('settings.profile') }}">
                Profile
            </flux:menu.item>
            <flux:menu.item icon="cog-6-tooth" href="{{ route('settings.appearance') }}">
                Settings
            </flux:menu.item>
            <flux:menu.separator />
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <flux:menu.item icon="arrow-left-on-rectangle"
                    type="submit"
                    as="button"
                    class="text-red-600">
                    Logout
                </flux:menu.item>
            </form>
        </flux:menu>
    </flux:dropdown>
@else
    <a href="{{ route('login') }}" class="flex items-center gap-2 text-sm font-medium text-zinc-600 dark:text-zinc-300">
        <flux:icon name="arrow-right-on-rectangle" class="w-5 h-5" />
        Login
    </a>
@endif
