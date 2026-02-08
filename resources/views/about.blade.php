@extends('layouts.app')

@section('title', "À Propos - Nema's Shop")

@section('content')
<!-- Hero Section -->
<div class="gradient-bg text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">À Propos de Nema's Shop</h1>
        <p class="text-xl text-purple-100">Votre destination mode à Dakar depuis 2024</p>
    </div>
</div>

<!-- Main Content -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <!-- Story Section -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 mb-16">
        <div>
            <h2 class="text-3xl font-bold mb-6">Notre Histoire</h2>
            <div class="space-y-4 text-gray-700 leading-relaxed">
                <p>
                    <strong>Nema's Shop</strong> est née d'une passion pour la mode africaine et le désir de rendre accessible 
                    les plus belles pièces vestimentaires aux habitants de Dakar et du Sénégal.
                </p>
                <p>
                    Située au cœur de Liberté 6, notre boutique est devenue une référence pour tous ceux qui recherchent 
                    l'élégance, la qualité et l'authenticité. Nous sélectionnons avec soin chaque article pour garantir 
                    à nos clients des produits qui reflètent leur personnalité et leur style unique.
                </p>
                <p>
                    Que vous recherchiez un majestueux boubou africain pour une occasion spéciale, un t-shirt tendance 
                    pour votre quotidien, ou un pantalon chic pour le travail, Nema's Shop est votre partenaire mode de confiance.
                </p>
            </div>
        </div>

<div class="bg-purple-50 rounded-2xl p-8">
    <h3 class="text-2xl font-bold mb-6">Pourquoi Choisir Nema's Shop?</h3>
    <ul class="space-y-4">
        <li class="flex items-start">
            <i class="fas fa-check-circle text-yellow-800 text-2xl mr-4 mt-1"></i>
            <div>
                <h4 class="font-bold mb-1">Qualité Garantie</h4>
                <p class="text-gray-600">Tous nos articles sont soigneusement sélectionnés pour leur qualité exceptionnelle</p>
            </div>
        </li>
        <li class="flex items-start">
            <i class="fas fa-check-circle text-yellow-800 text-2xl mr-4 mt-1"></i>
            <div>
                <h4 class="font-bold mb-1">Collections Variées</h4>
                <p class="text-gray-600">Du traditionnel au moderne, nous avons tout ce qu'il vous faut</p>
            </div>
        </li>
        <li class="flex items-start">
            <i class="fas fa-check-circle text-yellow-800 text-2xl mr-4 mt-1"></i>
            <div>
                <h4 class="font-bold mb-1">Service Client Exceptionnel</h4>
                <p class="text-gray-600">Notre équipe est toujours prête à vous conseiller et vous accompagner</p>
            </div>
        </li>
        <li class="flex items-start">
            <i class="fas fa-check-circle text-yellow-800 text-2xl mr-4 mt-1"></i>
            <div>
                <h4 class="font-bold mb-1">Livraison Rapide</h4>
                <p class="text-gray-600">Nous livrons partout à Dakar dans les meilleurs délais</p>
            </div>
        </li>
    </ul>
</div>
</div>



    <!-- Values Section -->
    <div class="bg-gray-50 rounded-2xl p-8 md:p-12 mb-16">
        <h2 class="text-3xl font-bold text-center mb-12">Nos Valeurs</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center">
                <div class="w-16 h-16 gradient-bg rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-heart text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">Passion</h3>
                <p class="text-gray-600">Nous aimons ce que nous faisons et cela se ressent dans chaque article</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 gradient-bg rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-gem text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">Qualité</h3>
                <p class="text-gray-600">Nous ne faisons aucun compromis sur la qualité de nos produits</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 gradient-bg rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-users text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">Proximité</h3>
                <p class="text-gray-600">Nous construisons des relations durables avec nos clients</p>
            </div>
        </div>
    </div>

    <!-- Contact Section -->
    <div class="gradient-bg text-white rounded-2xl p-8 md:p-12">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold mb-4">Visitez-nous ou Contactez-nous</h2>
            <p class="text-xl text-purple-100">Notre équipe est à votre écoute</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center">
                <div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-map-marker-alt text-white text-2xl"></i>
                </div>
                <h3 class="font-bold text-lg mb-2">Notre Adresse</h3>
                <p class="text-purple-100">Liberté 6<br>Dakar, Sénégal</p>
            </div>

            <div class="text-center">
                <div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-phone text-white text-2xl"></i>
                </div>
                <h3 class="font-bold text-lg mb-2">Téléphone</h3>
                <p class="text-purple-100">+221 77 123 45 67<br>Lun-Sam: 9h-20h</p>
            </div>

            <div class="text-center">
                <div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-envelope text-white text-2xl"></i>
                </div>
                <h3 class="font-bold text-lg mb-2">Email</h3>
                <p class="text-purple-100">nemasshop@gmail.com<br>Réponse sous 24h</p>
            </div>
        </div>

      <div class="text-center mt-12">
    <a href="{{ route('shop') }}" class="inline-block bg-white text-yellow-800 px-8 py-4 rounded-full font-bold text-lg hover:bg-yellow-50 transition">
        <i class="fas fa-shopping-bag mr-2"></i> Découvrez Notre Collection
    </a>
</div>

    </div>

    <!-- CTA Section -->
    <div class="mt-16 text-center">
        <h2 class="text-3xl font-bold mb-6">Rejoignez la Famille Nema's Shop</h2>
        <p class="text-xl text-gray-600 mb-8 max-w-2xl mx-auto">
            Des milliers de clients satisfaits nous font déjà confiance pour leur style. 
            Pourquoi pas vous?
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('shop') }}" class="gradient-bg text-white px-8 py-3 rounded-lg font-bold hover:opacity-90 transition">
                Voir la Boutique
            </a>
            <a href="tel:+221771234567" class="bg-gray-200 text-gray-700 px-8 py-3 rounded-lg font-bold hover:bg-gray-300 transition">
                <i class="fas fa-phone mr-2"></i> Appelez-nous
            </a>
        </div>
    </div>
</div>
@endsection