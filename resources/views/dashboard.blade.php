<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                Dashboard
            </h2>
            <span class="text-sm text-gray-500 dark:text-gray-400">{{ now()->format('d M Y') }}</span>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="md:col-span-2 bg-gradient-to-r from-indigo-600 to-blue-500 rounded-2xl p-6 text-white shadow-lg relative overflow-hidden">
                    <div class="relative z-10">
                        <h3 class="text-2xl font-bold mb-1">Halo, {{ Auth::user()->name }}! 👋</h3>
                        <p class="text-indigo-100 opacity-90 mb-6">Selamat datang di Rekber Amanah. Transaksi aman, hati tenang.</p>
                        
                        <div class="flex gap-3">
                            <a href="{{ route('transaction.create') }}" class="bg-white text-indigo-600 px-5 py-2.5 rounded-xl font-bold text-sm shadow-sm hover:bg-gray-50 transition flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                                </svg>
                                Buat Transaksi Baru
                            </a>
                        </div>
                    </div>
                    <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-white opacity-10 rounded-full blur-2xl"></div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 flex flex-col justify-between">
                    <div>
                        <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">Status Akun</p>
                        <div class="flex items-center gap-2 mt-2">
                            <div class="h-3 w-3 rounded-full {{ Auth::user()->email_verified_at ? 'bg-green-500' : 'bg-red-500' }}"></div>
                            <span class="font-bold text-gray-800 dark:text-gray-200 text-lg">
                                {{ Auth::user()->email_verified_at ? 'Verified' : 'Unverified' }}
                            </span>
                        </div>
                        <p class="text-xs text-gray-400 mt-1">{{ Auth::user()->email }}</p>
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-700">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-500">Peran</span>
                            <span class="px-3 py-1 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-full text-xs font-bold uppercase">
                                {{ Auth::user()->role }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-between items-end">
                <div>
                    <h3 class="text-xl font-bold text-gray-800 dark:text-gray-100">Riwayat Transaksi</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Pantau semua transaksi jual beli Anda disini.</p>
                </div>
            </div>

            @if(isset($transactions) && $transactions->count() > 0)
                
                <div class="hidden md:block bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                    <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                        <thead class="bg-gray-50 dark:bg-gray-700 text-xs uppercase text-gray-700 dark:text-gray-300">
                            <tr>
                                <th class="px-6 py-4 font-semibold">Invoice & Tanggal</th>
                                <th class="px-6 py-4 font-semibold">Peran</th>
                                <th class="px-6 py-4 font-semibold">Total Nilai</th>
                                <th class="px-6 py-4 font-semibold">Status</th>
                                <th class="px-6 py-4 font-semibold text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                            @foreach($transactions as $trx)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-gray-900 dark:text-white">#{{ $trx->code }}</div>
                                    <div class="text-xs text-gray-400 mt-0.5">{{ $trx->created_at->format('d M Y, H:i') }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    @if($trx->buyer_id == Auth::id())
                                        <div class="flex items-center gap-2">
                                            <span class="p-1.5 bg-blue-100 text-blue-600 rounded-full">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                            </span>
                                            <span class="font-medium text-gray-700 dark:text-gray-300">Pembeli</span>
                                        </div>
                                    @else
                                        <div class="flex items-center gap-2">
                                            <span class="p-1.5 bg-green-100 text-green-600 rounded-full">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            </span>
                                            <span class="font-medium text-gray-700 dark:text-gray-300">Penjual</span>
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <span class="font-bold text-gray-900 dark:text-white text-base">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $badges = [
                                            'unpaid' => ['bg-gray-100 text-gray-600', 'Belum Bayar'],
                                            'pending_approval' => ['bg-yellow-100 text-yellow-700', 'Cek Admin'],
                                            'processing' => ['bg-blue-100 text-blue-700', 'Proses'],
                                            'sent' => ['bg-purple-100 text-purple-700', 'Dikirim'],
                                            'done' => ['bg-green-100 text-green-700', 'Selesai'],
                                            'cancelled' => ['bg-red-100 text-red-700', 'Batal'],
                                        ];
                                        $badge = $badges[$trx->status] ?? ['bg-gray-100 text-gray-600', $trx->status];
                                    @endphp
                                    <span class="px-3 py-1 rounded-full text-xs font-bold uppercase {{ $badge[0] }}">
                                        {{ $badge[1] }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('transaction.room', $trx->code) }}" class="text-indigo-600 hover:text-indigo-800 font-semibold text-sm hover:underline">
                                        Detail &rarr;
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="grid grid-cols-1 gap-4 md:hidden">
                    @foreach($transactions as $trx)
                    <div class="bg-white dark:bg-gray-800 p-5 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 relative">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <span class="text-xs font-bold text-gray-400">#{{ $trx->code }}</span>
                                <div class="text-xs text-gray-400">{{ $trx->created_at->diffForHumans() }}</div>
                            </div>
                            @php
                                $badge = $badges[$trx->status] ?? ['bg-gray-100 text-gray-600', $trx->status];
                            @endphp
                            <span class="px-2.5 py-1 rounded-lg text-xs font-bold uppercase {{ $badge[0] }}">
                                {{ $badge[1] }}
                            </span>
                        </div>

                        <div class="mb-4">
                            <h4 class="text-2xl font-bold text-gray-900 dark:text-white">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</h4>
                            <p class="text-xs text-gray-500 mt-1">Total Transaksi</p>
                        </div>

                        <div class="flex items-center justify-between pt-4 border-t border-gray-100 dark:border-gray-700">
                            <div class="flex items-center gap-2">
                                @if($trx->buyer_id == Auth::id())
                                    <span class="h-6 w-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-xs">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                    </span>
                                    <span class="text-sm font-medium text-gray-600 dark:text-gray-300">Pembeli</span>
                                @else
                                    <span class="h-6 w-6 rounded-full bg-green-100 text-green-600 flex items-center justify-center text-xs">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </span>
                                    <span class="text-sm font-medium text-gray-600 dark:text-gray-300">Penjual</span>
                                @endif
                            </div>
                            
                            <a href="{{ route('transaction.room', $trx->code) }}" class="bg-gray-900 dark:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm font-bold shadow-sm hover:bg-gray-800 transition">
                                Buka
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>

            @else
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-10 text-center shadow-sm border border-gray-100 dark:border-gray-700">
                    <div class="bg-gray-50 dark:bg-gray-700 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Belum ada transaksi</h3>
                    <p class="text-gray-500 dark:text-gray-400 mb-6 max-w-sm mx-auto">Riwayat transaksi jual beli Anda akan muncul di halaman ini.</p>
                    
                    <a href="{{ route('transaction.create') }}" class="inline-flex items-center px-6 py-3 border border-transparent text-sm font-bold rounded-xl text-white bg-indigo-600 hover:bg-indigo-700 shadow-md transition">
                        + Buat Transaksi Pertama
                    </a>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>