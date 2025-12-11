<?php

namespace App\Livewire;

use App\Models\Transaction;
use App\Models\TransactionMessage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;

class TransactionRoom extends Component
{
    use WithFileUploads;

    public Transaction $transaction;
    public $messageBody; // Untuk chat
    public $paymentProof; // Untuk upload bukti transfer
    public $deliveryNote; // Untuk penjual kirim data

    // Agar chat update otomatis setiap 2 detik
    protected $listeners = ['refreshComponent' => '$refresh']; 

    public function mount($code)
    {
        $this->transaction = Transaction::where('code', $code)
            ->where(fn($q) => $q->where('buyer_id', Auth::id())->orWhere('seller_id', Auth::id()))
            ->firstOrFail();
    }

    // --- FITUR CHAT ---
    public function sendMessage()
    {
        $this->validate(['messageBody' => 'required']);

        TransactionMessage::create([
            'transaction_id' => $this->transaction->id,
            'user_id' => Auth::id(),
            'message' => $this->messageBody
        ]);

        $this->messageBody = '';
    }

    // --- ALUR PEMBELI ---
    public function uploadProof()
    {
        $this->validate(['paymentProof' => 'image|max:2048']); // Max 2MB
        
        $path = $this->paymentProof->store('proofs', 'public');
        
        $this->transaction->update([
            'payment_proof' => $path,
            'status' => 'pending_approval' // Status berubah -> Admin Cek
        ]);
    }

    public function confirmReceived()
    {
        // Pembeli konfirmasi barang diterima
        $this->transaction->update(['status' => 'done']);
        // TODO: Trigger logika saldo penjual bertambah disini
    }

    // --- ALUR PENJUAL ---
    public function sendProduct()
    {
        $this->validate(['deliveryNote' => 'required']);
        
        $this->transaction->update([
            'delivery_note' => $this->deliveryNote,
            'status' => 'sent'
        ]);
    }

    public function render()
    {
        return view('livewire.transaction-room', [
            'messages' => $this->transaction->messages()->with('user')->latest()->get()
        ])->layout('layouts.app');
    }
}