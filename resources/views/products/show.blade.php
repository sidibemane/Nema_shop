@extends('layouts.app')

@section('title', $product->name . " - Nema's Shop")

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Breadcrumb -->
    <nav class="flex mb-8" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="{{ route('home') }}" class="text-gray-700 hover:text-purple-600">
                    <i class="fas fa-home mr-2"></i> Accueil
                </a>
            </li>
            <li>
                <div class="flex items-center">
                    <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                    <a href="{{ route('shop') }}" class="text-gray-700 hover:text-purple-600">Boutique</a>
                </div>
            </li>
            <li>
                <div class="flex items-center">
                    <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                    <span class="text-gray-500">{{ $product->name }}</span>
                </div>
            </li>
        </ol>
    </nav>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
        <!-- Product Image -->
        <div>
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-auto">
            </div>
        </div>

        <!-- Product Info -->
        <div>
            <!-- Category -->
            <div class="mb-4">
                <span class="inline-block bg-purple-100 text-purple-600 px-4 py-1 rounded-full text-sm font-medium">
                    {{ $product->category->name }}
                </span>
                @if($product->is_promo)
                    <span class="inline-block bg-red-500 text-white px-4 py-1 rounded-full text-sm font-bold ml-2">
                        PROMO
                    </span>
                @endif
            </div>

            <!-- Product Name -->
            <h1 class="text-4xl font-bold mb-4">{{ $product->name }}</h1>

            <!-- Rating -->
            <div class="flex items-center mb-6">
                @for($i = 1; $i <= 5; $i++)
                    <i class="fas fa-star text-2xl {{ $i <= $product->rating ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                @endfor
                <span class="text-lg text-gray-600 ml-3">({{ $product->rating }} / 5)</span>
            </div>

            <!-- Price -->
            <div class="mb-6">
                @if($product->is_promo)
                    <div class="flex items-center space-x-4">
                        <span class="text-2xl text-gray-400 line-through">{{ number_format($product->old_price, 0, ',', ' ') }} FCFA</span>
                        <span class="text-4xl font-bold text-purple-600">{{ number_format($product->price, 0, ',', ' ') }} FCFA</span>
                        <span class="bg-red-500 text-white px-3 py-1 rounded-full text-sm font-bold">
                            -{{ round((($product->old_price - $product->price) / $product->old_price) * 100) }}%
                        </span>
                    </div>
                @else
                    <span class="text-4xl font-bold text-purple-600">{{ number_format($product->price, 0, ',', ' ') }} FCFA</span>
                @endif
            </div>

            <!-- Stock Status -->
            <div class="mb-6">
                @if($product->stock > 0)
                    <span class="text-green-600 font-medium">
                        <i class="fas fa-check-circle mr-2"></i> En stock ({{ $product->stock }} disponibles)
                    </span>
                @else
                    <span class="text-red-600 font-medium">
                        <i class="fas fa-times-circle mr-2"></i> Rupture de stock
                    </span>
                @endif
            </div>

            <!-- Description -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold mb-4">Description</h2>
                <div class="text-gray-700 leading-relaxed">
                    {{ $product->description }}
                </div>
            </div>

            <!-- Add to Cart -->
            @if($product->stock > 0)
                <form method="POST" action="{{ route('cart.add', $product) }}" class="mb-8">
                    @csrf
                    <button type="submit" class="w-full md:w-auto gradient-bg text-white px-8 py-4 rounded-lg hover:opacity-90 transition text-lg font-bold">
                        <i class="fas fa-shopping-cart mr-2"></i> Ajouter au panier
                    </button>
                </form>
            @endif

            <!-- Additional Info -->
            <div class="bg-gray-100 rounded-lg p-6">
                <h3 class="font-bold mb-4 text-lg">Informations supplémentaires</h3>
                <ul class="space-y-2 text-gray-700">
                    <li><i class="fas fa-truck text-purple-600 mr-2"></i> Livraison disponible à Dakar</li>
                    <li><i class="fas fa-shield-alt text-purple-600 mr-2"></i> Qualité garantie</li>
                    <li><i class="fas fa-phone text-purple-600 mr-2"></i> Contactez-nous: +221 77 123 45 67</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
        <div class="mt-16">
            <h2 class="text-3xl font-bold mb-8">Produits similaires</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedProducts as $related)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover-scale">
                        <a href="{{ route('product.show', $related->slug) }}">
                            <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->name }}" class="w-full h-48 object-cover">
                        </a>
                        <div class="p-4">
                            <a href="{{ route('product.show', $related->slug) }}">
                                <h3 class="font-bold mb-2 hover:text-purple-600">{{ $related->name }}</h3>
                            </a>
                            <div class="flex items-center mb-2">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star text-sm {{ $i <= $related->rating ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                                @endfor
                            </div>
                            <span class="text-xl font-bold text-purple-600">{{ number_format($related->price, 0, ',', ' ') }} FCFA</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection