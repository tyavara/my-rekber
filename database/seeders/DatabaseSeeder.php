<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Setting;
use App\Models\Transaction;
use App\Models\TransactionMessage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat User Admin (Super Admin)
        $admin = User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'role' => 'admin', // Penting: role admin
                'email_verified_at' => now(),
            ]
        );

        // 2. Buat User Pembeli (Buyer)
        $buyer = User::firstOrCreate(
            ['email' => 'pembeli@gmail.com'],
            [
                'name' => 'Budi Pembeli',
                'password' => Hash::make('password'),
                'role' => 'user',
                'email_verified_at' => now(),
            ]
        );

        // 3. Buat User Penjual (Seller)
        $seller = User::firstOrCreate(
            ['email' => 'penjual@gmail.com'],
            [
                'name' => 'Siti Penjual',
                'password' => Hash::make('password'),
                'role' => 'user',
                'email_verified_at' => now(),
            ]
        );

        // 4. Buat Pengaturan Awal (Settings)
        $settings = [
            ['key' => 'admin_fee', 'value' => '5000'], // Biaya admin flat
            ['key' => 'site_name', 'value' => 'Rekber Amanah'],
            ['key' => 'bank_info', 'value' => 'BCA 1234567890 a.n PT Rekber'],
        ];

        foreach ($settings as $setting) {
            Setting::firstOrCreate(
                ['key' => $setting['key']],
                ['value' => $setting['value']]
            );
        }

        // 5. Buat Dummy Transaksi (Status: UNPAID)
        // Agar kita bisa langsung tes login sebagai pembeli dan upload bukti
        $transaction = Transaction::firstOrCreate(
            ['code' => 'INV-20250001'],
            [
                'buyer_id' => $buyer->id,
                'seller_id' => $seller->id,
                'amount' => 100000,      // Harga Barang
                'admin_fee' => 5000,     // Biaya Admin
                'total_amount' => 105000,// Total Transfer
                'status' => 'unpaid',    // Status awal
                'created_at' => now(),
            ]
        );

        // 6. Buat Dummy Chat di dalam transaksi tersebut
        TransactionMessage::create([
            'transaction_id' => $transaction->id,
            'user_id' => $buyer->id,
            'message' => 'Halo gan, barang ini ready kah? Saya mau checkout via rekber.',
            'created_at' => Carbon::now()->subMinutes(10),
        ]);

        TransactionMessage::create([
            'transaction_id' => $transaction->id,
            'user_id' => $seller->id,
            'message' => 'Ready gan, silahkan diproses. Nanti langsung saya kirim datanya setelah pembayaran diverifikasi admin.',
            'created_at' => Carbon::now()->subMinutes(5),
        ]);

        $this->command->info('Database seeded successfully!');
        $this->command->info('---------------------------------------');
        $this->command->info('Admin Login   : admin@admin.com / password');
        $this->command->info('Pembeli Login : pembeli@gmail.com / password');
        $this->command->info('Penjual Login : penjual@gmail.com / password');
        $this->command->info('Cek Transaksi : Login sebagai pembeli -> buka /transaction/INV-20250001');
    }
}