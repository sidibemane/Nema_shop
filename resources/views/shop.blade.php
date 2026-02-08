@extends('layouts.app')

@section('title', "Boutique - Nema's Shop")

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-4xl font-bold mb-4">Notre Boutique</h1>
        <p class="text-gray-600">Découvrez tous nos articles de mode</p>
    </div>

    <!-- Search and Filter -->
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <form method="GET" action="{{ route('shop') }}" 
          class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">

        <!-- Recherche -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Rechercher</label>
            <input type="text" 
                   name="search" 
                   value="{{ request('search') }}" 
                   placeholder="Nom du produit..." 
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg 
                          focus:ring-2 focus:ring-purple-500 focus:border-transparent">
        </div>

        <!-- Catégorie -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Catégorie *</label>
            <select name="category_id" required 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg 
                           focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                <option value="">Sélectionner une catégorie</option>
                <option value="pantalon" {{ old('category_id') == 'pantalon' ? 'selected' : '' }}>Pantalon</option>
                <option value="chemise" {{ old('category_id') == 'chemise' ? 'selected' : '' }}>Chemise</option>
                <option value="lacoste" {{ old('category_id') == 'lacoste' ? 'selected' : '' }}>Lacoste</option>
                <option value="robe" {{ old('category_id') == 'robe' ? 'selected' : '' }}>Robe</option>
                <option value="jupe" {{ old('category_id') == 'jupe' ? 'selected' : '' }}>Jupe</option>
                <option value="tshirt" {{ old('category_id') == 'tshirt' ? 'selected' : '' }}>T-shirt</option>
                <option value="vetement_traditionnel" {{ old('category_id') == 'vetement_traditionnel' ? 'selected' : '' }}>Vêtement traditionnel</option>
            </select>
            @error('category_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Bouton -->
        <div>
            <button type="submit" 
                    class="w-full gradient-bg text-white px-6 py-2 rounded-lg hover:opacity-90 transition">
                <i class="fas fa-search mr-2"></i> Rechercher
            </button>
        </div>

    </form>
</div>

    <!-- Products Grid -->
    @if($products->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            @foreach($products as $product)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover-scale">
                    <a href="{{ route('product.show', $product->slug) }}">
                        <div class="relative">
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-64 object-cover">
                            @if($product->is_promo)
                                <span class="absolute top-2 right-2 bg-red-500 text-white px-3 py-1 rounded-full text-sm font-bold">
                                    PROMO
                                </span>
                            @endif
                        </div>
                    </a>

                    <div class="p-4">
                        <a href="{{ route('product.show', $product->slug) }}">
                            <h3 class="font-bold text-lg mb-2 hover:text-purple-600">{{ $product->name }}</h3>
                        </a>
                        
                        <p class="text-gray-600 text-sm mb-3">{{ $product->category->name }}</p>

                        <!-- Rating -->
                        <div class="flex items-center mb-3">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star {{ $i <= $product->rating ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                            @endfor
                            <span class="text-sm text-gray-600 ml-2">({{ $product->rating }})</span>
                        </div>

                        <!-- Price -->
                        <div class="mb-4">
                            @if($product->is_promo)
                                <div class="flex items-center space-x-2">
                                    <span class="text-gray-400 line-through">{{ number_format($product->old_price, 0, ',', ' ') }} FCFA</span>
                                    <span class="text-2xl font-bold text-purple-600">{{ number_format($product->price, 0, ',', ' ') }} FCFA</span>
                                </div>
                            @else
                                <span class="text-2xl font-bold text-purple-600">{{ number_format($product->price, 0, ',', ' ') }} FCFA</span>
                            @endif
                        </div>

                        <!-- Add to Cart -->
                        <form method="POST" action="{{ route('cart.add', $product) }}">
                            @csrf
                            <button type="submit" class="w-full gradient-bg text-white py-2 rounded-lg hover:opacity-90 transition">
                                <i class="fas fa-shopping-cart mr-2"></i> Ajouter au panier
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $products->links() }}
        </div>
    @else
        <div class="text-center py-12">
            <i class="fas fa-search text-6xl text-gray-300 mb-4"></i>
            <p class="text-xl text-gray-600">Aucun produit trouvé</p>
        </div>
    @endif
</div>
@endsection