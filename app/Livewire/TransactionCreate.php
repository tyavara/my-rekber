<?php

namespace App\Livewire;

use App\Models\Setting;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;

class TransactionCreate extends Component
{
    #[Title('Buat Transaksi Baru')]

    public $seller_email;
    public $amount;
    public $description; // Opsional: deskripsi barang
    
    // Properti hitungan (Computed)
    public $admin_fee = 0;
    public $total_amount = 0;

    public function mount()
    {
        // Ambil biaya admin dari database setting (default 5000 jika tidak ada)
        $this->admin_fee = (int) Setting::where('key', 'admin_fee')->value('value') ?? 5000;
    }

    // Setiap kali input 'amount' berubah, hitung ulang total
    public function updatedAmount()
    {
        $numericAmount = (int) $this->amount;
        $this->total_amount = $numericAmount + $this->admin_fee;
    }

    public function createTransaction()
    {
        // 1. Validasi Input
        $this->validate([
            'seller_email' => [
                'required', 
                'email', 
                'exists:users,email', // Email harus ada di tabel users
                'different:email_user' // Tidak boleh email sendiri (custom logic di bawah)
            ],
            'amount' => 'required|numeric|min:10000', // Minimal transaksi 10rb
            'description' => 'nullable|string|max:255',
        ], [
            'seller_email.exists' => 'Email penjual tidak ditemukan.',
            'seller_email.different' => 'Anda tidak bisa bertransaksi dengan diri sendiri.',
            'amount.min' => 'Nilai transaksi minimal Rp 10.000',
        ]);

        // Cek manual agar tidak transaksi ke diri sendiri
        if ($this->seller_email === Auth::user()->email) {
            $this->addError('seller_email', 'Anda tidak bisa memasukkan email sendiri.');
            return;
        }

        // 2. Ambil data Penjual
        $seller = User::where('email', $this->seller_email)->first();

        // 3. Generate Kode Unik (INV-TAHUN-RANDOM)
        $code = 'INV-' . date('Y') . rand(10000, 99999);

        // 4. Simpan ke Database
        $transaction = Transaction::create([
            'code' => $code,
            'buyer_id' => Auth::id(),
            'seller_id' => $seller->id,
            'amount' => $this->amount,
            'admin_fee' => $this->admin_fee,
            'total_amount' => $this->amount + $this->admin_fee,
            'status' => 'unpaid',
            'delivery_note' => $this->description, // Simpan deskripsi sementara di sini
        ]);

        // 5. Redirect ke Room Transaksi
        return redirect()->route('transaction.room', $transaction->code);
    }

    public function render()
    {
        return view('livewire.transaction-create')->layout('layouts.app');
    }
}