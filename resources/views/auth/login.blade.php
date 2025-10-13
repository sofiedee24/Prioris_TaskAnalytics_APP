<div class="min-h-screen flex items-center justify-center bg-pink-50">
    <x-guest-layout class="px-4 py-10">
        <!-- Session Status -->
        <x-auth-session-status class="mb-6 text-center px-4 text-lg text-pink-500" :status="session('status')" />

        <h2 class="text-center text-3xl  font-bold text-pink-600 mb-8 ps-2">
            {{ __('Prioris') }}
        </h2>

        <form method="POST" action="{{ route('login') }}" class="w-full sm:max-w-2xl space-y-6">
            @csrf

            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('Email')" class="text-pink-600 text-lg" />
                <x-text-input id="email" 
                    class="mt-2 block w-full border-pink-300 focus:border-pink-500 focus:ring-pink-400 rounded-lg text-lg px-4 py-3" 
                    type="email" 
                    name="email" 
                    :value="old('email')" 
                    required autofocus 
                    autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-pink-500" />
            </div>

            <!-- Password -->
            <div>
                <x-input-label for="password" :value="__('Password')" class="text-pink-600 text-lg" />
                <x-text-input id="password" 
                    class="mt-2 block w-full border-pink-300 focus:border-pink-500 focus:ring-pink-400 rounded-lg text-lg px-4 py-3"
                    type="password" 
                    name="password" 
                    required 
                    autocomplete="current-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-pink-500" />
            </div>

            <!-- Remember Me -->
            <div class="flex items-center">
                <input id="remember_me" 
                    type="checkbox" 
                    class="h-5 w-5 rounded border-pink-300 text-pink-500 focus:ring-pink-400" 
                    name="remember">
                <label for="remember_me" class="ml-2 text-pink-600 text-lg">
                    {{ __('Remember me') }}
                </label>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-between pt-6">
                @if (Route::has('password.request'))
                    <a class="text-sm text-pink-500 hover:text-pink-700 underline" href="{{ route('password.request') }}">
                        {{ __('Forgot password?') }}
                    </a>
                @endif

                <x-primary-button class="bg-pink-500 hover:bg-pink-600 text-white text-lg px-6 py-3 rounded-lg">
                    {{ __('Log in') }}
                </x-primary-button>
            </div>
        </form>
    </x-guest-layout>
</div>
