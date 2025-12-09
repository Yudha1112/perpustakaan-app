<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - {{ config('app.name') }}</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="antialiased bg-white">

    <div class="min-h-screen flex">
        
        <div class="hidden lg:flex lg:w-1/2 relative bg-blue-900 overflow-hidden">
            <img src="{{ asset('images/institut.png') }}" class="absolute inset-0 w-full h-full object-cover scale-105 opacity-50 mix-blend-multiply" alt="Campus Building">
            
            <div class="absolute inset-0 bg-gradient-to-b from-blue-900/80 via-blue-900/60 to-blue-800/90"></div>

            <div class="relative z-10 w-full flex flex-col justify-between p-12 text-white">
                <div>
                    <img src="{{ asset('images/logo.png') }}" class="w-16 h-auto mb-6 brightness-0 invert" alt="Logo">
                    <h1 class="text-4xl font-bold leading-tight">Selamat Datang di <br> <span class="text-yellow-400">Digital Library</span></h1>
                    <p class="mt-4 text-blue-100 text-lg max-w-md">Pusat akses literasi dan referensi akademik terintegrasi untuk seluruh civitas akademika.</p>
                </div>
                
                <div class="text-sm text-blue-200/60">
                    &copy; {{ date('Y') }} Institut Teknologi & Pendidikan.
                </div>
            </div>

            <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-yellow-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
            <div class="absolute -top-24 -left-24 w-96 h-96 bg-blue-400 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000"></div>
        </div>

        <div class="w-full lg:w-1/2 flex items-center justify-center p-8 bg-white" 
             x-data="{ show: false }" 
             x-init="setTimeout(() => show = true, 100)">
            
            <div class="w-full max-w-md transition-all duration-700 ease-out transform"
                 x-show="show"
                 x-transition:enter="transition ease-out duration-700"
                 x-transition:enter-start="opacity-0 translate-y-10"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-cloak>
                
                <div class="text-center lg:text-left mb-10">
                    <h2 class="text-3xl font-extrabold text-gray-900">Masuk ke Akun</h2>
                    <p class="mt-2 text-sm text-gray-600">
                        Belum punya akun? 
                        <a href="{{ route('register') }}" class="font-bold text-blue-700 hover:text-yellow-600 transition duration-200 underline decoration-2 decoration-transparent hover:decoration-yellow-500">
                            Daftar Mahasiswa Baru
                        </a>
                    </p>
                </div>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">Email Institusi</label>
                        <input id="email" type="email" name="email" :value="old('email')" required autofocus 
                            class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 text-gray-900 focus:ring-2 focus:ring-blue-600 focus:border-transparent transition duration-200 placeholder-gray-400"
                            placeholder="nama@mahasiswa.kampus.ac.id">
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label for="password" class="block text-sm font-semibold text-gray-700">Password</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-sm font-medium text-blue-600 hover:text-blue-800 transition">
                                    Lupa Password?
                                </a>
                            @endif
                        </div>
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                            class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 text-gray-900 focus:ring-2 focus:ring-blue-600 focus:border-transparent transition duration-200 placeholder-gray-400"
                            placeholder="••••••••">
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div class="block">
                        <label for="remember_me" class="inline-flex items-center group cursor-pointer">
                            <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500 transition cursor-pointer" name="remember">
                            <span class="ms-2 text-sm text-gray-600 group-hover:text-gray-900 transition">{{ __('Ingat Saya') }}</span>
                        </label>
                    </div>

                    <button type="submit" class="w-full py-3.5 px-4 bg-blue-900 hover:bg-blue-800 text-white font-bold rounded-lg shadow-lg hover:shadow-blue-900/30 transform hover:-translate-y-0.5 transition duration-200 flex justify-center items-center gap-2">
                        <span>Masuk Sekarang</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>