@extends('layouts.app')

@section('content')
<div class="mx-auto">
    <div class="relative h-80 sm:h-96 md:h-[400px] lg:h-[80px] overflow-hidden">
        <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ asset($product->image) }}')">
            <div class="bg-black bg-opacity-50 h-full flex items-center justify-center">
            </div>
        </div>
    </div>
</div>
<div class="max-w-6xl mt-7 mx-auto py-10 px-4" x-data="productComponent()">
    <div class="flex flex-col md:flex-row gap-8">
        <!-- Colonne Image -->
        <div class="w-full md:w-1/2">
            <!-- Image principale -->
            <div class="rounded-2xl overflow-hidden shadow-lg mb-6">
                <img :src="mainImage" alt="{{ $product->name }}" class="w-full h-80 object-cover">
            </div>

            <!-- Images secondaires -->
            @if($product->images && $product->images->count())
                <div class="flex gap-3 flex-wrap">
                    @foreach($product->images as $img)
                        <img src="{{ asset($img->image_path) }}" alt="Image secondaire"
                             class="w-20 h-20 object-cover rounded-lg border cursor-pointer hover:scale-105 transition transform"
                             @click="mainImage = '{{ asset($img->image_path) }}'">
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Colonne Détails -->
        <div class="md:w-1/2 flex flex-col justify-between">
            <!-- Fil d’Ariane -->
            <nav class="text-sm text-gray-500 mb-4">
                <ol class="list-reset flex">
                    <li><a href="{{ url('/') }}" class="text-yellow-700 hover:text-yellow-900">Accueil</a></li>
                    <li><span class="mx-2">/</span></li>
                    <li><a href="{{ url('/collections') }}" class="text-yellow-700 hover:text-yellow-900">Collections</a></li>
                    <li><span class="mx-2">/</span></li>
                    <li class="text-yellow-900 font-semibold">{{ $product->name }}</li>
                </ol>
            </nav>

            <h1 class="text-3xl md:text-4xl font-bold text-yellow-800 mb-4">{{ $product->name }}</h1>

            <p class="mb-4 text-gray-700 font-semibold">{{ $product->description }}</p>


            {{-- Prix --}}
            <p class="text-yellow-900 font-bold text-2xl mb-6">{{ $product->price }} Dhs</p>

            <!-- Quantité + Ajouter au panier -->
            <div class="flex items-center gap-4 mb-6">
                <div class="flex items-center border rounded overflow-hidden">
                    <button type="button" @click="decreaseQty()" class="px-3 py-1 bg-yellow-200 hover:bg-yellow-300 transition">-</button>
                    <input type="number" x-model="quantity" min="1" name="quantity" class="w-12 text-center border-x">
                    <button type="button" @click="increaseQty()" class="px-3 py-1 bg-yellow-200 hover:bg-yellow-300 transition">+</button>
                </div>
                @livewire('add-to-cart', ['product' => $product])
            </div>

            <!-- Acheter maintenant -->
            <form action="{{ route('checkout', $product->id) }}" method="GET">
                <input type="hidden" name="quantity" x-model="quantity">
                <input type="hidden" name="color" x-model="color">
                <input type="hidden" name="size" x-model="size">

            </form>

            {{-- Long Description --}}
                <p class="mt-6 text-gray-700 leading-relaxed">
                    <span class="font-semibold text-yellow-800">Description :</span> <br>{{ $product->description }}
                </p>
        </div>
    </div>

    <!-- Bloc infos livraison et marque -->
   <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6 bg-yellow-50 p-6 rounded-2xl shadow-sm text-gray-700">
    <div class="flex flex-col items-center text-center">
        <p class="font-semibold text-yellow-800">Fait Maison</p>
        <p>Toutes nos pâtisseries sont préparées avec amour et des ingrédients frais.</p>
    </div>
    <div class="flex flex-col items-center text-center">
        <p class="font-semibold text-yellow-800">Recettes Authentiques</p>
        <p>Des douceurs artisanales inspirées des recettes traditionnelles et modernes.</p>
    </div>
    <div class="flex flex-col items-center text-center">
        <p class="font-semibold text-yellow-800">Gourmandises & Fraîcheur</p>
        <p>Chaque produit est soigneusement décoré et prêt à ravir vos papilles.</p>
    </div>
</div>


    <!-- Produits similaires -->
    @if($similarProducts->count())
        <div class="mt-10">
            <h2 class="text-2xl font-bold mb-6 text-yellow-800">Produits similaires</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                @foreach($similarProducts as $simProduct)
                    <a href="{{ route('product.show', $simProduct->id) }}" class="block bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-lg transition relative">
                        <img src="{{ asset($simProduct->image) }}" alt="{{ $simProduct->name }}" class="w-full h-48 object-cover">
                        <div class="p-4">
                            <p class="text-yellow-900 font-bold mt-2">{{ $simProduct->price }} Dhs</p>
                            <h3 class="font-semibold text-lg">{{ $simProduct->name }}</h3>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>

<script>
function productComponent() {
    return {
        quantity: 1,
        color: null,
        size: null,
        mainImage: '{{ asset($product->image) }}',
        increaseQty() { this.quantity++; },
        decreaseQty() { if(this.quantity > 1) this.quantity--; },
    }
}
</script>
@endsection
