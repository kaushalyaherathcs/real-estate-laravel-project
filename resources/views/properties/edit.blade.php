<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Listing</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('properties.update', $property) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="title" value="Property Title" />
                        <x-text-input id="title" name="title" type="text" class="block mt-1 w-full" :value="old('title', $property->title)" required />
                        <x-input-error :messages="$errors->get('title')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label value="Current Image" />
                        <img src="{{ asset('storage/' . $property->property_image) }}" alt="{{ $property->title }}"
                             style="width:200px; height:130px; object-fit:cover;" class="rounded mt-1">
                    </div>

                    <div>
                        <x-input-label for="property_image" value="Replace Image (optional)" />
                        <x-text-input id="property_image" name="property_image" type="file" accept="image/*" class="block mt-1 w-full" />
                        <x-input-error :messages="$errors->get('property_image')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="description" value="Description" />
                        <textarea id="description" name="description" rows="3" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" required>{{ old('description', $property->description) }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="location" value="Location / Address" />
                        <x-text-input id="location" name="location" type="text" class="block mt-1 w-full" :value="old('location', $property->location)" required />
                        <x-input-error :messages="$errors->get('location')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="price" value="Price (LKR)" />
                        <x-text-input id="price" name="price" type="number" step="0.01" max="9999999999.99" class="block mt-1 w-full" :value="old('price', $property->price)" required />
                        <x-input-error :messages="$errors->get('price')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="contact_number" value="Contact Number" />
                        <x-text-input id="contact_number" name="contact_number" type="text" class="block mt-1 w-full" :value="old('contact_number', $property->contact_number)" required />
                        <x-input-error :messages="$errors->get('contact_number')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>Update Listing</x-primary-button>
                        <a href="{{ route('dashboard') }}" class="text-gray-600 hover:underline">Cancel</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>