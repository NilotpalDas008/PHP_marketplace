@extends('layouts.app')
@section('content')
<form method="POST" class="max-w-2xl mx-auto bg-white rounded-2xl shadow-sm border border-slate-200 p-6 sm:p-8 space-y-4"
      action="{{ $listing->exists ? route('listings.update', $listing) : route('listings.store') }}">
    @csrf
    @if ($listing->exists) @method('PUT') @endif
    <h3 class="text-2xl font-bold text-slate-900">{{ $listing->exists ? 'Edit' : 'Add' }} listing</h3>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Listing type</label>
        <select name="type" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:border-teal-600" required>
            <option value="product" @selected(old('type', $listing->type) == 'product')>Product</option>
            <option value="service" @selected(old('type', $listing->type) == 'service')>Service</option>
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Name</label>
        <input name="name" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:border-teal-600"
               value="{{ old('name', $listing->name) }}" required>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Description</label>
        <textarea name="description" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:border-teal-600"
                  rows="4" required>{{ old('description', $listing->description) }}</textarea>
    </div>

    @foreach ([
        ['category_id', 'Category', $categories, null],
        ['subcategory_id', 'Subcategory', $subcategories, 'category_id'],
        ['country_id', 'Country', $countries, null],
        ['state_id', 'State', $states, 'country_id'],
        ['city_id', 'City', $cities, 'state_id'],
        ['area_id', 'Area', $areas, 'city_id'],
    ] as [$field, $label, $options, $parent])
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">{{ $label }}</label>
            <select name="{{ $field }}" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:border-teal-600"
                    data-parent="{{ $parent }}" required>
                <option value="">Select {{ strtolower($label) }}</option>
                @foreach ($options as $option)
                    <option value="{{ $option->id }}" data-of="{{ $parent ? $option->$parent : '' }}"
                        @selected(old($field, $listing->$field) == $option->id)>{{ $option->name }}</option>
                @endforeach
            </select>
        </div>
    @endforeach

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Price (₹)</label>
        <input type="number" name="price" min="0" step="0.01"
               class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:border-teal-600"
               value="{{ old('price', $listing->price) }}" required>
    </div>

    <button class="w-full bg-teal-700 hover:bg-teal-800 text-white font-semibold py-2.5 px-4 rounded-lg transition cursor-pointer">
        Save
    </button>
</form>

<script>

document.querySelectorAll('select[data-parent]').forEach(child => {
    if (!child.dataset.parent) return;
    const parent = document.querySelector(`select[name="${child.dataset.parent}"]`);
    const all = [...child.options].slice(1);
    const refresh = () => {
        const current = child.value;
        all.forEach(o => o.remove());
        all.filter(o => o.dataset.of === parent.value).forEach(o => child.add(o));
        child.value = [...child.options].some(o => o.value === current) ? current : '';
        child.dispatchEvent(new Event('change'));
    };
    parent.addEventListener('change', refresh);
    refresh();
});
</script>
@endsection
