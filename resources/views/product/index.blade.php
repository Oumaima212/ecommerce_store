@extends('layouts.app')

@section('content')

<div class="relative h-64 sm:h-80 md:h-[400px] lg:h-[500px] overflow-hidden">
    <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ asset('images/products.png') }}')">
        <div class="bg-black bg-opacity-50 h-full flex items-center justify-center">
            <h2 class="text-xl sm:text-2xl md:text-3xl lg:text-4xl text-white font-bold text-center px-4 animate-typewriter">
                Nos Produits
            </h2>
        </div>
    </div>
</div>
@include('components.collection-grid')
@livewire('product-list', ['showPagination' => true])

@endsection
