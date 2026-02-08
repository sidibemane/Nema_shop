<x-guest-layout>

    <div class="min-h-screen flex flex-col justify-center items-center bg-[#F8F1E9] px-4">

        <!-- Logo arrondi -->
        <div class="mb-6 text-center">
            <img src="/images/logo.png"
                 alt="Nema's Shop Logo"
                 class="w-24 h-24 mx-auto rounded-full border-4 border-[#C69C6D] shadow-md object-cover">
        </div>

        <!-- Card plus petite -->
        <div class="w-full max-w-sm bg-white shadow-xl rounded-2xl p-6 border border-[#C69C6D]">

            <!-- Session Status -->
            <x-auth-session-status class="mb-3" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div>
                    <label class="text-[#8A5B3D] font-semibold text-sm">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        class="w-full mt-1 rounded-lg border-[#C69C6D] focus:ring-[#A07450] focus:border-[#A07450] py-2 text-sm"
                    >
                    <x-input-error :messages="$errors->get('email')" class="mt-1 text-red-500 text-xs" />
                </div>

                <!-- Password -->
                <div class="mt-3">
                    <label class="text-[#8A5B3D] font-semibold text-sm">Mot de passe</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        class="w-full mt-1 rounded-lg border-[#C69C6D] focus:ring-[#A07450] focus:border-[#A07450] py-2 text-sm"
                    >
                    <x-input-error :messages="$errors->get('password')" class="mt-1 text-red-500 text-xs" />
                </div>

                <!-- Remember me -->
                <div class="mt-3 flex items-center">
                    <input id="remember_me" type="checkbox" name="remember"
                           class="rounded border-[#C69C6D] text-[#A07450] focus:ring-[#A07450]">
                    <label for="remember_me" class="ml-2 text-sm text-[#8A5B3D]">Se souvenir de moi</label>
                </div>

                <!-- Footer -->
                <div class="flex items-center justify-between mt-5">

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                           class="text-xs text-[#A07450] hover:underline">
                            Mot de passe oublié ?
                        </a>
                    @endif

                    <button class="bg-[#A07450] text-white px-4 py-2 rounded-lg hover:bg-[#8A5B3D] transition text-sm">
                        Se connecter
                    </button>

                </div>

            </form>
        </div>

    </div>

</x-guest-layout>
