@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 mb-12">
    <h2 class="text-lg sm:text-xl mt-4 mb-6 text-gray-800">
        Résultats de la recherche pour
        "<span class="text-xl sm:text-2xl font-bold">{{ $query }}</span>"
    </h2>

    @if($products->isEmpty())
        <p class="text-gray-500">Aucun produit trouvé.</p>
    @else
        <!-- Grille responsive -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
            @foreach($products as $product)
                <a href="{{ route('product.show', $product->id) }}"
                   class="block bg-white shadow-sm hover:shadow-md rounded-xl overflow-hidden transition relative border border-gray-200">

                    <!-- Image produit -->
                    <div class="relative w-full h-48 sm:h-56 overflow-hidden">
                        <img
                            src="{{ asset($product->image) }}"
                            alt="{{ $product->name }}"
                            class="w-full h-full object-cover transition-opacity duration-300 {{ $product->images->skip(1)->first() ? 'hover:opacity-0' : '' }}"
                        >

                        @if($secondImage = $product->images->skip(1)->first())
                            <img
                                src="{{ asset($secondImage->image_path) }}"
                                alt="{{ $product->name }}"
                                class="absolute top-0 left-0 w-full h-full object-cover transition-opacity duration-300 opacity-0 hover:opacity-100"
                            >
                        @endif
                    </div>

                    <!-- Détails produit -->
                    <div class="p-3 sm:p-4 space-y-1">
                        @if(isset($product->old_price) && $product->old_price > $product->price)
                            <p class="text-gray-500 line-through text-sm sm:text-base">
                                {{ number_format($product->old_price, 2) }} Dhs
                            </p>
                        @endif

                        <p class="text-blue-900 font-bold text-base sm:text-lg">
                            {{ number_format($product->price, 2) }} Dhs
                        </p>

                        <h3 class="text-gray-800 font-medium text-sm sm:text-md truncate">
                            {{ $product->name }}
                        </h3>

                        <!-- Badge de stock -->
                        @if($product->stock <= 0)
                            <span class="absolute top-2 left-2 bg-red-600 text-white text-xs font-semibold px-2 py-1 rounded shadow">
                                Épuisé
                            </span>
                        @endif

                        <!-- Couleurs -->
                        @if(!empty($product->variations['color']))
                            <div class="mt-2 flex flex-wrap items-center gap-1">
                                @foreach($product->variations['color'] as $color)
                                    <span class="w-4 h-4 rounded-full border" style="background-color: {{ $color }}"></span>
                                @endforeach
                            </div>
                        @endif

                        <!-- Tailles -->
                        @if(!empty($product->variations['size']))
                            <div class="mt-1 flex flex-wrap items-center gap-1">
                                @foreach($product->variations['size'] as $size)
                                    <span class="border px-2 py-0.5 text-xs text-gray-700 rounded">{{ $size }}</span>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</div>
@endsection
