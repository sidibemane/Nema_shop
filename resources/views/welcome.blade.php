@extends('layouts.app')

@section('title', "Nema's Shop - Accueil")

@section('content')
<!-- Hero Section avec image floutée et texte centré -->
<div class="relative text-white">
    <div class="absolute inset-0">
       <img src="{{ asset('images/imgv.jpg') }}" alt="Mode" class="w-full h-full object-cover filter blur-sm brightness-75">
    </div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 md:py-32 text-center flex flex-col justify-center items-center">
        <h1 class="text-4xl md:text-6xl font-bold mb-6 animate-fade-in drop-shadow-lg">
            Bienvenue chez Nema's Shop
        </h1>
        <p class="text-xl md:text-2xl mb-4 text-white/80 drop-shadow-md">
            Découvrez l'élégance africaine et la mode contemporaine
        </p>
        <p class="text-lg mb-8 max-w-2xl mx-auto text-white/70 drop-shadow-sm">
            Des tenues traditionnelles authentiques aux vêtements modernes tendance. 
            Exprimez votre style unique avec nos collections soigneusement sélectionnées.
        </p>
        <a href="{{ route('shop') }}" class="inline-block bg-white text-[#A0522D] px-8 py-4 rounded-full font-bold text-lg hover:bg-white/90 transition transform hover:scale-110 shadow-lg animate-bounce">
            <i class="fas fa-shopping-bag mr-2"></i> Voir Nos Articles
        </a>
    </div>
</div>

<!-- Features Section -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 -mt-16 relative z-20">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="text-center p-8 bg-white rounded-2xl shadow-xl hover-scale border-t-4 border-[#A0522D]">
            <div class="w-20 h-20 bg-gradient-to-br from-[#A0522D] to-[#D2B48C] rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg">
                <i class="fas fa-shipping-fast text-white text-3xl"></i>
            </div>
            <h3 class="text-2xl font-bold mb-3 text-gray-900">Livraison Rapide</h3>
            <p class="text-gray-600 text-lg">Livraison à domicile partout à Dakar en 24h</p>
        </div>

        <div class="text-center p-8 bg-white rounded-2xl shadow-xl hover-scale border-t-4 border-[#A0522D]">
            <div class="w-20 h-20 bg-gradient-to-br from-[#A0522D] to-[#D2B48C] rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg">
                <i class="fas fa-shield-alt text-white text-3xl"></i>
            </div>
            <h3 class="text-2xl font-bold mb-3 text-gray-900">Qualité Garantie</h3>
            <p class="text-gray-600 text-lg">Produits authentiques et de haute qualité</p>
        </div>

        <div class="text-center p-8 bg-white rounded-2xl shadow-xl hover-scale border-t-4 border-[#A0522D]">
            <div class="w-20 h-20 bg-gradient-to-br from-[#A0522D] to-[#D2B48C] rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg">
                <i class="fas fa-credit-card text-white text-3xl"></i>
            </div>
            <h3 class="text-2xl font-bold mb-3 text-gray-900">Paiement Facile</h3>
            <p class="text-gray-600 text-lg">Wave, Orange Money , Mixx by Yas ou Carte bancaire</p>
        </div>
    </div>
</div>

<!-- Categories Preview -->
<div class="bg-gray-50 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-8">
        <h2 class="text-3xl font-bold text-center mb-12 text-gray-900">Nos Collections</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">

            <!-- Vêtements Traditionnels -->
            <div class="bg-white rounded-lg p-8 text-center cursor-pointer transform transition hover:scale-105 shadow-lg shadow-black/20">
                <div class="mb-4 rounded-full w-28 h-28 flex items-center justify-center mx-auto overflow-hidden bg-black/10">
                    <img src="{{ asset('images/img1.jpg') }}" alt="Vêtements Traditionnels" class="w-full h-full object-cover">
                </div>
                <h3 class="font-bold text-gray-900 mt-2">Vêtements Traditionnels</h3>
            </div>

            <!-- T-Shirts & Polos -->
            <div class="bg-white rounded-lg p-6 text-center cursor-pointer transform transition hover:scale-105 shadow-lg shadow-black/20">
                <div class="mb-4 rounded-full w-28 h-28 flex items-center justify-center mx-auto overflow-hidden bg-black/10">
                    <img src="{{ asset('images/img2.jpg') }}" alt="T-Shirts & Polos" class="w-full h-full object-cover">
                </div>
                <h3 class="font-bold text-gray-900 mt-2">T-Shirts & Polos</h3>
            </div>

            <!-- Pantalons -->
            <div class="bg-white rounded-lg p-6 text-center cursor-pointer transform transition hover:scale-105 shadow-lg shadow-black/20">
                <div class="mb-4 rounded-full w-28 h-28 flex items-center justify-center mx-auto overflow-hidden bg-black/10">
                    <img src="{{ asset('images/img3.jpg') }}" alt="Pantalons" class="w-full h-full object-cover">
                </div>
                <h3 class="font-bold text-gray-900 mt-2">Pantalons</h3>
            </div>

            <!-- Accessoires -->
            <div class="bg-white rounded-lg p-6 text-center cursor-pointer transform transition hover:scale-105 shadow-lg shadow-black/20">
                <div class="mb-4 rounded-full w-28 h-28 flex items-center justify-center mx-auto overflow-hidden bg-black/10">
                    <img src="{{ asset('images/img4.jpg') }}" alt="Accessoires" class="w-full h-full object-cover">
                </div>
                <h3 class="font-bold text-gray-900 mt-2">Accessoires</h3>
            </div>

        </div>
    </div>
</div>


<!-- Call to Action -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="bg-gradient-to-tr from-[#A0522D] to-[#D2B48C] rounded-2xl p-12 text-center text-white">
        <h2 class="text-3xl md:text-4xl font-bold mb-4">Prêt à faire vos achats?</h2>
        <p class="text-xl mb-8 text-white/80">Explorez notre collection et trouvez votre style</p>
        <a href="{{ route('shop') }}" class="inline-block bg-white text-[#A0522D] px-8 py-4 rounded-full font-bold text-lg hover:bg-white/90 transition transform hover:scale-110 shadow-lg">
            Commencer vos achats
        </a>
    </div>
</div>
@endsection
