<div x-data="{ mobileMenu: false, cartOpen: false, searchOpen: false }">
    <!-- header 1 -->
    <div class="bg-yellow-700 h-8 flex items-center relative overflow-hidden">
        <!-- Texte défilant -->
        <p class="whitespace-nowrap animate-marquee text-sm text-white">
            <span class="mx-10">Bienvenue dans notre pâtisserie artisanale à Agadir</span>
            <span class="mx-10">Délices sucrés et salés, fraîcheur garantie chaque jour</span>
            <span class="mx-10">Ouverts tous les jours de 6h à 23h pour satisfaire vos envies gourmandes</span>
        </p>
    </div>

    <!-- nav -->
    <nav class="absolute top-3 left-0 w-full bg-transparent z-50 p-4 flex justify-between items-center">
        <!-- Logo -->
        <div class="flex items-center space-x-8">
            <img class="w-24 h-auto" src="{{ asset('images/logo.png') }}" alt="logo" />
            <!-- Navigation links -->
            <ul class="hidden md:flex space-x-6 text-white font-semibold absolute left-1/2 transform -translate-x-1/2">
                <li><a href="/" class="hover:text-[#fdf2dc]">Accueil</a></li>
                <li><a href="/mai_dlices" class="hover:text-[#fdf2dc]">Mai & Délices</a></li>
                <li><a href="/products" class="hover:text-[#fdf2dc]">Nos Produits</a></li>
                <li><a href="/contact" class="hover:text-[#fdf2dc]">Contact</a></li>
            </ul>
        </div>

        <!-- Panier & recherche -->
        <div class="flex items-center space-x-4" x-data="{ cartOpen: false, searchOpen: false }">
            <!-- Recherche -->
            <form method="GET" action="{{ route('product.search') }}">
                <div class="relative">
                    <button @click="searchOpen = !searchOpen" type="button" class="text-gray-400 hover:text-gray-600">
                        <!-- Icone recherche -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M21 21l-4.35-4.35m0 0a7 7 0 11-9.9-9.9 7 7 0 019.9 9.9z" />
                        </svg>
                    </button>

                    <div x-show="searchOpen" @click.away="searchOpen = false"
                         class="absolute right-0 mt-2 w-64 bg-white shadow-lg rounded p-2 z-50">
                        <input type="text" name="q" placeholder="Recherche..."
                               class="w-full border border-gray-300 rounded px-3 py-1 focus:outline-none focus:ring-2 focus:ring-blue-600" />
                    </div>
                </div>
            </form>

            <!-- Panier -->
            <button @click="$dispatch('cart-open')" class="text-gray-600 hover:text-blue-600 relative">
                🛒
                <span class="text-[#fdf2dc] text-xs rounded-full px-1 absolute -top-2 -right-2" wire:poll.visible>
                    ({{ $count }})
                </span>
            </button>

            <!-- Menu Mobile -->
            <button @click="mobileMenu = !mobileMenu" class="md:hidden text-gray-600 hover:text-blue-600 focus:outline-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
    </nav>

    <!-- Menu Mobile -->
    <div x-show="mobileMenu" class="md:hidden space-y-2 bg-white shadow p-4">
        <a href="/" class="block text-sm text-gray-700 hover:text-blue-600">Accueil</a>
        <a href="/products" class="block text-sm text-gray-700 hover:text-blue-600">Produits</a>
        <a href="/collections" class="block text-sm text-gray-700 hover:text-blue-600">Collections</a>
        <a href="/contact" class="block text-sm text-gray-700 hover:text-blue-600">Contact</a>
    </div>
</div>


