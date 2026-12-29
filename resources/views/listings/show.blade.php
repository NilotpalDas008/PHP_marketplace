@extends('layouts.app')
@section('content')
<a href="{{ route('home') }}"
   class="inline-block mb-6 px-3.5 py-1.5 rounded-lg text-sm font-medium border border-teal-700 text-teal-700 hover:bg-teal-700 hover:text-white transition">
    ← All listings
</a>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 break-words">
            <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                {{ ucfirst($listing->type) }}
            </span>
            <h3 class="mt-3 text-2xl font-bold text-slate-900">{{ $listing->name }}</h3>
            <p class="mt-1 text-sm text-slate-500">Posted on {{ $listing->created_at->format('d M Y') }}</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 break-words">
            <h5 class="text-lg font-bold text-slate-900 mb-3">Description</h5>
            <p class="text-slate-700 leading-relaxed whitespace-pre-line">{{ $listing->description }}</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <h5 class="text-lg font-bold text-slate-900 mb-4">Details</h5>
            <table class="w-full text-sm text-left divide-y divide-slate-200">
                @foreach ([
                    'Category' => $listing->category->name,
                    'Subcategory' => $listing->subcategory->name,
                    'Area' => $listing->area->name,
                    'City' => $listing->city->name,
                    'State' => $listing->state->name,
                    'Country' => $listing->country->name,
                ] as $label => $value)
                    <tr>
                        <th class="py-2.5 pr-4 font-semibold text-slate-700 w-1/2">{{ $label }}</th>
                        <td class="py-2.5 text-slate-600">{{ $value }}</td>
                    </tr>
                @endforeach
            </table>
        </div>
    </div>

    <div class="lg:col-span-1">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 break-words">
            <p class="text-sm text-slate-500 mb-1">Price</p>
            <p class="text-3xl font-bold text-teal-700">₹{{ number_format($listing->price, 2) }}</p>
            <hr class="my-4 border-slate-200">
            <p class="text-sm text-slate-500 mb-1">Posted by</p>
            <p class="font-bold text-slate-900">{{ $listing->user->name }}</p>
            @if (auth()->id() == $listing->user_id)
                <a class="block w-full text-center mt-5 bg-teal-700 hover:bg-teal-800 text-white font-semibold py-2.5 px-4 rounded-lg transition"
                   href="{{ route('listings.edit', $listing) }}">Edit listing</a>
            @endif
        </div>
    </div>
</div>
@endsection
