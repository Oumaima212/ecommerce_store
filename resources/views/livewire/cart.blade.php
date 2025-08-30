<div
    x-data="{ openCart: false }"
    x-show="openCart"
    x-cloak
    @cart-open.window="openCart = true"
    @cart-close.window="openCart = false"
    @click.away="openCart = false"
    class="fixed top-0 right-0 w-80 h-full bg-white shadow-lg p-4 z-50 flex flex-col justify-between"
>
    <!-- Partie contenu du panier -->
    <div>
        <h2 class="text-xl font-bold mb-4">Ton Panier ({{ $count }})</h2>

        @if($count === 0)
            <p>Le panier est vide.</p>
        @else
            <ul>
                @foreach($items as $item)
        <li class="flex items-center justify-between gap-4 border-b pb-2 mb-2">
            <div class="flex items-center gap-4">
                <img
                    src="{{ $item['attributes']['image'] ? asset($item['attributes']['image']) : 'https://via.placeholder.com/60' }}"
                    alt="{{ $item['name'] }}"
                    class="w-16 h-16 object-cover rounded"
                >

                <div>
                    <div class="font-semibold">{{ $item['name'] }}</div>
                    <div>
                        {{ $item['price'] }} Dhs x
                        <input
                            type="number"
                            min="1"
                            wire:change="updateQuantity('{{ $item['id'] }}', $event.target.value)"
                            value="{{ $item['quantity'] }}"
                            class="w-16 border rounded px-1 text-center"
                        >
                    </div>
                    <div class="text-sm text-gray-600">
                        Couleur: {{ $item['attributes']['color'] ?? 'N/A' }} <br>
                        Taille: {{ $item['attributes']['size'] ?? 'N/A' }}
                    </div>
                </div>
            </div>

            {{-- Bouton Supprimer --}}
            <button
                wire:click="removeItem('{{ $item['id'] }}')"
                class="text-red-500 hover:text-red-700"
                title="Supprimer"
            >
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-5 h-5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
            </button>
        </li>

                @endforeach
            </ul>

            {{-- Total --}}
            <div class="font-bold mt-4 mb-6">
                Total: {{ \Darryldecode\Cart\Facades\CartFacade::getTotal() }} Dhs
            </div>

            {{-- Boutons --}}
            <div class="flex flex-col gap-2">
                {{-- Acheter uniquement les produits cochés --}}
                <button
                    wire:click.prevent="goToCheckout"
                    class="block text-center bg-yellow-900 text-white px-4 py-0.5 rounded hover:bg-yellow-600"
                >
                    Acheter maintenant
                </button>
            </div>
        @endif
    </div>

    <!-- Bouton fermer en bas -->
    <button
        class="mt-4 text-red-600"
        @click="openCart = false"
    >
        Fermer
    </button>
</div>
