@extends('layouts.app')

@section('title', "Commande #" . $order->order_number . " - Admin")

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-8">
        <a href="{{ route('admin.orders.index') }}" class="text-purple-600 hover:text-purple-800">
            <i class="fas fa-arrow-left mr-2"></i> Retour aux commandes
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Order Details -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Header -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h1 class="text-3xl font-bold mb-4">Commande {{ $order->order_number }}</h1>
                <p class="text-gray-600">Passée le {{ $order->created_at->format('d/m/Y à H:i') }}</p>
            </div>

            <!-- Order Items -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-2xl font-bold mb-4">Articles commandés</h2>
                <div class="space-y-4">
                    @foreach($order->items as $item)
                        <div class="flex items-center border-b pb-4 last:border-b-0">
                            <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-20 h-20 object-cover rounded-lg">
                            <div class="flex-1 ml-4">
                                <h3 class="font-bold text-lg">{{ $item->product->name }}</h3>
                                <p class="text-gray-600">Quantité: {{ $item->quantity }}</p>
                                <p class="text-gray-600">Prix unitaire: {{ number_format($item->price, 0, ',', ' ') }} FCFA</p>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-xl text-purple-600">
                                    {{ number_format($item->price * $item->quantity, 0, ',', ' ') }} FCFA
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="border-t pt-4 mt-4">
                    <div class="flex justify-between text-2xl font-bold">
                        <span>Total</span>
                        <span class="text-purple-600">{{ number_format($order->total_amount, 0, ',', ' ') }} FCFA</span>
                    </div>
                </div>
            </div>

            <!-- Customer Info -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-2xl font-bold mb-4">Informations client</h2>
                <div class="space-y-3">
                    <div>
                        <span class="font-medium text-gray-700">Nom:</span>
                        <span class="ml-2">{{ $order->customer_name }}</span>
                    </div>
                    <div>
                        <span class="font-medium text-gray-700">Téléphone:</span>
                        <a href="tel:{{ $order->customer_phone }}" class="ml-2 text-blue-600 hover:text-blue-800">
                            {{ $order->customer_phone }}
                        </a>
                    </div>
                    @if($order->customer_email)
                        <div>
                            <span class="font-medium text-gray-700">Email:</span>
                            <a href="mailto:{{ $order->customer_email }}" class="ml-2 text-blue-600 hover:text-blue-800">
                                {{ $order->customer_email }}
                            </a>
                        </div>
                    @endif
                    <div>
                        <span class="font-medium text-gray-700">Adresse de livraison:</span>
                        <p class="mt-1 text-gray-600">{{ $order->delivery_address }}</p>
                    </div>
                    <div>
                        <span class="font-medium text-gray-700">Mode de paiement:</span>
                        <span class="ml-2">
                            @if($order->payment_method == 'wave')
                                Wave
                            @elseif($order->payment_method == 'orange_money')
                                Orange Money
                            @else
                                Carte bancaire
                            @endif
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status Management -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6 sticky top-20">
                <h2 class="text-2xl font-bold mb-4">Gestion du statut</h2>

                <div class="mb-6">
                    <p class="text-sm text-gray-600 mb-2">Statut actuel:</p>
                    @if($order->status == 'pending')
                        <span class="px-4 py-2 inline-flex text-sm font-semibold rounded-full bg-yellow-100 text-yellow-800">
                            En attente
                        </span>
                    @elseif($order->status == 'confirmed')
                        <span class="px-4 py-2 inline-flex text-sm font-semibold rounded-full bg-blue-100 text-blue-800">
                            Confirmée
                        </span>
                    @elseif($order->status == 'shipped')
                        <span class="px-4 py-2 inline-flex text-sm font-semibold rounded-full bg-purple-100 text-purple-800">
                            Expédiée
                        </span>
                    @elseif($order->status == 'delivered')
                        <span class="px-4 py-2 inline-flex text-sm font-semibold rounded-full bg-green-100 text-green-800">
                            Livrée
                        </span>
                    @else
                        <span class="px-4 py-2 inline-flex text-sm font-semibold rounded-full bg-red-100 text-red-800">
                            Annulée
                        </span>
                    @endif
                </div>

                <form method="POST" action="{{ route('admin.orders.update-status', $order) }}">
                    @csrf
                    @method('PATCH')

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Changer le statut:</label>
                        <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>En attente</option>
                            <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>Confirmée</option>
                            <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Expédiée</option>
                            <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Livrée</option>
                            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Annulée</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full gradient-bg text-white py-2 rounded-lg font-bold hover:opacity-90 transition">
                        <i class="fas fa-save mr-2"></i> Mettre à jour
                    </button>
                </form>

                <!-- Quick Actions -->
                <div class="mt-6 pt-6 border-t">
                    <h3 class="font-bold mb-3">Actions rapides</h3>
                    <div class="space-y-2">
                        <a href="tel:{{ $order->customer_phone }}" class="block w-full bg-blue-500 text-white py-2 rounded-lg text-center hover:bg-blue-600 transition">
                            <i class="fas fa-phone mr-2"></i> Appeler le client
                        </a>
                        @if($order->customer_email)
                            <a href="mailto:{{ $order->customer_email }}" class="block w-full bg-green-500 text-white py-2 rounded-lg text-center hover:bg-green-600 transition">
                                <i class="fas fa-envelope mr-2"></i> Envoyer un email
                            </a>
                        @endif

                         <!--  Bouton facture -->
                        <a href="{{ route('order.invoice.download', $order) }}" class="block w-full bg-purple-500 text-white py-2 rounded-lg text-center hover:bg-purple-600 transition">
                            <i class="fas fa-file-pdf mr-2"></i> Télécharger la facture
                        </a>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="mt-6 pt-6 border-t">
                    <h3 class="font-bold mb-3">Résumé</h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Total articles:</span>
                            <span class="font-medium">{{ $order->items->sum('quantity') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Montant total:</span>
                            <span class="font-bold text-purple-600">{{ number_format($order->total_amount, 0, ',', ' ') }} FCFA</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection