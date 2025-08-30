@extends('layouts.app')

@section('content')

<div class="bg-yellow-700 h-16"></div>
<div class="max-w-3xl mx-auto px-4 py-12">

    <!-- Carte Checkout -->
    <div class="bg-white rounded-2xl shadow-lg border border-yellow-100 p-8">
        <h1 class="text-3xl font-bold text-center text-yellow-600 mb-6">
            🧁 Finaliser votre commande
        </h1>


        <!-- Résumé commande -->
        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-5 mb-8">
            <h2 class="text-xl font-semibold text-yellow-700 mb-4">Votre panier</h2>

            @if($selectedProducts->isEmpty())
                <p class="text-gray-500 text-center">Aucun produit sélectionné.</p>
            @else
                <ul class="divide-y divide-yellow-100">
                    @foreach($selectedProducts as $product)
                        <li class="flex justify-between py-3">
                            <div>
                                <p class="font-medium text-yellow-900">{{ $product->name }}</p>
                                <p class="text-sm text-gray-500">Qté : {{ $product->quantity }}</p>
                            </div>
                            <p class="font-semibold text-yellow-700">
                                {{ $product->price * $product->quantity }} Dhs
                            </p>
                        </li>
                    @endforeach
                </ul>
                <div class="text-right font-bold text-lg mt-4 text-yellow-800">
                    Total : {{ $total }} Dhs
                </div>
            @endif
        </div>

        <!-- Formulaire -->
        <form action="{{ route('order.panier') }}" method="POST" class="space-y-6">
            @csrf
            <!-- Contact -->
            <div>
                <h2 class="text-xl font-semibold text-yellow-700 mb-2 text-center">Contact</h2>
            </div>
            <!-- Adresse -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <input type="text" name="first_name" placeholder="Prénom *" class="border px-3 py-2 rounded-lg focus:outline-yellow-700" required>
                <input type="text" name="last_name" placeholder="Nom *" class="border px-3 py-2 rounded-lg focus:outline-yellow-700" required>
                <select name="city" class="border px-3 py-2 rounded-lg focus:outline-yellow-700" required>
                    <option value="">Ville *</option>
                    <option value="Agadir">Agadir</option>
                </select>
                <div class="flex gap-2">
                    <span class="bg-gray-100 px-4 py-2 rounded-lg border">+212</span>
                    <input type="tel" name="phone" required class="w-full border px-4 py-2 rounded-lg focus:outline-yellow-700" placeholder="650-123456">
                </div>
                <input type="text" name="address" placeholder="Adresse *" class="sm:col-span-2 border px-3 py-2 rounded-lg focus:outline-yellow-700" required>
            </div>
            <!-- Bouton -->
            <button type="submit" class="w-full bg-yellow-600 text-white font-bold py-3 rounded-lg hover:bg-yellow-700 transition shadow-md">
                🎂 Commander maintenant
            </button>
        </form>
    </div>
</div>

<!-- AlpineJS pour la notification -->
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
@if(session('success'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
         class="fixed top-5 right-5 z-50 bg-yellow-100 border border-yellow-300 text-yellow-800 mt-20 px-6 py-4 rounded-xl shadow-md">
        {{ session('success') }} <p class="text-sm pt-2">Nous vous contacterons bientôt.</p>
    </div>
@endif

@endsection
