@extends('layouts.app')
@section('content')
@if (! $city && ! $category)
    <div class="bg-gradient-to-r from-teal-700 to-teal-500 text-white rounded-2xl p-6 sm:p-10 mb-8 shadow-sm">
        <h1 class="text-3xl sm:text-4xl font-bold tracking-tight">Buy, sell and find services</h1>
        <p class="mt-2 mb-5 text-teal-50 text-base sm:text-lg">Browse listings near you or post your own for free.</p>
        <a class="inline-block bg-amber-400 hover:bg-amber-300 text-slate-900 font-semibold px-5 py-2.5 rounded-lg transition shadow-sm"
           href="{{ route('listings.create') }}">Post a listing</a>
    </div>
@endif

<h3 class="text-2xl font-bold text-slate-900 mb-4">
    {{ $category?->name ?? 'All listings' }}{{ $city ? ' in '.$city->name : '' }}
</h3>

<div class="flex flex-wrap items-center gap-2 mb-3">
    <strong class="text-sm font-semibold text-slate-700 mr-1">City:</strong>
    <a class="px-3 py-1.5 rounded-lg text-xs font-medium border transition {{ ! $city ? 'bg-teal-700 text-white border-teal-700' : 'border-teal-700 text-teal-700 hover:bg-teal-700 hover:text-white' }}"
       href="{{ $category ? route('category', $category->slug) : route('home') }}">All</a>
    @foreach ($cities as $c)
        <a class="px-3 py-1.5 rounded-lg text-xs font-medium border transition {{ $city?->id === $c->id ? 'bg-teal-700 text-white border-teal-700' : 'border-teal-700 text-teal-700 hover:bg-teal-700 hover:text-white' }}"
           href="{{ $category ? route('city.category', [$c->slug, $category->slug]) : route('city', $c->slug) }}">{{ $c->name }}</a>
    @endforeach
</div>

<div class="flex flex-wrap items-center gap-2 mb-6">
    <strong class="text-sm font-semibold text-slate-700 mr-1">Category:</strong>
    <a class="px-3 py-1.5 rounded-lg text-xs font-medium border transition {{ ! $category ? 'bg-teal-700 text-white border-teal-700' : 'border-teal-700 text-teal-700 hover:bg-teal-700 hover:text-white' }}"
       href="{{ $city ? route('city', $city->slug) : route('home') }}">All</a>
    @foreach ($categories as $c)
        <a class="px-3 py-1.5 rounded-lg text-xs font-medium border transition {{ $category?->id === $c->id ? 'bg-teal-700 text-white border-teal-700' : 'border-teal-700 text-teal-700 hover:bg-teal-700 hover:text-white' }}"
           href="{{ $city ? route('city.category', [$city->slug, $c->slug]) : route('category', $c->slug) }}">{{ $c->name }}</a>
    @endforeach
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse ($listings as $listing)
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition duration-200 flex flex-col justify-between p-5 break-words">
            <div>
                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                    {{ ucfirst($listing->type) }}
                </span>
                <h5 class="mt-3 text-lg font-bold text-slate-900 leading-snug">{{ $listing->name }}</h5>
                <p class="mt-1 text-xl font-bold text-teal-700">₹{{ number_format($listing->price, 2) }}</p>
                <p class="mt-2 text-sm text-slate-500">{{ $listing->category->name }} · {{ $listing->area->name }}, {{ $listing->city->name }}</p>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100">
                <a href="{{ route('listings.show', $listing) }}"
                   class="inline-block px-3.5 py-2 rounded-lg text-sm font-medium bg-teal-700 hover:bg-teal-800 text-white transition">
                    View details
                </a>
            </div>
        </div>
    @empty
        <p class="col-span-full text-slate-500 py-8 text-center">No listings found.</p>
    @endforelse
</div>

<div class="flex items-center justify-between mt-8">
    <span>
        @if ($listings->previousPageUrl())
            <a href="{{ $listings->previousPageUrl() }}"
               class="inline-block px-4 py-2 rounded-lg text-sm font-medium bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 transition">
                ← Previous
            </a>
        @endif
    </span>
    <span>
        @if ($listings->nextPageUrl())
            <a href="{{ $listings->nextPageUrl() }}"
               class="inline-block px-4 py-2 rounded-lg text-sm font-medium bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 transition">
                Next →
            </a>
        @endif
    </span>
</div>
@endsection
