<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">My Listings</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                @forelse ($properties as $property)
                    <div class="border-b py-3">
                        <p class="font-semibold">{{ $property->title }}</p>
                        <p>{{ $property->location }}</p>
                        <p>LKR {{ number_format($property->price) }}</p>
                        <p>{{ $property->created_at->format('Y-m-d') }}</p>
                    </div>
                @empty
                    <p>You have no listings yet.</p>
                @endforelse

            </div>
        </div>
    </div>
</x-app-layout>