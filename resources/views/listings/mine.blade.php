@extends('layouts.app')
@section('content')
<h3 class="text-2xl font-bold text-slate-900 mb-4">My listings</h3>
<ul class="bg-white rounded-2xl border border-slate-200 shadow-sm divide-y divide-slate-200">
    @forelse ($listings as $listing)
        <li class="p-4 sm:px-6 flex flex-wrap items-center justify-between gap-3">
            <a class="text-base font-medium text-teal-700 hover:text-teal-900 hover:underline break-words"
               href="{{ route('listings.show', $listing) }}">{{ $listing->name }}</a>
            <div class="flex items-center gap-2">
                <a class="px-3 py-1.5 rounded-lg text-xs font-medium border border-teal-700 text-teal-700 hover:bg-teal-700 hover:text-white transition"
                   href="{{ route('listings.edit', $listing) }}">Edit</a>
                <form method="POST" action="{{ route('listings.destroy', $listing) }}" onsubmit="return confirm('Delete this listing?')">
                    @csrf
                    @method('DELETE')
                    <button class="px-3 py-1.5 rounded-lg text-xs font-medium bg-red-600 hover:bg-red-700 text-white transition cursor-pointer">
                        Delete
                    </button>
                </form>
            </div>
        </li>
    @empty
        <li class="p-6 text-slate-500 text-center">You have no listings yet.</li>
    @endforelse
</ul>
@endsection
