<?php

namespace App\Http\Controllers;

use App\Models\{Area, Category, City, Country, Listing, State, Subcategory};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ListingController extends Controller
{
    // Public pages: all share one list() method
    public function index() { return $this->list(); }
    public function category(Category $category) { return $this->list(null, $category); }
    public function city(City $city) { return $this->list($city); }
    public function cityCategory(City $city, Category $category) { return $this->list($city, $category); }

    private function list(?City $city = null, ?Category $category = null)
    {
        $listings = Listing::with('category', 'city', 'area')
            ->when($city, fn ($q) => $q->where('city_id', $city->id))
            ->when($category, fn ($q) => $q->where('category_id', $category->id))
            ->latest()
            ->paginate(9);
        $cities = City::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('listings.index', compact('listings', 'city', 'category', 'cities', 'categories'));
    }

    public function show(Listing $listing)
    {
        return view('listings.show', compact('listing'));
    }

    // Logged-in user's own listings
    public function mine()
    {
        $listings = Listing::where('user_id', auth()->id())->latest()->get();

        return view('listings.mine', compact('listings'));
    }

    public function create() { return $this->form(new Listing); }

    public function store(Request $request)
    {
        $listing = new Listing($this->validated($request));
        $listing->user_id = auth()->id();   // set by us, not by the form
        $listing->save();

        return redirect()->route('listings.show', $listing)->with('status', 'Listing added.');
    }

    public function edit(Listing $listing)
    {
        $this->checkOwner($listing);

        return $this->form($listing);
    }

    public function update(Request $request, Listing $listing)
    {
        $this->checkOwner($listing);
        $listing->update($this->validated($request));

        return redirect()->route('listings.show', $listing)->with('status', 'Listing updated.');
    }

    public function destroy(Listing $listing)
    {
        $this->checkOwner($listing);
        $listing->delete();

        return redirect()->route('listings.mine')->with('status', 'Listing deleted.');
    }

    // Stops users changing other people's listings
    private function checkOwner(Listing $listing): void
    {
        abort_unless($listing->user_id == auth()->id(), 403);
    }

    private function form(Listing $listing)
    {
        return view('listings.form', [
            'listing' => $listing,
            'categories' => Category::all(),
            'subcategories' => Subcategory::all(),
            'countries' => Country::all(),
            'states' => State::all(),
            'cities' => City::all(),
            'areas' => Area::all(),
        ]);
    }

    private function validated(Request $request): array
    {
        // e.g. the chosen city must belong to the chosen state
        $child = fn ($table, $parent) => Rule::exists($table, 'id')->where($parent, (int) $request->input($parent));

        return $request->validate([
            'type' => 'required|in:product,service',
            'name' => 'required|string|max:150',
            'description' => 'required|string|max:5000',
            'category_id' => 'required|exists:categories,id',
            'subcategory_id' => ['required', $child('subcategories', 'category_id')],
            'country_id' => 'required|exists:countries,id',
            'state_id' => ['required', $child('states', 'country_id')],
            'city_id' => ['required', $child('cities', 'state_id')],
            'area_id' => ['required', $child('areas', 'city_id')],
            'price' => 'required|numeric|min:0|max:999999999',
        ]);
    }
}