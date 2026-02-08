<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', "Nema's Shop - Votre Boutique de Mode")</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
    body { font-family: 'Poppins', sans-serif; background-color: #F5F5F5; }
    .gradient-bg { background: linear-gradient(135deg, #A0522D 0%, #D2B48C 100%); }
    .hover-scale { transition: transform 0.3s ease; }
    .hover-scale:hover { transform: scale(1.05); }
</style>



</head>
<body class="bg-gray-50">
    <!-- Navigation avec logo plus grand -->
<nav class="bg-white shadow-lg sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-28">
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="flex items-center space-x-4">
                    <!-- Logo avec forme ronde élégante -->
                    <div class="relative">
                        <div class="absolute inset-0 gradient-bg rounded-full blur-sm opacity-30"></div>
                        <img src="{{ asset('images/logo.png') }}" 
                             alt="Nema's Shop Logo" 
                             class="relative h-20 w-20 rounded-full border-4 border-white shadow-lg logo-shadow object-cover">
                    </div>
                    <div class="flex flex-col">
                        <span class="text-3xl font-bold gradient-bg bg-clip-text text-transparent">Nema's Shop</span>
                        <span class="text-xs text-gray-500 tracking-wide">Mode & Élégance</span>
                    </div>
                </a>
            </div>

            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('home') }}" class="text-[#A0522D] hover:text-[#D2B48C] font-medium transition-colors">Accueil</a>
                <a href="{{ route('shop') }}" class="text-[#A0522D] hover:text-[#D2B48C] font-medium transition-colors">Boutique</a>
                <a href="{{ route('about') }}" class="text-[#A0522D] hover:text-[#D2B48C] font-medium transition-colors">À Propos</a>
                <a href="{{ route('cart.index') }}" class="relative text-[#A0522D] hover:text-[#D2B48C] transition-colors">
                    <i class="fas fa-shopping-cart text-2xl"></i>
                    <span id="cart-count" class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-6 h-6 flex items-center justify-center font-semibold">0</span>
                </a>
            </div>

            <div class="md:hidden">
                <button id="mobile-menu-btn" class="text-gray-700">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>
        </div>
    </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t">
            <div class="px-2 pt-2 pb-3 space-y-1">
                <a href="{{ route('home') }}" class="block px-3 py-2 text-gray-700 hover:bg-purple-50 rounded">Accueil</a>
                <a href="{{ route('shop') }}" class="block px-3 py-2 text-gray-700 hover:bg-purple-50 rounded">Boutique</a>
                <a href="{{ route('about') }}" class="block px-3 py-2 text-gray-700 hover:bg-purple-50 rounded">À Propos</a>
                <a href="{{ route('cart.index') }}" class="block px-3 py-2 text-gray-700 hover:bg-purple-50 rounded">Panier</a>
            </div>
        </div>
    </nav>

    <!-- Messages Flash -->
    @if(session('success'))
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    </div>
    @endif

    @if(session('error'))
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    </div>
    @endif

    <!-- Contenu Principal -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="gradient-bg text-white mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">Nema's Shop</h3>
                    <p class="text-purple-100">Votre destination mode à Dakar. Qualité, style et élégance africaine.</p>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">Contact</h3>
                    <p class="text-purple-100"><i class="fas fa-phone mr-2"></i> +221 77 123 45 67</p>
                    <p class="text-purple-100"><i class="fas fa-map-marker-alt mr-2"></i> Liberté 6, Dakar, Sénégal</p>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">Suivez-nous</h3>
                    <div class="flex space-x-4">
                        <a href="#" class="text-2xl hover:text-purple-200"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-2xl hover:text-purple-200"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-2xl hover:text-purple-200"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>
            <div class="border-t border-purple-400 mt-8 pt-8 text-center text-purple-100">
                <p>&copy; 2024 Nema's Shop. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });

        // Update cart count
        function updateCartCount() {
            fetch('{{ route("cart.count") }}')
                .then(response => response.json())
                .then(data => {
                    document.getElementById('cart-count').textContent = data.count;
                });
        }
        updateCartCount();
        setInterval(updateCartCount, 5000);
    </script>
</body>
</html>