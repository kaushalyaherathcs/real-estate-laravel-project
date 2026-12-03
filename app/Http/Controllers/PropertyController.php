<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;
use PhpParser\Builder\Function_;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class PropertyController extends Controller
{

    public function home()
    {
        $properties = Property::latest()->take(6)->get();

        return view('welcome', compact('properties'));
    }


    public function dashboard(Request $request)
    {
        $properties = $request->user()->properties()->latest()->get();



        return view('dashboard', compact('properties'));
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $properties = Property::with('user')->latest()->paginate(9);

        return view('properties.index', compact('properties'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'property_image' => ['required', 'image', 'mimes:jpg,jpge,png,webp', 'max:2048'],
            'description' => ['required', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'contact_number' => ['required', 'string', 'max:20'],
        ]);

        $validated['property_image'] = $request->file('property_image')->store('properties', 'public');
        $request->user()->properties()->create($validated);
        return redirect()->route('dashboard')->with('success', 'listing created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Property $property)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Property $property)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Property $property)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Property $property)
    {
        Gate::authorize('delete', $property);
        Storage::disk('public')->delete($property->property_image);
        $property->delete();
        return redirect()->route('dashboard')->with('success', 'listing delete successfully');
    }
}
