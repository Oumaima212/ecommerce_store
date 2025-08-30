@php
    $collections = $collections ?? \App\Models\Collection::all();
@endphp

<section class="py-16 bg-[#fdf2dc]">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex items-center justify-center mb-6">
            <div class="flex-grow h-px bg-yellow-700"></div>
            <h2 class="text-2xl text-yellow-700 font-bold px-4 text-center whitespace-nowrap">Nos Spécialités</h2>
            <div class="flex-grow h-px bg-yellow-700"></div>
        </div>

        <div class="grid gap-8 md:grid-cols-3">
            @foreach($collections as $collection)
                <div class="bg-white shadow-lg rounded-2xl p-6 transform transition duration-300 hover:scale-105 hover:-translate-y-2 hover:shadow-[0_8px_20px_rgba(180,83,9,0.4)]">
                    <a href="{{ route('mai_dlices.show', $collection->slug) }}" class="block overflow-hidden rounded-xl">
                        <img src="{{ asset($collection->image) }}" alt="{{ $collection->name }}" class="w-full h-40 object-cover rounded-xl mb-4">
                        <h3 class="text-xl font-semibold text-yellow-700 mb-2">{{ $collection->name }}</h3>
                        <p class="text-gray-600 mb-2">{{ $collection->description }}</p>
                        @if($collection->products->count())
                            <p class="text-gray-600 text-sm">
                                {{ $collection->products->count() }} produit{{ $collection->products->count() > 1 ? 's' : '' }}
                            </p>
                        @endif
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
