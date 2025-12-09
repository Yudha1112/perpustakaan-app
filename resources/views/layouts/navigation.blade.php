<nav x-data="{ open: false }" class="bg-blue-900 border-b border-blue-800 shadow-lg sticky top-0 z-50 font-sans">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <div class="flex">
                <div class="shrink-0 flex items-center gap-3">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                        <div class="relative p-1 bg-white/10 rounded-lg group-hover:bg-white/20 transition duration-300">
                            <img src="{{ asset('images/logo.png') }}" class="block h-9 w-auto transition duration-300 group-hover:scale-105" alt="Logo Kampus">
                        </div>
                        
                        <div class="hidden lg:block leading-tight">
                            <span class="block text-white font-extrabold text-lg tracking-wide group-hover:text-yellow-400 transition-colors">Perpustakaan</span>
                            <span class="block text-blue-200 text-xs font-medium tracking-widest uppercase">Digital Campus</span>
                        </div>
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    @php
                        $activeClass = "inline-flex items-center px-1 pt-1 border-b-4 border-yellow-400 text-sm font-bold leading-5 text-yellow-400 focus:outline-none transition duration-150 ease-in-out";
                        $inactiveClass = "inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-blue-100 hover:text-yellow-300 hover:border-blue-400 focus:outline-none focus:text-white transition duration-150 ease-in-out";
                    @endphp

                    @auth
                        @if (Auth::user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? $activeClass : $inactiveClass }}">
                                {{ __('Dashboard') }}
                            </a>
                            <a href="{{ route('books.index') }}" class="{{ request()->routeIs('books.*') ? $activeClass : $inactiveClass }}">
                                {{ __('Kelola Buku') }}
                            </a>
                            <a href="{{ route('loans.index') }}" class="{{ request()->routeIs('loans.*') ? $activeClass : $inactiveClass }}">
                                {{ __('Peminjaman') }}
                            </a>
                            <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? $activeClass : $inactiveClass }}">
                                {{ __('Anggota') }}
                            </a>
                        @else
                            <a href="{{ route('catalog') }}" class="{{ request()->routeIs('catalog') ? $activeClass : $inactiveClass }}">
                                {{ __('Katalog Buku') }}
                            </a>
                            <a href="{{ route('collections.index') }}" class="{{ request()->routeIs('collections.index') ? $activeClass : $inactiveClass }}">
                                {{ __('Koleksi Saya') }}
                            </a>
                        @endif
                    @endauth
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-4 py-2 border border-blue-700 text-sm leading-4 font-medium rounded-full text-white bg-blue-800 hover:bg-blue-700 hover:border-yellow-500 focus:outline-none transition ease-in-out duration-150 shadow-md group">
                            <div class="flex items-center gap-3">
                                <div class="w-7 h-7 rounded-full bg-yellow-400 text-blue-900 flex items-center justify-center text-xs font-extrabold ring-2 ring-blue-600 group-hover:ring-yellow-300 transition">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                                <span class="group-hover:text-yellow-100 transition">{{ Auth::user()->name }}</span>
                            </div>
                            <div class="ms-2">
                                <svg class="fill-current h-4 w-4 text-blue-300 group-hover:text-yellow-400 transition" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-3 border-b border-gray-100 bg-gray-50">
                            <p class="text-sm font-bold text-gray-900">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
                        </div>
                        <x-dropdown-link :href="route('profile.edit')" class="hover:bg-blue-50 hover:text-blue-700">
                            {{ __('Profile Settings') }}
                        </x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();"
                                    class="text-red-600 hover:bg-red-50 hover:text-red-700 border-t border-gray-100">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-blue-200 hover:text-yellow-400 hover:bg-blue-800 focus:outline-none focus:bg-blue-800 transition duration-150 ease-in-out">
                    <svg class="h-7 w-7" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-blue-800 border-t border-blue-700 shadow-inner">
        <div class="pt-2 pb-3 space-y-1 px-2">
            @php
                $mobileActiveClass = "block w-full pl-3 pr-4 py-3 border-l-4 border-yellow-400 text-left text-base font-semibold text-white bg-blue-700 rounded-r-md transition duration-150 ease-in-out flex items-center gap-3";
                $mobileInactiveClass = "block w-full pl-3 pr-4 py-3 border-l-4 border-transparent text-left text-base font-medium text-blue-200 hover:text-white hover:bg-blue-700 hover:border-blue-400 rounded-r-md transition duration-150 ease-in-out flex items-center gap-3";
            @endphp

            @if (Auth::user()->role === 'admin')
                <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" class="{{ request()->routeIs('admin.dashboard') ? $mobileActiveClass : $mobileInactiveClass }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                    {{ __('Dashboard') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('books.index')" :active="request()->routeIs('books.*')" class="{{ request()->routeIs('books.*') ? $mobileActiveClass : $mobileInactiveClass }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                    {{ __('Kelola Buku') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('loans.index')" :active="request()->routeIs('loans.*')" class="{{ request()->routeIs('loans.*') ? $mobileActiveClass : $mobileInactiveClass }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                    {{ __('Peminjaman') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')" class="{{ request()->routeIs('users.*') ? $mobileActiveClass : $mobileInactiveClass }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                    {{ __('Anggota') }}
                </x-responsive-nav-link>
            @else
                <x-responsive-nav-link :href="route('catalog')" :active="request()->routeIs('catalog')" class="{{ request()->routeIs('catalog') ? $mobileActiveClass : $mobileInactiveClass }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                    {{ __('Katalog Buku') }}
                </x-responsive-nav-link>
                
                <x-responsive-nav-link :href="route('collections.index')" :active="request()->routeIs('collections.index')" class="{{ request()->routeIs('collections.index') ? $mobileActiveClass : $mobileInactiveClass }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg>
                    {{ __('Koleksi Saya') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <div class="pt-4 pb-4 border-t border-blue-700 bg-blue-900/50">
            <div class="px-5 flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-yellow-400 text-blue-900 flex items-center justify-center font-bold text-lg shadow-sm">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div>
                    <div class="font-medium text-base text-white">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-blue-300">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <div class="mt-4 space-y-1 px-2">
                <x-responsive-nav-link :href="route('profile.edit')" class="block w-full pl-3 pr-4 py-2 text-left text-base font-medium text-blue-200 hover:text-white hover:bg-blue-700 rounded-md">
                    {{ __('Profile Settings') }}
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();"
                            class="block w-full pl-3 pr-4 py-2 text-left text-base font-medium text-red-300 hover:text-red-100 hover:bg-red-900/30 rounded-md">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>