@extends('layouts.app')

@section('content')
<div class="mx-auto">
    <div class="relative h-80 sm:h-96 md:h-[400px] lg:h-[80px] overflow-hidden">
        <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ asset($collection->image) }}')">
            <div class="bg-black bg-opacity-50 h-full flex items-center justify-center">
            </div>
        </div>
    </div>
</div>

    <section class="py-6 bg-[#fff8e7] rounded-xl p-4">
        <div class="flex items-center justify-center mb-6 mt-10">
            <div class="flex-grow h-px bg-yellow-700"></div>
            <h2 class="text-2xl text-yellow-700 font-bold px-4 text-center whitespace-nowrap">{{ $collection->name }}</h2>
            <div class="flex-grow h-px bg-yellow-700"></div>
        </div>
        <div class="grid gap-8 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
            @foreach ($collection->products as $product)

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
        @if($collection->products instanceof \Illuminate\Pagination\LengthAwarePaginator)
            <div class="mt-8 text-center">
                {{ $collection->products->links() }}
            </div>
        @endif
    </section>
</div>
@endsection
