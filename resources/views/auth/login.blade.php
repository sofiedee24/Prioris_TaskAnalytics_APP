<div class="min-h-screen flex items-center justify-center bg-pink-100">
    <x-guest-layout>
        
            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <h2 class="text-center text-2xl font-bold text-pink-600 mb-6">
                {{ __('Welcome Back 💕') }}
            </h2>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email Address -->
                <div>
                    <x-input-label for="email" :value="__('Email')" class="text-pink-600" />
                    <x-text-input id="email" class="block mt-1 w-full border-pink-300 focus:border-pink-500 focus:ring-pink-400 rounded-lg" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-pink-500" />
                </div>

                <!-- Password -->
                <div class="mt-4">
                    <x-input-label for="password" :value="__('Password')" class="text-pink-600" />
                    <x-text-input id="password" class="block mt-1 w-full border-pink-300 focus:border-pink-500 focus:ring-pink-400 rounded-lg" type="password" name="password" required autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-pink-500" />
                </div>

                <!-- Remember Me -->
                <div class="block mt-4">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox" class="rounded border-pink-300 text-pink-500 shadow-sm focus:ring-pink-400" name="remember">
                        <span class="ms-2 text-sm text-pink-600">{{ __('Remember me') }}</span>
                    </label>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-between mt-6">
                    @if (Route::has('password.request'))
                        <a class="underline text-sm text-pink-500 hover:text-pink-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-300 rounded-md" href="{{ route('password.request') }}">
                            {{ __('Forgot your password?') }}
                        </a>
                    @endif

                    <x-primary-button class="ms-3 bg-pink-500 hover:bg-pink-600 text-white rounded-lg px-4 py-2 shadow-md transition">
                        {{ __('Log in') }}
                    </x-primary-button>
                </div>
            </form>
        
    </x-guest-layout>
</div>
