<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-blue-900 leading-tight">
            {{ __('Edit Data Anggota') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-xl border border-gray-100">
                <div class="p-8">
                    
                    <header class="mb-8 border-b border-gray-100 pb-4">
                        <h2 class="text-xl font-bold text-gray-800">Edit Profil: {{ $user->name }}</h2>
                    </header>

                    <form action="{{ route('users.update', $user) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')
                        
                        <div>
                            <x-input-label for="member_code" :value="__('Kode Anggota')" />
                            <x-text-input id="member_code" name="member_code" type="text" class="mt-1 block w-full bg-gray-50" :value="old('member_code', $user->member_code)" placeholder="Contoh: M001" />
                            <x-input-error class="mt-2" :messages="$errors->get('member_code')" />
                        </div>

                        <div>
                            <x-input-label for="name" :value="__('Nama Lengkap')" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('name')" />
                        </div>

                        <div>
                            <x-input-label for="email" :value="__('Alamat Email')" />
                            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('email')" />
                        </div>

                        <div class="p-4 bg-yellow-50 rounded-lg border border-yellow-200">
                            <x-input-label for="role" :value="__('Role / Peran Akun')" class="text-yellow-800 mb-2" />
                            <select id="role" name="role" class="block w-full border-gray-300 focus:border-yellow-500 focus:ring-yellow-500 rounded-md shadow-sm">
                                <option value="member" {{ old('role', $user->role) === 'member' ? 'selected' : '' }}>Member (Anggota Biasa)</option>
                                <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin (Pengelola)</option>
                            </select>
                            <p class="text-xs text-gray-500 mt-2">
                                ⚠️ Jika diubah menjadi <strong>Admin</strong>, user ini akan memiliki akses penuh ke dashboard pengelolaan.
                            </p>
                            <x-input-error class="mt-2" :messages="$errors->get('role')" />
                        </div>

                        <div class="flex items-center gap-4 mt-8 pt-6 border-t border-gray-100">
                            <button type="submit" class="inline-flex items-center px-6 py-3 bg-blue-900 border border-transparent rounded-lg font-bold text-xs text-white uppercase tracking-widest hover:bg-blue-800 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 transition ease-in-out duration-150 shadow-md">
                                {{ __('Update Data') }}
                            </button>

                            <a href="{{ route('users.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900 hover:underline">
                                Batal
                            </a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>