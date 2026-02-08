@extends('layouts.app')

@section('title', "Paiement - Nema's Shop")

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-4xl font-bold mb-8">Finaliser la commande</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Checkout Form -->
        <div class="lg:col-span-2">
            <form method="POST" action="{{ route('order.store') }}" class="bg-white rounded-lg shadow-md p-6">
                @csrf

                <h2 class="text-2xl font-bold mb-6">Informations de livraison</h2>

                <!-- Customer Name -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nom complet *</label>
                    <input type="text" name="customer_name" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    @error('customer_name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Customer Phone -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Numéro de téléphone *</label>
                    <input type="tel" name="customer_phone" required placeholder="+221 77 123 45 67" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    @error('customer_phone')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Customer Email -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email (optionnel)</label>
                    <input type="email" name="customer_email" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    @error('customer_email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Delivery Address -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Adresse de livraison *</label>
                    <textarea name="delivery_address" required rows="3" placeholder="Quartier, rue, indication..." class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"></textarea>
                    @error('delivery_address')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <h2 class="text-2xl font-bold mb-6 mt-8">Mode de paiement</h2>

                <!-- Payment Methods -->
                <div class="space-y-4">
                    <!-- Wave -->
                    <label class="flex items-center p-4 border-2 border-gray-300 rounded-lg cursor-pointer hover:border-purple-500 transition">
                        <input type="radio" name="payment_method" value="wave" required class="w-5 h-5 text-purple-600">
                        <div class="ml-4 flex-1">
                            <div class="flex items-center">
                                <span class="font-bold text-lg">Wave</span>
                                <i class="fas fa-mobile-alt ml-2 text-blue-500"></i>
                            </div>
                            <p class="text-sm text-gray-600">Paiement mobile sécurisé</p>
                        </div>
                    </label>

                    <!-- Orange Money -->
                    <label class="flex items-center p-4 border-2 border-gray-300 rounded-lg cursor-pointer hover:border-purple-500 transition">
                        <input type="radio" name="payment_method" value="orange_money" class="w-5 h-5 text-purple-600">
                        <div class="ml-4 flex-1">
                            <div class="flex items-center">
                                <span class="font-bold text-lg">Orange Money</span>
                                <i class="fas fa-mobile-alt ml-2 text-orange-500"></i>
                            </div>
                            <p class="text-sm text-gray-600">Paiement mobile sécurisé</p>
                        </div>
                    </label>

                    <!-- Card -->
                    <label class="flex items-center p-4 border-2 border-gray-300 rounded-lg cursor-pointer hover:border-purple-500 transition">
                        <input type="radio" name="payment_method" value="card" class="w-5 h-5 text-purple-600">
                        <div class="ml-4 flex-1">
                            <div class="flex items-center">
                                <span class="font-bold text-lg">Carte bancaire</span>
                                <i class="fas fa-credit-card ml-2 text-green-500"></i>
                            </div>
                            <p class="text-sm text-gray-600">Paiement par carte Visa/Mastercard</p>
                        </div>
                    </label>
                </div>

                @error('payment_method')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror

                <!-- Info Box -->
                <div class="bg-purple-50 border border-purple-200 rounded-lg p-4 mt-6">
                    <div class="flex">
                        <i class="fas fa-info-circle text-purple-600 text-xl mt-1"></i>
                        <div class="ml-3">
                            <p class="text-sm text-gray-700">
                                Après validation, vous serez contacté au numéro fourni pour confirmer votre commande et organiser la livraison.
                                Pour toute question, appelez-nous au <strong>+221 77 123 45 67</strong>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full gradient-bg text-white py-4 rounded-lg font-bold text-lg hover:opacity-90 transition mt-6">
                    <i class="fas fa-check-circle mr-2"></i> Valider ma commande
                </button>
            </form>
        </div>

        <!-- Order Summary -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6 sticky top-20">
                <h2 class="text-2xl font-bold mb-6">Récapitulatif</h2>
                
                <div class="space-y-3 mb-6">
                    @foreach($cartItems as $item)
                        <div class="flex items-center space-x-3">
                            <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-16 h-16 object-cover rounded">
                            <div class="flex-1">
                                <p class="font-medium">{{ $item->product->name }}</p>
                                <p class="text-sm text-gray-600">Quantité: {{ $item->quantity }}</p>
                            </div>
                            <span class="font-bold">{{ number_format($item->product->price * $item->quantity, 0, ',', ' ') }} FCFA</span>
                        </div>
                    @endforeach
                </div>

                <div class="border-t pt-4">
                    <div class="flex justify-between text-xl font-bold mb-4">
                        <span>Total</span>
                        <span class="text-purple-600">{{ number_format($total, 0, ',', ' ') }} FCFA</span>
                    </div>
                </div>

                <div class="bg-gray-50 rounded-lg p-4">
                    <h3 class="font-bold mb-2">Livraison</h3>
                    <p class="text-sm text-gray-600">Les frais de livraison seront confirmés lors de l'appel de confirmation</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection