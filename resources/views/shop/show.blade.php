@extends('components.layouts.page-layout')

@section('content')
    <div class="min-h-screen flex flex-col items-center justify-center bg-gray-100">
        <div class="max-w-lg text-center bg-white rounded-2xl shadow p-8">
            <img src="{{ $shop->logo ? asset('storage/' . $shop->logo) : '/images/default-logo.png' }}"
                alt="{{ $shop->name }}" class="w-24 h-24 mx-auto rounded-full mb-4">

            <h1 class="text-2xl font-bold text-gray-800">{{ $shop->name }}</h1>
            <p class="text-gray-600 mt-2">Welcome to {{ $shop->name }}’s online store.</p>

            <a href="{{ $shopLoginUrl }}"
                class="mt-6 inline-block bg-blue-600 text-white font-semibold px-6 py-2 rounded-lg hover:bg-blue-700">
                Login to Manage Shop
            </a>
        </div>
    </div>
@endsection
