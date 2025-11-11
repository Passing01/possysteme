<x-guest-layout>
    <div class="max-w-md mx-auto bg-white p-8 rounded-lg shadow-lg border border-rose-100">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-rose-600">Créer un compte</h2>
            <p class="mt-2 text-gray-600">Rejoignez POSystem et gérez votre commerce en toute simplicité</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-6">
            @csrf

            <!-- Name -->
            <div>
                <x-input-label for="name" :value="__('Nom complet')" class="text-gray-700" />
                <x-text-input id="name" class="block mt-1 w-full border-gray-300 focus:border-rose-500 focus:ring-rose-500" 
                              type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" class="mt-2 text-rose-600" />
            </div>

            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('Email')" class="text-gray-700" />
                <x-text-input id="email" class="block mt-1 w-full border-gray-300 focus:border-rose-500 focus:ring-rose-500" 
                              type="email" name="email" :value="old('email')" required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-rose-600" />
            </div>

            <!-- Company Name -->
            <div>
                <x-input-label for="company_name" :value="__('Nom de l\'entreprise')" class="text-gray-700" />
                <x-text-input id="company_name" class="block mt-1 w-full border-gray-300 focus:border-rose-500 focus:ring-rose-500" 
                              type="text" name="company_name" :value="old('company_name')" required />
                <x-input-error :messages="$errors->get('company_name')" class="mt-2 text-rose-600" />
            </div>

            <!-- Password -->
            <div>
                <x-input-label for="password" :value="__('Mot de passe')" class="text-gray-700" />

                <x-text-input id="password" class="block mt-1 w-full border-gray-300 focus:border-rose-500 focus:ring-rose-500"
                              type="password"
                              name="password"
                              required autocomplete="new-password" />

                <x-input-error :messages="$errors->get('password')" class="mt-2 text-rose-600" />
            </div>

            <!-- Confirm Password -->
            <div>
                <x-input-label for="password_confirmation" :value="__('Confirmer le mot de passe')" class="text-gray-700" />

                <x-text-input id="password_confirmation" class="block mt-1 w-full border-gray-300 focus:border-rose-500 focus:ring-rose-500"
                              type="password"
                              name="password_confirmation" required autocomplete="new-password" />

                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-rose-600" />
            </div>

            <div class="flex items-center justify-between mt-6">
                <a class="text-sm text-rose-600 hover:text-rose-800 font-medium" href="{{ route('login') }}">
                    {{ __('Déjà inscrit ?') }}
                </a>

                <x-primary-button class="bg-rose-600 hover:bg-rose-700 focus:ring-rose-500">
                    {{ __("S'inscrire") }}
                </x-primary-button>
            </div>
        </form>
    </div>
</x-guest-layout>