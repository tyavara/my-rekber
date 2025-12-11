<div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        
        <div class="mb-6 px-4 sm:px-0 flex items-center gap-2">
            <a href="{{ route('dashboard') }}" class="p-2 rounded-full hover:bg-gray-200 dark:hover:bg-gray-700 transition">
                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200">Buat Transaksi Baru</h2>
                <p class="text-gray-500 dark:text-gray-400 text-sm">Isi detail transaksi dengan penjual.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 px-4 sm:px-0">
            
            <div class="md:col-span-2 bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
                <form wire:submit.prevent="createTransaction" class="space-y-5">
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email Penjual</label>
                        <input type="email" wire:model.blur="seller_email" 
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-indigo-500 focus:border-indigo-500 shadow-sm transition"
                            placeholder="contoh: penjual@gmail.com">
                        @error('seller_email') 
                            <span class="text-red-500 text-sm mt-1 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                {{ $message }}
                            </span> 
                        @enderror
                        <p class="text-xs text-gray-400 mt-1">Pastikan email penjual sudah terdaftar di aplikasi ini.</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Harga Barang (Rp)</label>
                        <div class="relative mt-1 rounded-md shadow-sm">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                              <span class="text-gray-500 sm:text-sm font-bold">Rp</span>
                            </div>
                            <input type="number" wire:model.live="amount" 
                                class="block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white pl-10 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm shadow-sm" 
                                placeholder="0">
                        </div>
                        @error('amount') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Deskripsi Barang (Opsional)</label>
                        <textarea wire:model="description" rows="3" 
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-indigo-500 focus:border-indigo-500 shadow-sm"
                            placeholder="Contoh: Akun Netflix Premium 1 Bulan"></textarea>
                    </div>

                    <div class="pt-4">
                        <button type="submit" wire:loading.attr="disabled"
                            class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded-xl shadow-lg shadow-indigo-200 dark:shadow-none transform transition hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 flex justify-center items-center gap-2">
                            <span wire:loading.remove>Lanjut ke Pembayaran &rarr;</span>
                            <span wire:loading>Memproses...</span>
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-gray-50 dark:bg-gray-900 p-6 rounded-2xl border border-gray-200 dark:border-gray-700 h-fit">
                <h3 class="font-bold text-gray-800 dark:text-gray-200 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 36v-3m-3-3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    Rincian Biaya
                </h3>
                
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between text-gray-600 dark:text-gray-400">
                        <span>Harga Barang</span>
                        <span class="font-medium">Rp {{ number_format((int)$amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-gray-600 dark:text-gray-400">
                        <span>Biaya Layanan</span>
                        <span class="font-medium">Rp {{ number_format($admin_fee, 0, ',', '.') }}</span>
                    </div>
                    
                    <div class="border-t border-dashed border-gray-300 dark:border-gray-600 my-2 pt-2"></div>
                    
                    <div class="flex justify-between font-bold text-lg text-gray-800 dark:text-white">
                        <span>Total Bayar</span>
                        <span class="text-indigo-600">Rp {{ number_format((int)$amount + $admin_fee, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="mt-6 bg-yellow-50 dark:bg-yellow-900/20 p-3 rounded-lg border border-yellow-100 dark:border-yellow-800">
                    <p class="text-xs text-yellow-700 dark:text-yellow-400 text-center leading-relaxed">
                        Dengan melanjutkan, dana Anda akan ditampung di Rekber Amanah hingga barang diterima.
                    </p>
                </div>
            </div>

        </div>
    </div>
</div>