<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    use HasFactory;

    // 1. DAFTARKAN SEMUA KOLOM YANG BOLEH DIISI
    protected $fillable = [
        'code',
        'buyer_id',
        'seller_id',
        'amount',
        'admin_fee',
        'total_amount',
        'status',
        'payment_proof',
        'delivery_note',
    ];

    // 2. RELASI KE PEMBELI
    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    // 3. RELASI KE PENJUAL
    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    // 4. RELASI KE PESAN/CHAT
    public function messages(): HasMany
    {
        return $this->hasMany(TransactionMessage::class);
    }
}