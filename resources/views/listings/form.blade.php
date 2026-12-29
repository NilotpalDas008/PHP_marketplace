@extends('layouts.app')
@section('content')
<form method="POST" class="col-lg-7 mx-auto"
      action="{{ $listing->exists ? route('listings.update', $listing) : route('listings.store') }}">
    @csrf
    @if ($listing->exists) @method('PUT') @endif
    <h3>{{ $listing->exists ? 'Edit' : 'Add' }} listing</h3>

    <label class="form-label">Listing type</label>
    <select name="type" class="form-select mb-2" required>
        <option value="product" @selected(old('type', $listing->type) == 'product')>Product</option>
        <option value="service" @selected(old('type', $listing->type) == 'service')>Service</option>
    </select>

    <label class="form-label">Name</label>
    <input name="name" class="form-control mb-2" value="{{ old('name', $listing->name) }}" required>

    <label class="form-label">Description</label>
    <textarea name="description" class="form-control mb-2" rows="4" required>{{ old('description', $listing->description) }}</textarea>

    @foreach ([
        ['category_id', 'Category', $categories, null],
        ['subcategory_id', 'Subcategory', $subcategories, 'category_id'],
        ['country_id', 'Country', $countries, null],
        ['state_id', 'State', $states, 'country_id'],
        ['city_id', 'City', $cities, 'state_id'],
        ['area_id', 'Area', $areas, 'city_id'],
    ] as [$field, $label, $options, $parent])
        <label class="form-label">{{ $label }}</label>
        <select name="{{ $field }}" class="form-select mb-2" data-parent="{{ $parent }}" required>
            <option value="">Select {{ strtolower($label) }}</option>
            @foreach ($options as $option)
                <option value="{{ $option->id }}" data-of="{{ $parent ? $option->$parent : '' }}"
                    @selected(old($field, $listing->$field) == $option->id)>{{ $option->name }}</option>
            @endforeach
        </select>
    @endforeach

    <label class="form-label">Price (₹)</label>
    <input type="number" name="price" min="0" step="0.01" class="form-control mb-3" value="{{ old('price', $listing->price) }}" required>

    <button class="btn btn-dark w-100">Save</button>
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