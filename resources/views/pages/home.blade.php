@extends('components.layouts.page-layout')

@section('content')
    {{-- This logic decides whether to load a generic or a specific shop homepage --}}
    @isset($shop)
        {{-- For /shop/{slug} routes, the controller provides $shop. --}}
        {{-- The colon ':' is crucial - it passes the variable, not a string. --}}
        <livewire:home-page :shop="$shop" />
    {{-- @else --}}
        {{-- For the main '/' route, no $shop is passed. --}}
        {{-- <livewire:home-page /> --}}
    @endisset

    {{-- These components likely need the shop context as well --}}
    {{-- <livewire:hybrid-cart :shop="$shop ?? null" />
    <livewire:site-footer :shop="$shop ?? null" /> --}}
@endsection
