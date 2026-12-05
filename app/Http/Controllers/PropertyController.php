<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class PropertyController extends Controller
{
    public function home()
    {
        return view('welcome', [
            'properties'   => Property::with('user')->latest()->paginate(6),
            'featured'     => Property::latest()->first(),
            'listingCount' => Property::count(),
            'userCount'    => User::count(),
        ]);
    }

    public function dashboard(Request $request)
    {
        $properties = $request->user()->properties()->latest()->get();

        return view('dashboard', [
            'properties'   => $properties,
            'listingCount' => $properties->count(),
            'totalValue'   => $properties->sum('price'),
            'latest'       => $properties->first()?->created_at,
        ]);
    }

    public function index()
    {
        $properties = Property::with('user')->latest()->paginate(9);

        return view('properties.index', compact('properties'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'property_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'description' => ['required', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'contact_number' => ['required', 'string', 'max:20'],
        ]);

        $validated['property_image'] = $request->file('property_image')->store('properties', 'public');
        $request->user()->properties()->create($validated);

        return redirect()->route('dashboard')->with('success', 'Listing created successfully.');
    }

    public function edit(Property $property)
    {
        Gate::authorize('update', $property);

        return view('properties.edit', compact('property'));
    }

    public function update(Request $request, Property $property)
    {
        Gate::authorize('update', $property);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'property_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'description' => ['required', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'contact_number' => ['required', 'string', 'max:20'],
        ]);

        if ($request->hasFile('property_image')) {
            Storage::disk('public')->delete($property->property_image);
            $validated['property_image'] = $request->file('property_image')->store('properties', 'public');
        }

        $property->update($validated);

        return redirect()->route('dashboard')->with('success', 'Listing updated successfully.');
    }

    public function destroy(Property $property)
    {
        Gate::authorize('delete', $property);
        Storage::disk('public')->delete($property->property_image);
        $property->delete();

        return redirect()->route('dashboard')->with('success', 'Listing deleted successfully.');
    }
}
