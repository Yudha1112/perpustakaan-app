<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-xl text-blue-900 leading-tight">
                {{ __('Detail Anggota') }}
            </h2>
            <a href="{{ route('users.index') }}" class="text-sm text-gray-600 hover:text-blue-900 flex items-center gap-1 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Daftar
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <div class="md:col-span-1">
                    <div class="bg-white overflow-hidden shadow-lg sm:rounded-xl border border-gray-100 p-6 text-center">
                        <div class="w-32 h-32 mx-auto bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-4xl font-bold mb-4 border-4 border-white shadow-sm">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                        
                        <h3 class="text-xl font-bold text-gray-900">{{ $user->name }}</h3>
                        <p class="text-sm text-gray-500 mb-4">{{ $user->email }}</p>

                        <div class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800 border border-blue-200 mb-6">
                            {{ ucfirst($user->role) }}
                        </div>

                        <div class="border-t border-gray-100 pt-4 text-left">
                            <div class="mb-3">
                                <span class="block text-xs font-bold text-gray-400 uppercase tracking-wider">Kode Anggota</span>
                                <span class="block text-lg font-mono font-bold text-gray-800">{{ $user->member_code ?? '-' }}</span>
                            </div>
                            <div>
                                <span class="block text-xs font-bold text-gray-400 uppercase tracking-wider">Bergabung Sejak</span>
                                <span class="block text-gray-800">{{ $user->created_at->format('d F Y') }}</span>
                            </div>
                        </div>
                        
                        <div class="mt-6 flex justify-center gap-2">
                            <a href="{{ route('users.edit', $user) }}" class="w-full inline-flex justify-center items-center px-4 py-2 bg-yellow-500 border border-transparent rounded-lg font-semibold text-xs text-blue-900 uppercase tracking-widest hover:bg-yellow-400 transition">
                                Edit Profil
                            </a>
                        </div>
                    </div>
                </div>

                <div class="md:col-span-2">
                    <div class="bg-white overflow-hidden shadow-lg sm:rounded-xl border border-gray-100">
                        <div class="px-6 py-5 border-b border-gray-100 bg-blue-50 flex justify-between items-center">
                            <h3 class="text-lg font-bold text-blue-900">Riwayat Peminjaman Buku</h3>
                            <span class="text-xs font-bold bg-white text-blue-600 px-3 py-1 rounded-full border border-blue-200">
                                Total: {{ $user->loans->count() }}
                            </span>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Judul Buku</th>
                                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Tgl Pinjam</th>
                                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse ($user->loans as $loan)
                                        <tr class="hover:bg-blue-50/30 transition">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-bold text-gray-900">{{ $loan->book->title }}</div>
                                                <div class="text-xs text-gray-500">ID Buku: {{ $loan->book_id }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                                {{ \Carbon\Carbon::parse($loan->loan_date)->format('d M Y') }}
                                                <span class="block text-xs text-gray-400">Tempo: {{ \Carbon\Carbon::parse($loan->due_date)->format('d M Y') }}</span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @if($loan->status == 'borrowed')
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                                        Dipinjam
                                                    </span>
                                                @elseif($loan->status == 'returned')
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                        Dikembalikan
                                                    </span>
                                                @elseif($loan->status == 'overdue')
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                        Terlambat
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="px-6 py-8 text-center text-gray-500 italic">
                                                Anggota ini belum pernah meminjam buku.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>