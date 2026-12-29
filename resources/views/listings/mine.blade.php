@extends('layouts.app')
@section('content')
<h3>My listings</h3>
<ul class="list-group">
    @forelse ($listings as $listing)
        <li class="list-group-item d-flex flex-wrap justify-content-between gap-2">
            <a class="text-break" href="{{ route('listings.show', $listing) }}">{{ $listing->name }}</a>
            <div class="d-flex gap-2">
                <a class="btn btn-sm btn-outline-dark" href="{{ route('listings.edit', $listing) }}">Edit</a>
                <form method="POST" action="{{ route('listings.destroy', $listing) }}" onsubmit="return confirm('Delete this listing?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </div>
        </li>
    @empty
        <li class="list-group-item">You have no listings yet.</li>
    @endforelse
</ul>
@endsection