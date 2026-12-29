@extends('layouts.app')
@section('content')
@if (! $city && ! $category)
    <div class="hero p-4 p-md-5 mb-4">
        <h1 class="fw-bold">Buy, sell and find services</h1>
        <p class="mb-3">Browse listings near you or post your own for free.</p>
        <a class="btn btn-warning" href="{{ route('listings.create') }}">Post a listing</a>
    </div>
@endif
<h3>{{ $category?->name ?? 'All listings' }}{{ $city ? ' in '.$city->name : '' }}</h3>

<div class="mb-2">
    <strong>City:</strong>
    <a class="btn btn-sm btn-outline-dark" href="{{ $category ? route('category', $category->slug) : route('home') }}">All</a>
    @foreach ($cities as $c)
        <a class="btn btn-sm {{ $city?->id === $c->id ? 'btn-dark' : 'btn-outline-dark' }}"
           href="{{ $category ? route('city.category', [$c->slug, $category->slug]) : route('city', $c->slug) }}">{{ $c->name }}</a>
    @endforeach
</div>
<div class="mb-3">
    <strong>Category:</strong>
    <a class="btn btn-sm btn-outline-dark" href="{{ $city ? route('city', $city->slug) : route('home') }}">All</a>
    @foreach ($categories as $c)
        <a class="btn btn-sm {{ $category?->id === $c->id ? 'btn-dark' : 'btn-outline-dark' }}"
           href="{{ $city ? route('city.category', [$city->slug, $c->slug]) : route('category', $c->slug) }}">{{ $c->name }}</a>
    @endforeach
</div>

<div class="row g-3">
    @forelse ($listings as $listing)
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="card h-100">
                <div class="card-body text-break">
                    <span class="badge bg-secondary">{{ ucfirst($listing->type) }}</span>
                    <h5 class="mt-2">{{ $listing->name }}</h5>
                    <p class="h6">₹{{ number_format($listing->price, 2) }}</p>
                    <p class="text-muted small">{{ $listing->category->name }} · {{ $listing->area->name }}, {{ $listing->city->name }}</p>
                    <a href="{{ route('listings.show', $listing) }}" class="btn btn-sm btn-dark">View details</a>
                </div>
            </div>
        </div>
    @empty
        <p>No listings found.</p>
    @endforelse
</div>

<div class="d-flex justify-content-between mt-3">
    <span>@if ($listings->previousPageUrl())<a href="{{ $listings->previousPageUrl() }}">← Previous</a>@endif</span>
    <span>@if ($listings->nextPageUrl())<a href="{{ $listings->nextPageUrl() }}">Next →</a>@endif</span>
</div>
@endsection