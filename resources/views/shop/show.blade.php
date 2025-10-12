{{-- This is the entire file. It ONLY extends the layout. --}}
@extends('components.layouts.page-layout')

@section('title', $shop->name)

@section('meta')
    <meta name="description" content="{{ $shop->description ?? 'Shop the best products from ' . $shop->name }}">
    <meta property="og:title" content="{{ $shop->name }}">
    <meta property="og:description" content="{{ $shop->description ?? 'Shop the best products from ' . $shop->name }}">
    @if($shop->logo_url)
        <meta property="og:image" content="{{ asset($shop->logo_url) }}">
    @endif
    <livewire:home-page :shop="$shop" />
    <livewire:hybrid-cart :shop="$shop" />
    <livewire:site-footer :shop="$shop" />
@endsection





