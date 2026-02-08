@extends('layouts.app')

@section('title', "Commande Confirmée - Nema's Shop")

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white rounded-lg shadow-lg p-8 md:p-12 text-center">
        <!-- Success Icon -->
        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-check text-green-500 text-4xl"></i>
        </div>

        <h1 class="text-3xl md:text-4xl font-bold mb-4">Commande validée avec succès!</h1>
        <p class="text-xl text-gray-600 mb-8">Merci pour votre confiance {{ $order->customer_name }}</p>

        <!-- Order Number -->
        <div class="bg-purple-50 border-2 border-purple-200 rounded-lg p-6 mb-8">
            <p class="text-sm text-gray-600 mb-2">Numéro de commande</p>
            <p class="text-3xl font-bold text-purple-600">{{ $order->order_number }}</p>
        </div>

        <!-- Order Details -->
        <div class="text-left mb-8">
            <h2 class="text-2xl font-bold mb-4">Détails de votre commande</h2>
            
            <div class="bg-gray-50 rounded-lg p-6 space-y-3">
                <div class="flex justify-between">
                    <span class="text-gray-600">Téléphone:</span>
                    <span class="font-medium">{{ $order->customer_phone }}</span>
                </div>
                @if($order->customer_email)
                <div class="flex justify-between">
                    <span class="text-gray-600">Email:</span>
                    <span class="font-medium">{{ $order->customer_email }}</span>
                </div>
                @endif
                <div class="flex justify-between">
                    <span class="text-gray-600">Adresse de livraison:</span>
                    <span class="font-medium text-right">{{ $order->delivery_address }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Mode de paiement:</span>
                    <span class="font-medium">
                        @if($order->payment_method == 'wave')
                            Wave
                        @elseif($order->payment_method == 'orange_money')
                            Orange Money
                        @else
                            Carte bancaire
                        @endif
                    </span>
                </div>
                <div class="flex justify-between text-xl font-bold pt-3 border-t">
                    <span>Total:</span>
                    <span class="text-purple-600">{{ number_format($order->total_amount, 0, ',', ' ') }} FCFA</span>
                </div>
            </div>
        </div>

        <!-- Next Steps -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 text-left mb-8">
            <h3 class="font-bold text-lg mb-3 flex items-center">
                <i class="fas fa-info-circle text-blue-500 mr-2"></i>
                Prochaines étapes
            </h3>
            <ol class="list-decimal list-inside space-y-2 text-gray-700">
                <li>Notre équipe va traiter votre commande</li>
                <li>Vous recevrez un appel de confirmation au <strong>{{ $order->customer_phone }}</strong></li>
                <li>Les détails de livraison et les frais vous seront communiqués par téléphone</li>
                <li>Votre commande sera livrée à l'adresse indiquée</li>
            </ol>
        </div>

        <!-- Contact Info -->
        <div class="gradient-bg text-white rounded-lg p-6 mb-8">
            <h3 class="font-bold text-lg mb-2">Besoin d'aide?</h3>
            <p class="mb-3">Notre équipe est à votre disposition</p>
            <p class="text-xl font-bold">
                <i class="fas fa-phone mr-2"></i> +221 77 123 45 67
            </p>
            <p class="text-sm mt-2 text-purple-100">Liberté 6, Dakar, Sénégal</p>
        </div>

        <!-- Boutons de facture -->
        <div class="bg-white border-2 border-purple-200 rounded-lg p-6 mb-8">
            <h3 class="font-bold text-lg mb-4 text-center">📄 Votre Facture</h3>
            <p class="text-gray-600 text-center mb-4">Téléchargez ou consultez votre facture</p>
            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                <a href="{{ route('order.invoice.download', $order) }}" class="bg-green-600 text-white px-6 py-3 rounded-lg font-bold hover:bg-green-700 transition text-center">
                    <i class="fas fa-download mr-2"></i> Télécharger la facture (PDF)
                </a>
                <a href="{{ route('order.invoice.view', $order) }}" target="_blank" class="bg-blue-600 text-white px-6 py-3 rounded-lg font-bold hover:bg-blue-700 transition text-center">
                    <i class="fas fa-eye mr-2"></i> Voir la facture
                </a>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('shop') }}" class="gradient-bg text-white px-8 py-3 rounded-lg font-bold hover:opacity-90 transition">
                <i class="fas fa-shopping-bag mr-2"></i> Continuer mes achats
            </a>
            <a href="{{ route('home') }}" class="bg-gray-200 text-gray-700 px-8 py-3 rounded-lg font-bold hover:bg-gray-300 transition">
                <i class="fas fa-home mr-2"></i> Retour à l'accueil
            </a>
        </div>
    </div>
</div>
@endsection