<x-guest-layout>
    <div class="animate-fade-up">
        <div class="mb-10 text-center">
            <div class="inline-flex p-4 bg-indigo-600 rounded-2xl shadow-xl shadow-indigo-200 mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-white" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2" />
                </svg>
            </div>
            <h2 class="text-3xl font-bold text-gray-800 font-premium">Selamat Datang Kembali</h2>
            <p class="text-gray-500 mt-2">Silakan masuk untuk mengelola arsip digital Anda.</p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf

            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('Email')" class="font-semibold text-gray-700" />
                <x-text-input id="email" class="block mt-2 w-full glass-input p-3" type="email" name="email"
                    :value="old('email')" required autofocus autocomplete="username" placeholder="nama@earsip.id" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div>
                <x-input-label for="password" :value="__('Kata Sandi')" class="font-semibold text-gray-700" />
                <x-text-input id="password" class="block mt-2 w-full glass-input p-3" type="password" name="password"
                    required autocomplete="current-password" placeholder="••••••••" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Remember Me -->
            <div class="flex items-center justify-between">
                <label for="remember_me" class="inline-flex items-center">
                    <input id="remember_me" type="checkbox"
                        class="rounded-md border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                        name="remember">
                    <span class="ms-2 text-sm text-gray-600">{{ __('Ingat saya') }}</span>
                </label>
                @if (Route::has('password.request'))
                    <a class="text-sm text-indigo-600 hover:text-indigo-900 font-semibold"
                        href="{{ route('password.request') }}">
                        {{ __('Lupa sandi?') }}
                    </a>
                @endif
            </div>

            <div class="pt-2">
                <button type="submit" class="btn-premium w-full justify-center !py-4 text-lg">
                    {{ __('Masuk Sekarang') }}
                </button>
            </div>

            <!-- Demo Credentials -->
            <div class="mt-10 p-5 rounded-2xl bg-indigo-50/50 border border-indigo-100/50">
                <div class="flex items-center gap-2 mb-3 text-indigo-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                            clip-rule="evenodd" />
                    </svg>
                    <span class="font-bold text-sm tracking-wide uppercase">Akun Demo</span>
                </div>
                <div class="space-y-3">
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-500">Super Admin:</span>
                        <code
                            class="text-indigo-600 font-bold bg-white px-2 py-0.5 rounded cursor-pointer hover:bg-indigo-600 hover:text-white transition-colors">admin@earsip.id</code>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-500">Kabag IT:</span>
                        <code
                            class="text-indigo-600 font-bold bg-white px-2 py-0.5 rounded cursor-pointer hover:bg-indigo-600 hover:text-white transition-colors">kabag.it@earsip.id</code>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-500">Admin IT:</span>
                        <code
                            class="text-indigo-600 font-bold bg-white px-2 py-0.5 rounded cursor-pointer hover:bg-indigo-600 hover:text-white transition-colors">admin.it@earsip.id</code>
                    </div>
                    <div class="mt-2 pt-2 border-t border-indigo-100/50 flex justify-between items-center text-sm">
                        <span class="text-gray-500">Password:</span>
                        <code
                            class="text-indigo-600 font-bold bg-white px-2 py-0.5 rounded cursor-pointer hover:bg-indigo-600 hover:text-white transition-colors">password</code>
                    </div>
                </div>
            </div>
        </form>
    </div>
</x-guest-layout>