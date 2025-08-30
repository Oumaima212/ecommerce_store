@extends('layouts.app')

@section('content')
        <div class="relative h-64 sm:h-80 md:h-[400px] lg:h-[560px] overflow-hidden"
            x-data="{
                slides: [
                    { image: '{{ asset('images/slider1.jpeg') }}', title: 'Savourez nos délicieuses pâtisseries fraîches' },
                    { image: '{{ asset('images/slider2.jpeg') }}', title: 'Des douceurs pour toutes vos envies' },
                    { image: '{{ asset('images/slider3.jpeg') }}', title: 'Livraison rapide de gâteaux partout au Maroc' }

                ],
                activeSlide: 0,
                next() { this.activeSlide = (this.activeSlide + 1) % this.slides.length },
                prev() { this.activeSlide = (this.activeSlide - 1 + this.slides.length) % this.slides.length }
            }"
            x-init="setInterval(() => next(), 3000)"
        >

            <!-- Slides -->
            <template x-for="(slide, index) in slides" :key="index">
                <div x-show="activeSlide === index"
                    class="absolute inset-0 bg-cover bg-center transition-all duration-500"
                    :style="`background-image: url(${slide.image})`">
                    <div class="bg-black bg-opacity-50 h-full flex items-center justify-center">
                        <h2 class="text-xl sm:text-2xl md:text-3xl lg:text-4xl text-white font-bold text-center px-4" x-text="slide.title"></h2>
                    </div>
                </div>
            </template>

            <!-- Buttons -->
            <button @click="prev" class="absolute left-4 top-1/2 transform -translate-y-1/2 text-white mx-0 rounded-full shadow">
                ‹
            </button>
            <button @click="next" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-white mx-0 rounded-full shadow">
                ›
            </button>

        </div>


@include('components.collection-grid')



    <section class="py-10 px-4 bg-yellow-700">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="text-3xl font-bold mb-4 text-[#fdf2dc] relative inline-block group">
                Notre Engagement
                <span class="absolute left-0 -bottom-1 w-0 h-[2px] bg-[#fdf2dc] transition-all duration-500 group-hover:w-full"></span>
            </h2>
            <p class="text-white leading-relaxed mb-4">
                Chez Mai & Délices, nous nous engageons à offrir des produits frais et de qualité, réalisés avec passion et créativité.
                Chaque gâteau, chaque pâtisserie est confectionné avec soin pour ravir vos papilles.
            </p>
            <p class="text-white leading-relaxed mb-4">
                Notre équipe de chefs talentueux veille à l’innovation tout en respectant les recettes traditionnelles,
                pour faire de chaque dégustation un moment unique.
            </p>
            <p class="text-white leading-relaxed">
                Ouverts tous les jours de 6h à 23h à Agadir, nous vous accueillons pour partager votre amour des douceurs sucrées et salées.
            </p>
        </div>
    </section>

    <section class="py-16 bg-[#fdf2dc]">
        <div class="max-w-6xl mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center">

                <!-- Livraison rapide -->
                <div class="flex flex-col items-center">
                    <div class="w-20 h-20 flex items-center justify-center rounded-full border-2 border-yellow-700 mb-4">
                        <i class="fas fa-shipping-fast text-yellow-700 text-3xl"></i>
                    </div>
                    <h3 class="font-bold text-lg text-gray-800">Livraison rapide</h3>
                    <p class="text-gray-600 text-sm">Recevez vos douceurs en moins de 3h.</p>
                </div>

                <!-- Click & Collect -->
                <div class="flex flex-col items-center">
                    <div class="w-20 h-20 flex items-center justify-center rounded-full border-2 border-yellow-700 mb-4">
                        <i class="fas fa-store text-yellow-700 text-3xl"></i>
                    </div>
                    <h3 class="font-bold text-lg text-gray-800">Click & Collect</h3>
                    <p class="text-gray-600 text-sm">Commandez en ligne et récupérez en boutique.</p>
                </div>

                <!-- Paiement sécurisé -->
                <div class="flex flex-col items-center">
                    <div class="w-20 h-20 flex items-center justify-center rounded-full border-2 border-yellow-700 mb-4">
                        <i class="fas fa-lock text-yellow-700 text-3xl"></i>
                    </div>
                    <h3 class="font-bold text-lg text-gray-800">Paiement sécurisé</h3>
                    <p class="text-gray-600 text-sm">Vos achats protégés en toute confiance.</p>
                </div>

                <!-- Service client -->
                <div class="flex flex-col items-center">
                    <div class="w-20 h-20 flex items-center justify-center rounded-full border-2 border-yellow-700 mb-4">
                        <i class="fas fa-headset text-yellow-700 text-3xl"></i>
                    </div>
                    <h3 class="font-bold text-lg text-gray-800">Service Clients</h3>
                    <p class="text-gray-600 text-sm">Disponible 7j/7 pour vos demandes.</p>
                </div>

            </div>
        </div>
    </section>


<section class="py-16 bg-yellow-700">
    <div class="max-w-6xl mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold mb-6 text-[#fdf2dc]">📍 Notre Localisation</h2>
        <p class="text-white mb-8">
            Retrouvez notre pâtisserie et venez déguster nos spécialités directement sur place !
        </p>

        <!-- Google Map -->
        <div class="w-full h-96 rounded-lg overflow-hidden shadow-lg">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3224.186235329469!2d-7.589843384730893!3d33.57311098074002!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xda7d31efc12345%3A0x123456789abcdef!2sAgadir!5e0!3m2!1sfr!2sma!4v1692093456789"
                width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>
</section>
<br>

@endsection
