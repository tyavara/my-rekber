use Illuminate\Support\Facades\Schedule;
use App\Models\Transaction;
use Carbon\Carbon;

// Jalankan setiap jam
Schedule::call(function () {
    
    // Cari transaksi status 'sent' yang update terakhirnya > 48 jam yang lalu
    $expiredTransactions = Transaction::where('status', 'sent')
        ->where('updated_at', '<', Carbon::now()->subHours(48))
        ->get();

    foreach ($expiredTransactions as $trx) {
        $trx->update(['status' => 'done']);
        // Logika tambah saldo penjual disini
        // Notification::send($trx->seller, new TransactionCompleted($trx));
    }

})->hourly();