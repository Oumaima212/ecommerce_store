
<div id="products-section">
    <div class="my-16 flex items-center justify-center">
    <div class="flex-grow h-px bg-yellow-300"></div>
    <div class="mx-4 text-yellow-700 text-2xl">🍰</div>
    <div class="flex-grow h-px bg-yellow-300"></div>
</div>

    <section class="py-16 bg-[#fff8e7]">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-yellow-800">Nos Délices</h2>
                <p class="text-gray-700 mt-2">Découvrez nos pâtisseries et douceurs artisanales</p>
            </div>

        <div class="grid gap-8 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
                @foreach($products as $product)
                <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-lg transition duration-300 flex flex-col">
                    <a href="{{ route('product.show', $product->id) }}">
                        <div class="w-full h-48 overflow-hidden">
                            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover transition-transform duration-300 hover:scale-105">
                        </div>

                        <div class="p-5 flex flex-col justify-between flex-1">
                            <div>
                                <h3 class="text-lg font-semibold text-yellow-800 mb-1">{{ $product->name }}</h3>
                                <p class="text-gray-600 text-sm mb-3">{{ $product->description }}</p>
                            </div>

                            <div class="mt-2 flex items-center justify-between">
                                <span class="text-yellow-900 font-bold text-lg">{{ $product->price }} Dhs</span>
                                <a href="{{ route('product.show', $product->id) }}"
                                class="relative text-yellow-700 text-sm font-medium after:content-[''] after:block after:w-0 after:h-[2px] after:bg-yellow-700 after:transition-all hover:after:w-full">
                                    Voir plus
                                </a>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>

            {{-- Pagination --}}
            @if($products instanceof \Illuminate\Pagination\LengthAwarePaginator)
                <div class="mt-8 text-center">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </section>
</div>
