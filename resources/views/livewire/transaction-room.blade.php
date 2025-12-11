<div class="min-h-screen bg-gray-50 dark:bg-gray-900 pb-20 md:pb-10">
    
    <div class="bg-white dark:bg-gray-800 shadow-sm border-b border-gray-200 dark:border-gray-700 sticky top-0 z-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex justify-between items-center mb-4">
                <div>
                    <h2 class="text-lg font-bold text-gray-800 dark:text-gray-100 flex items-center gap-2">
                        <a href="{{ route('dashboard') }}" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        </a>
                        #{{ $transaction->code }}
                    </h2>
                    <p class="text-xs text-gray-500 dark:text-gray-400 ml-7">
                        Total: <span class="font-bold text-indigo-600">Rp {{ number_format($transaction->total_amount) }}</span>
                    </p>
                </div>
                <div class="text-right">
                    <span class="px-3 py-1 bg-indigo-100 text-indigo-800 text-xs font-bold rounded-full uppercase tracking-wide">
                        {{ str_replace('_', ' ', $transaction->status) }}
                    </span>
                </div>
            </div>

            <div class="relative">
                <div class="overflow-hidden h-2 mb-4 text-xs flex rounded bg-gray-200 dark:bg-gray-700">
                    @php
                        $progress = match($transaction->status) {
                            'unpaid' => 10,
                            'pending_approval' => 30,
                            'processing' => 50,
                            'sent' => 80,
                            'done' => 100,
                            'cancelled' => 0,
                            default => 0
                        };
                        $color = $transaction->status == 'cancelled' ? 'bg-red-500' : 'bg-indigo-500';
                    @endphp
                    <div style="width: {{ $progress }}%" class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center {{ $color }} transition-all duration-500"></div>
                </div>
                <div class="flex justify-between text-[10px] text-gray-400 font-medium uppercase tracking-wider">
                    <span class="{{ $progress >= 10 ? 'text-indigo-600 font-bold' : '' }}">Bayar</span>
                    <span class="{{ $progress >= 30 ? 'text-indigo-600 font-bold' : '' }}">Validasi</span>
                    <span class="{{ $progress >= 50 ? 'text-indigo-600 font-bold' : '' }}">Proses</span>
                    <span class="{{ $progress >= 80 ? 'text-indigo-600 font-bold' : '' }}">Dikirim</span>
                    <span class="{{ $progress >= 100 ? 'text-green-600 font-bold' : '' }}">Selesai</span>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-1 space-y-6 order-2 lg:order-1">
            
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                <h3 class="text-gray-800 dark:text-gray-200 font-bold text-lg mb-4 border-b border-gray-100 dark:border-gray-700 pb-2">Status & Aksi</h3>

                {{-- A. FASE BAYAR (PEMBELI) --}}
                @if($transaction->status == 'unpaid' && Auth::id() == $transaction->buyer_id)
                    <div class="space-y-4">
                        <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-xl border border-blue-100 dark:border-blue-800">
                            <p class="text-sm text-gray-600 dark:text-gray-300 mb-1">Silakan transfer ke:</p>
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-lg text-gray-800 dark:text-white">BCA 12345678</span>
                                <button onclick="navigator.clipboard.writeText('12345678')" class="text-blue-600 text-xs font-bold hover:underline">COPY</button>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">a.n PT Rekber Amanah</p>
                            <div class="mt-3 pt-3 border-t border-blue-200 dark:border-blue-800">
                                <p class="text-xs text-gray-500">Berita Transfer:</p>
                                <p class="font-mono font-bold text-gray-800 dark:text-white">{{ $transaction->code }}</p>
                            </div>
                        </div>

                        <form wire:submit.prevent="uploadProof" class="space-y-3">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Upload Bukti Transfer</label>
                            <div class="flex items-center justify-center w-full">
                                <label class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed rounded-xl cursor-pointer bg-gray-50 hover:bg-gray-100 dark:bg-gray-700 dark:border-gray-600 dark:hover:border-gray-500 dark:hover:bg-gray-600 transition">
                                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                        @if($paymentProof)
                                            <p class="text-sm text-green-500 font-bold">File Dipilih: {{ $paymentProof->getClientOriginalName() }}</p>
                                        @else
                                            <svg class="w-8 h-8 mb-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">Klik untuk upload gambar</p>
                                        @endif
                                    </div>
                                    <input type="file" wire:model="paymentProof" class="hidden" accept="image/*">
                                </label>
                            </div>
                            @error('paymentProof') <span class="text-red-500 text-xs block">{{ $message }}</span> @enderror
                            
                            <button type="submit" wire:loading.attr="disabled" class="w-full bg-indigo-600 text-white py-3 rounded-xl font-bold hover:bg-indigo-700 transition shadow-lg shadow-indigo-200 dark:shadow-none">
                                <span wire:loading.remove>Kirim Bukti</span>
                                <span wire:loading>Mengupload...</span>
                            </button>
                        </form>
                    </div>

                {{-- B. FASE MENUNGGU VALIDASI --}}
                @elseif($transaction->status == 'pending_approval')
                    <div class="text-center py-6">
                        <div class="animate-pulse bg-yellow-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-3">
                            <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h4 class="font-bold text-gray-800 dark:text-white">Menunggu Validasi</h4>
                        <p class="text-sm text-gray-500 mt-1">Admin sedang mengecek pembayaran Anda. Mohon tunggu maksimal 1x24 jam.</p>
                    </div>

                {{-- C. FASE PROSES (PENJUAL KIRIM DATA) --}}
                @elseif($transaction->status == 'processing' && Auth::id() == $transaction->seller_id)
                    <div class="space-y-4">
                        <div class="bg-green-50 dark:bg-green-900/20 p-4 rounded-xl border border-green-100 dark:border-green-800">
                            <h4 class="font-bold text-green-800 dark:text-green-400 flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Dana Diamankan
                            </h4>
                            <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">Pembayaran pembeli valid. Silakan kirim detail pesanan.</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Data Pesanan / Akun / Resi</label>
                            <textarea wire:model="deliveryNote" rows="4" class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-indigo-500 focus:border-indigo-500 shadow-sm" placeholder="Masukkan link download, username/password, atau nomor resi..."></textarea>
                        </div>
                        <button wire:click="sendProduct" class="w-full bg-green-600 text-white py-3 rounded-xl font-bold hover:bg-green-700 transition shadow-lg shadow-green-200 dark:shadow-none">
                            Kirim ke Pembeli
                        </button>
                    </div>
                
                {{-- D. FASE REVIEW (PEMBELI TERIMA DATA) --}}
                @elseif($transaction->status == 'sent')
                    <div class="space-y-4">
                        <div class="bg-purple-50 dark:bg-purple-900/20 p-4 rounded-xl border border-purple-100 dark:border-purple-800">
                            <h4 class="font-bold text-purple-800 dark:text-purple-400 mb-2">Data dari Penjual:</h4>
                            <div class="bg-white dark:bg-gray-900 p-3 rounded-lg border border-gray-200 dark:border-gray-700 font-mono text-sm text-gray-800 dark:text-gray-200 break-all">
                                {{ $transaction->delivery_note }}
                            </div>
                        </div>

                        @if(Auth::id() == $transaction->buyer_id)
                            <div class="text-center">
                                <p class="text-sm text-gray-500 mb-3">Cek data di atas. Jika sesuai, selesaikan pesanan agar dana diteruskan ke penjual.</p>
                                <button wire:click="confirmReceived" class="w-full bg-indigo-600 text-white py-3 rounded-xl font-bold hover:bg-indigo-700 transition shadow-lg shadow-indigo-200 dark:shadow-none">
                                    ✅ Pesanan Sesuai & Selesai
                                </button>
                            </div>
                        @else
                            <p class="text-sm text-center text-gray-500 italic">Menunggu konfirmasi pembeli...</p>
                        @endif
                    </div>

                {{-- E. SELESAI --}}
                @elseif($transaction->status == 'done')
                    <div class="text-center py-6">
                        <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-3">
                            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <h4 class="font-bold text-gray-800 dark:text-white">Transaksi Sukses!</h4>
                        <p class="text-sm text-gray-500 mt-1">Dana telah diteruskan ke saldo penjual.</p>
                    </div>
                @endif
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 hidden lg:block">
                 <h4 class="font-bold text-gray-800 dark:text-gray-200 text-sm mb-3">Panduan Aman</h4>
                 <ul class="text-xs text-gray-500 dark:text-gray-400 space-y-2 list-disc ml-4">
                     <li>Jangan berikan password email Anda.</li>
                     <li>Selalu cek data sebelum konfirmasi selesai.</li>
                     <li>Gunakan kolom chat untuk bukti jika ada sengketa.</li>
                 </ul>
            </div>
        </div>

        <div class="lg:col-span-2 order-1 lg:order-2 flex flex-col h-[600px] lg:h-[700px] bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden relative">
            
            <div class="p-4 border-b border-gray-100 dark:border-gray-700 bg-white dark:bg-gray-800 z-10 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-gray-800 dark:text-gray-200">Diskusi Transaksi</h3>
                    <p class="text-xs text-green-500 flex items-center gap-1">
                        <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span> Online & Terenkripsi
                    </p>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto p-4 space-y-4 bg-gray-50 dark:bg-gray-900/50" id="chatContainer" wire:poll.3000ms>
                @forelse($messages as $msg)
                    @php 
                        $isMe = $msg->user_id == Auth::id(); 
                    @endphp
                    
                    <div class="flex w-full {{ $isMe ? 'justify-end' : 'justify-start' }}">
                        <div class="flex max-w-[80%] md:max-w-[70%] {{ $isMe ? 'flex-row-reverse' : 'flex-row' }} items-end gap-2">
                            
                            <div class="flex-shrink-0 w-8 h-8 rounded-full bg-gray-300 flex items-center justify-center text-xs font-bold text-gray-600">
                                {{ substr($msg->user->name, 0, 1) }}
                            </div>

                            <div class="px-4 py-2 text-sm shadow-sm relative group
                                {{ $isMe 
                                    ? 'bg-indigo-600 text-white rounded-2xl rounded-tr-none' 
                                    : 'bg-white dark:bg-gray-700 dark:text-gray-200 text-gray-800 rounded-2xl rounded-tl-none border border-gray-100 dark:border-gray-600' 
                                }}">
                                <p>{{ $msg->message }}</p>
                                <span class="text-[10px] opacity-70 mt-1 block {{ $isMe ? 'text-indigo-200' : 'text-gray-400' }} text-right">
                                    {{ $msg->created_at->format('H:i') }}
                                </span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-10">
                        <p class="text-gray-400 text-sm">Belum ada pesan. Mulai diskusi sekarang.</p>
                    </div>
                @endforelse
            </div>

            <div class="p-4 bg-white dark:bg-gray-800 border-t border-gray-100 dark:border-gray-700">
                <form wire:submit.prevent="sendMessage" class="flex gap-2 items-end">
                    <div class="flex-1 relative">
                        <input wire:model="messageBody" type="text" 
                            class="w-full pl-4 pr-10 py-3 rounded-full border-gray-200 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-indigo-500 focus:border-indigo-500 shadow-sm" 
                            placeholder="Ketik pesan...">
                    </div>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white p-3 rounded-full shadow-lg transition transform hover:scale-105 flex items-center justify-center">
                        <svg class="w-5 h-5 translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>

<script>
    // Auto scroll ke bawah saat chat dimuat atau ada pesan baru
    document.addEventListener('livewire:initialized', () => {
        const chatContainer = document.getElementById('chatContainer');
        
        const scrollBottom = () => {
            if(chatContainer) chatContainer.scrollTop = chatContainer.scrollHeight;
        }

        scrollBottom();

        // Listener jika ada update dari Livewire
        Livewire.hook('morph.updated', ({ el, component }) => {
            scrollBottom();
        });
    });
</script>