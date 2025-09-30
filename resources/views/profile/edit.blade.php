<x-layouts.app>
    <div class="max-w-2xl mx-auto p-6">
        @if(session('success'))
            <div class="mb-4 px-4 py-2 rounded bg-emerald-50 text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        <h1 class="text-xl font-semibold mb-4">Profile</h1>

        <div class="flex items-center gap-4 mb-6">
            @php $user = auth()->user(); @endphp

            @if($user->avatar_url)
                <img src="{{ $user->avatar_url }}" class="w-16 h-16 rounded-full object-cover" alt="Avatar">
            @elseif($user->profile_photo)
                <img src="{{ asset('storage/' . $user->profile_photo) }}" class="w-16 h-16 rounded-full object-cover" alt="Avatar">
            @else
                <div class="w-16 h-16 flex items-center justify-center rounded-full text-white text-xl font-semibold {{ $user->avatarColor() }}">
                    {{ $user->initials() }}
                </div>
            @endif

            <div>
                <div class="font-semibold">{{ $user->name }}</div>
                <div class="text-sm text-gray-500">{{ $user->email }}</div>
            </div>
        </div>

        <form action="{{ route('profile.avatar.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700">Upload new avatar</label>
                <input type="file" name="avatar" accept="image/*" class="mt-1 block w-full" />
                @error('avatar')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="px-4 py-2 rounded bg-indigo-600 text-white hover:bg-indigo-700">
                Save
            </button>
        </form>
    </div>
</x-layouts.app>
