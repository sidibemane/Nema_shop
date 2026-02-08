@extends('layouts.app')

@section('title', "Mon Panier - Nema's Shop")

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-4xl font-bold mb-8">Mon Panier</h1>

    @if($cartItems->count() > 0)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Cart Items -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-md">
                    @foreach($cartItems as $item)
                        <div class="flex items-center p-6 border-b last:border-b-0">
                            <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-24 h-24 object-cover rounded-lg">
                            
                            <div class="flex-1 ml-6">
                                <h3 class="font-bold text-lg mb-2">{{ $item->product->name }}</h3>
                                <p class="text-gray-600 mb-2">{{ $item->product->category->name }}</p>
                                <p class="text-xl font-bold text-purple-600">{{ number_format($item->product->price, 0, ',', ' ') }} FCFA</p>
                            </div>

                            <div class="flex items-center space-x-4">
                                <!-- Quantity -->
                                <form method="POST" action="{{ route('cart.update', $item) }}" class="flex items-center">
                                    @csrf
                                    @method('PATCH')
                                    <select name="quantity" onchange="this.form.submit()" class="border border-gray-300 rounded-lg px-3 py-2">
                                        @for($i = 1; $i <= min(10, $item->product->stock); $i++)
                                            <option value="{{ $i }}" {{ $item->quantity == $i ? 'selected' : '' }}>{{ $i }}</option>
                                        @endfor
                                    </select>
                                </form>

                                <!-- Remove -->
                                <form method="POST" action="{{ route('cart.remove', $item) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700">
                                        <i class="fas fa-trash text-xl"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-md p-6 sticky top-20">
                    <h2 class="text-2xl font-bold mb-6">Résumé de la commande</h2>
                    
                    <div class="space-y-3 mb-6">
                        @foreach($cartItems as $item)
                            <div class="flex justify-between text-gray-700">
                                <span>{{ $item->product->name }} (x{{ $item->quantity }})</span>
                                <span>{{ number_format($item->product->price * $item->quantity, 0, ',', ' ') }} FCFA</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="border-t pt-4 mb-6">
                        <div class="flex justify-between text-xl font-bold">
                            <span>Total</span>
                            <span class="text-purple-600">{{ number_format($total, 0, ',', ' ') }} FCFA</span>
                        </div>
                    </div>

                    <a href="{{ route('checkout') }}" class="block w-full gradient-bg text-white text-center py-3 rounded-lg font-bold hover:opacity-90 transition">
                        <i class="fas fa-check-circle mr-2"></i> Valider la commande
                    </a>

                    <a href="{{ route('shop') }}" class="block w-full text-center text-purple-600 py-3 mt-3 hover:underline">
                        <i class="fas fa-arrow-left mr-2"></i> Continuer mes achats
                    </a>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-16">
            <i class="fas fa-shopping-cart text-6xl text-gray-300 mb-6"></i>
            <h2 class="text-2xl font-bold mb-4">Votre panier est vide</h2>
            <p class="text-gray-600 mb-8">Découvrez nos produits et ajoutez-les à votre panier</p>
            <a href="{{ route('shop') }}" class="inline-block gradient-bg text-white px-8 py-3 rounded-lg font-bold hover:opacity-90 transition">
                <i class="fas fa-shopping-bag mr-2"></i> Voir la boutique
            </a>
        </div>
    @endif
</div>
@endsection