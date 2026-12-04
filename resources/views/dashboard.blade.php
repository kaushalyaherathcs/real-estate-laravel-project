<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">My Listings</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                @if(session('success'))
                <div class="mb-4 text-green-700">{{ session('success') }}</div>
                @endif
                <h3 class="font-semibold text-lg mb-3">Add new Listing</h3>

                <form action="{{ route('properties.store')}}" method="POST" enctype="multipart/form-data" class="mb-8 space-y-4">
                    @csrf

                    <div>
                        <x-input-label for="title" value="Property Title" />
                        <x-text-input id="title" name="title" type="text" class="block mt-1 w-full" :value="old('title')" required />
                        <x-input-error :messages="$errors->get('title')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="property_image" value="Property Image" />
                        <x-text-input id="property_image" name="property_image" type="file" accept="image/*" class="block mt-1 w-full" required />
                        <x-input-error :messages="$errors->get('property_image')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="description" value="description" />
                        <textarea id="description" name="description" row="3" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" required>{{ old('description') }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="location" value="Location / Address" />
                        <x-text-input id="location" name="location" type="text" class="block mt-1 w-full" :value="old('location')" required />
                        <x-input-error :messages="$errors->get('location')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="price" value="Price (LKR)" />
                        <x-text-input id="price" name="price" type="number" step="0.01" class="block mt-1 w-full" :value="old('price')" required />
                        <x-input-error :messages="$errors->get('price')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="contact_number" value="Contact Number" />
                        <x-text-input id="contact_number" name="contact_number" type="text" class="block mt-1 w-full" :value="old('contact_number')" required />
                        <x-input-error :messages="$errors->get('contact_number')" class="mt-2" />
                    </div>

                    <x-primary-button>Add Listing</x-primary-button>
                </form>

                @forelse ($properties as $property)
                <div class="flex gap-4 border-b py-3">
                    <img src="{{ asset('storage/' . $property->property_image) }}"
                        alt="{{ $property->title }}"
                        class="w-40 h-28 object-cover rounded">

                    <div>
                        <p class="font-semibold">{{ $property->title }}</p>
                        <p>{{ $property->location }}</p>
                        <p>LKR {{ number_format($property->price) }}</p>
                        <p>{{ $property->created_at->format('Y-m-d') }}</p>

                        <div class="flex items-center gap-4 mt-1">
                            <a href="{{ route('properties.edit', $property) }}" class="text-blue-600 hover:underline">Edit</a>

                            <form action="{{ route('properties.destroy', $property) }}" method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this listing?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <p>You have no listings yet.</p>
                @endforelse


            </div>
        </div>
    </div>
</x-app-layout>