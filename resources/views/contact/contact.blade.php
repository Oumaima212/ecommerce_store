@extends('layouts.app')

@section('content')
@if(session('success'))
    <div class="bg-green-100 text-green-800 p-4 mt-4 rounded-lg max-w-2xl mx-auto shadow">
        {{ session('success') }}
    </div>
@endif
<div class="bg-yellow-700 h-16 ">
</div>
<div class="max-w-7xl mx-auto py-12 px-4 lg:px-8">


    <!-- Titre -->
    <h1 class="text-4xl lg:text-5xl font-extrabold text-center mb-12 text-yellow-700">Contactez-nous</h1>

    <div class="flex flex-col lg:flex-row gap-12">

        <!-- Colonne gauche : images -->
        <div class="lg:w-1/2 flex flex-wrap justify-center gap-4">
            <img src="{{ asset('images/beldi.png') }}"
                 alt="Image 1"
                 class="w-32 sm:w-36 md:w-40 h-64 object-cover rounded-lg shadow-lg hover:scale-105 transition-transform duration-300">
            <img src="{{ asset('images/cookies.jpg') }}"
                 alt="Image 2"
                 class="w-32 sm:w-36 md:w-40 h-64 object-cover rounded-lg shadow-lg hover:scale-105 transition-transform duration-300">
            <img src="{{ asset('images/donuts.jpg') }}"
                 alt="Image 3"
                 class="w-32 sm:w-36 md:w-40 h-64 object-cover rounded-lg shadow-lg hover:scale-105 transition-transform duration-300">
            <img src="{{ asset('images/tarte_fruits.jpg') }}"
                 alt="Image 1"
                 class="w-32 sm:w-36 md:w-40 h-64 object-cover rounded-lg shadow-lg hover:scale-105 transition-transform duration-300">
            <img src="{{ asset('images/tiramisu.jpg') }}"
                 alt="Image 2"
                 class="w-32 sm:w-36 md:w-40 h-64 object-cover rounded-lg shadow-lg hover:scale-105 transition-transform duration-300">
            <img src="{{ asset('images/sale.png') }}"
                 alt="Image 3"
                 class="w-32 sm:w-36 md:w-40 h-64 object-cover rounded-lg shadow-lg hover:scale-105 transition-transform duration-300">
        </div>

        <!-- Colonne droite : formulaire -->
        <div class="lg:w-1/2 bg-white p-8 rounded-xl shadow-lg">
            <h2 class="text-2xl font-bold mb-6 text-gray-700 text-center">Envoyez-nous un message</h2>
            @include('components.contact-form')
        </div>

    </div>
</div>

<!-- Optionnel : background décoratif -->
<div class="fixed inset-0 -z-10">
    <div class="bg-gradient-to-br from-yellow-50 via-white to-yellow-50 h-full w-full"></div>
</div>

@endsection
