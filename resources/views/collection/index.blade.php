@extends('layouts.app')

@section('content')
<!-- Slider -->
<div class="relative h-64 sm:h-80 md:h-[400px] lg:h-[500px] overflow-hidden">
    <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ asset('images/slider5.jpg') }}')">
        <div class="bg-black bg-opacity-50 h-full flex items-center justify-center">
            <h2 class="text-xl sm:text-2xl md:text-3xl lg:text-4xl text-white font-bold text-center px-4 animate-typewriter">
                Mai & Délices
            </h2>
        </div>
    </div>
</div>

<!-- Qui sommes-nous ? -->
<section class="py-16 ">
    <div class="max-w-6xl mx-auto px-4 flex flex-col md:flex-row items-center gap-8">
        <!-- Texte à gauche avec animation machine à écrire -->
        <div class="md:w-1/2 overflow-hidden">
            <div class="typewriter">
                <h2 class="text-3xl font-bold mb-4 text-yellow-700">Qui sommes-nous ?</h2>
                <p class="text-gray-700 mb-4">
                    Mai & Délices est une pâtisserie artisanale fondée en 1999 à Agadir.
                    <br>Depuis plus de 25 ans, nous proposons des créations sucrées et salées,<br> réalisées avec des ingrédients frais et de qualité.
                </p>
                <p class="text-gray-700">
                    Notre passion pour la pâtisserie nous pousse à innover chaque jour,<br> tout en respectant les recettes traditionnelles.
                    <br>
                    Ouverts de 6h du matin jusqu’à 23h, nous vous accueillons pour partager <br>un moment gourmand à tout moment de la journée.
                </p>
            </div>
        </div>

      <!-- Image à droite -->
        <div class="md:w-1/2 flex justify-center">
        <img src="{{ asset('images/patisserie3.jpg') }}" alt="Pâtisserie Mai & Délices" class="w-3/4 md:w-2/3 rounded-lg shadow-[10px_6px_4px_rgba(180,83,9,0.5)]">
        </div>

    </div>

</section>
<!-- Nos Chefs -->
<section class="py-16 bg-yellow-700">
    <div class="max-w-6xl mx-auto px-4 flex flex-col md:flex-row items-center gap-8">
        <!-- Photos des chefs à gauche -->
        <div class="md:w-1/2 flex flex-col gap-4">
            <div class="flex gap-4">
                <!-- Chef 1 -->
                <div class="relative w-32 h-[320px] rounded-lg overflow-hidden shadow-lg group">
                    <img src="{{ asset('images/chef1.jpg') }}" alt="Chef 1" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <span class="text-white font-bold text-center">Chef Amina</span>
                    </div>
                </div>

                <!-- Chef 2 -->
                <div class="relative w-32 h-[240px] rounded-lg overflow-hidden shadow-lg group">
                    <img src="{{ asset('images/chef3.jpg') }}" alt="Chef 2" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <span class="text-white font-bold text-center">Chef Youssef</span>
                    </div>
                </div>

                <!-- Chef 3 -->
                <div class="relative w-32 h-[280px] rounded-lg overflow-hidden shadow-lg group">
                    <img src="{{ asset('images/chef2.jpg') }}" alt="Chef 3" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <span class="text-white font-bold text-center">Chef Sara</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Description à droite -->
        <div class="md:w-1/2">
            <h2 class="text-3xl font-bold mb-4 text-[#fdf2dc] relative inline-block group">
            Nos Chefs
            <span class="absolute left-0 -bottom-1 w-0 h-[2px] bg-[#fdf2dc] transition-all duration-500 group-hover:w-full"></span>
            </h2>

            <p class="text-white mb-4">
                Chef Amina est notre experte en pâtisserie sucrée. Elle crée des desserts raffinés et innovants tout en respectant les recettes traditionnelles.
            </p>
            <p class="text-white mb-4">
                Chef Youssef se spécialise dans les créations salées. Avec plus de 15 ans d'expérience, il garantit des plats savoureux et une présentation impeccable.
            </p>
            <p class="text-white">
                Chef Sara est notre spécialiste des viennoiseries et créations originales. Sa passion et sa créativité apportent une touche unique à chaque pâtisserie.
            </p>
        </div>

    </div>
</section>
<!-- Avis des clients -->
<section class="py-16 bg-gradient-to-r from-yellow-700 via-white to-white animate-bg">
    <div class="max-w-6xl mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold mb-4 text-yellow-900 relative inline-block group">
            Avis de nos clients
            <span class="absolute left-0 -bottom-1 w-0 h-[2px] bg-yellow-900 transition-all duration-500 group-hover:w-full"></span>
        </h2>
        <p class="text-gray-700 mb-12">
            Découvrez ce que nos clients pensent de nos pâtisseries artisanales. Votre satisfaction est notre priorité !
        </p>
        <!-- Grid des avis -->
        <div class="grid gap-8 md:grid-cols-3">
            <!-- Avis 1 -->
            <div class="bg-white rounded-lg shadow-lg p-6 flex flex-col items-center transform transition duration-300 hover:scale-105 hover:shadow-[0_0px_10px_rgba(180,83,9,0.6)]">
                <img src="{{ asset('images/client2.png') }}" alt="Client 1" class="w-20 h-20 rounded-full mb-4 object-cover">
                <p class="text-gray-700 mb-4 text-center">
                    “Les pâtisseries sont délicieuses et toujours fraîches. Je recommande vivement Mai & Délices !”
                </p>
                <span class="font-bold text-yellow-700">Fatima L.</span>
            </div>

            <!-- Avis 2 -->
            <div class="bg-white rounded-lg shadow-lg p-6 flex flex-col items-center transform transition duration-300 hover:scale-105 hover:shadow-[0px_0px_10px_rgba(180,83,9,0.6)]">
                <img src="{{ asset('images/client1.png') }}" alt="Client 2" class="w-20 h-20 rounded-full mb-4 object-cover">
                <p class="text-gray-700 mb-4 text-center">
                    “Service impeccable et desserts exquis. Une vraie expérience gourmande !”
                </p>
                <span class="font-bold text-yellow-700">Youssef M.</span>
            </div>

            <!-- Avis 3 -->
            <div class="bg-white rounded-lg shadow-lg p-6 flex flex-col items-center transform transition duration-300 hover:scale-105 hover:shadow-[0_0px_10px_rgba(180,83,9,0.6)]">
                <img src="{{ asset('images/client3.png') }}" alt="Client 3" class="w-20 h-20 rounded-full mb-4 object-cover">
                <p class="text-gray-700 mb-4 text-center">
                    “J’adore la créativité et la présentation des pâtisseries. Toujours un plaisir de venir ici !”
                </p>
                <span class="font-bold text-yellow-700">Sara B.</span>
            </div>
        </div>
    </div>
</section>




@endsection
