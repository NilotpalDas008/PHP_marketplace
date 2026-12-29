@extends('layouts.app')
@section('content')
<a href="{{ route('home') }}" class="btn btn-sm btn-outline-dark mb-3">← All listings</a>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-body text-break">
                <span class="badge bg-secondary">{{ ucfirst($listing->type) }}</span>
                <h3 class="mt-2 mb-1">{{ $listing->name }}</h3>
                <p class="text-muted small mb-0">Posted on {{ $listing->created_at->format('d M Y') }}</p>
            </div>
        </div>
        <div class="card mb-3">
            <div class="card-body text-break">
                <h5>Description</h5>
                <p class="mb-0" style="white-space: pre-line">{{ $listing->description }}</p>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <h5>Details</h5>
                <table class="table mb-0">
                    @foreach ([
                        'Category' => $listing->category->name,
                        'Subcategory' => $listing->subcategory->name,
                        'Area' => $listing->area->name,
                        'City' => $listing->city->name,
                        'State' => $listing->state->name,
                        'Country' => $listing->country->name,
                    ] as $label => $value)
                        <tr><th class="w-50">{{ $label }}</th><td>{{ $value }}</td></tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-body text-break">
                <p class="text-muted mb-1">Price</p>
                <p class="h4">₹{{ number_format($listing->price, 2) }}</p>
                <hr>
                <p class="text-muted mb-1">Posted by</p>
                <p class="fw-bold mb-0">{{ $listing->user->name }}</p>
                @if (auth()->id() == $listing->user_id)
                    <a class="btn btn-dark w-100 mt-3" href="{{ route('listings.edit', $listing) }}">Edit listing</a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection