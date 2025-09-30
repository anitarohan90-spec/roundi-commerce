@extends('components.layouts.page-layout')
@section('content')
    <section class="bg-gray-50 flex items-center justify-center min-h-screen">
        <div class="w-full max-w-sm p-6 bg-white rounded-xl shadow">
            <h1 class="mb-6 text-xl font-bold text-center">Shop Owner Login</h1>

            @if ($errors->any())
                <div class="mb-4 text-red-600">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('shop.login') }}">
                @csrf
                <div class="mb-4">
                    <label>Email</label>
                    <input type="email" name="email" class="w-full border rounded px-3 py-2" required>
                </div>
                <div class="mb-4">
                    <label>Password</label>
                    <input type="password" name="password" class="w-full border rounded px-3 py-2" required>
                </div>
                <button type="submit" class="w-full rounded-lg bg-green-600 text-white py-2 ">
                    Login
                </button>
            </form>
        </div>
    </section>
@endsection
