@extends('layouts.app')
@section('content')
<div class="card">
    <div class="card-body text-break">
        <span class="badge bg-secondary">{{ ucfirst($listing->type) }}</span>
        <h3 class="mt-2">{{ $listing->name }}</h3>
        <p class="h4">₹{{ number_format($listing->price, 2) }}</p>
        <p style="white-space: pre-line">{{ $listing->description }}</p>
        <hr>
        <p><strong>Category:</strong> {{ $listing->category->name }} / {{ $listing->subcategory->name }}</p>
        <p><strong>Location:</strong> {{ $listing->area->name }}, {{ $listing->city->name }}, {{ $listing->state->name }}, {{ $listing->country->name }}</p>
        <p><strong>Posted by:</strong> {{ $listing->user->name }} on {{ $listing->created_at->format('d M Y') }}</p>
        @if (auth()->id() == $listing->user_id)
            <a class="btn btn-outline-dark btn-sm" href="{{ route('listings.edit', $listing) }}">Edit</a>
        @endif
    </div>
</div>
@endsection