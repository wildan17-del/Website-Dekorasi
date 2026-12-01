<?php

namespace Database\Seeders;

use App\Models\BlockedDate;
use App\Models\Decoration;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        if (Order::count() > 0) {
            return; // jangan duplikat kalau seeder dijalankan ulang
        }

        $user = User::where('email', 'budi@example.test')->first();
        $decorations = Decoration::active()->get();

        if (! $user || $decorations->isEmpty()) {
            return;
        }

        $makeOrder = function (array $attributes) use ($user, $decorations) {
            $decoration = $attributes['decoration'] ?? $decorations->random();

            return Order::create([
                'order_code' => Order::generateOrderCode(),
                'user_id' => $user->id,
                'decoration_id' => $decoration->id,
                'event_date' => $attributes['event_date'],
                'event_location' => $attributes['event_location'],
                'notes' => $attributes['notes'] ?? null,
                'total_price' => $decoration->price,
                'dp_amount' => $decoration->dp_amount,
                'status' => $attributes['status'],
                'admin_note' => $attributes['admin_note'] ?? null,
            ]);
        };

        // 1. Pesanan baru menunggu konfirmasi
        $makeOrder([
            'event_date' => now()->addDays(30)->toDateString(),
            'event_location' => 'Gedung Serbaguna Muntilan, Jl. Magelang KM 12',
            'notes' => 'Acara mulai jam 10.00, mohon pasang H-1.',
            'status' => 'menunggu',
        ]);

        // 2. Dikonfirmasi, DP sudah diterima
        $orderDp = $makeOrder([
            'event_date' => now()->addDays(21)->toDateString(),
            'event_location' => 'Ballroom Hotel Amanah, Magelang',
            'status' => 'dp_dibayar',
        ]);

        Payment::create([
            'order_id' => $orderDp->id,
            'type' => 'dp',
            'amount' => $orderDp->dp_amount,
            'proof_image' => 'payments/demo-bukti-dp.jpg',
            'status' => 'diterima',
            'paid_at' => now()->subDays(3),
        ]);

        // 3. Sudah lunas
        $orderLunas = $makeOrder([
            'event_date' => now()->addDays(14)->toDateString(),
            'event_location' => 'Kediaman Keluarga, Jl. Ahmad Yani No. 8 Magelang',
            'status' => 'lunas',
        ]);

        Payment::create([
            'order_id' => $orderLunas->id,
            'type' => 'dp',
            'amount' => $orderLunas->dp_amount,
            'proof_image' => 'payments/demo-bukti-dp.jpg',
            'status' => 'diterima',
            'paid_at' => now()->subDays(10),
        ]);

        Payment::create([
            'order_id' => $orderLunas->id,
            'type' => 'pelunasan',
            'amount' => (float) $orderLunas->total_price - (float) $orderLunas->dp_amount,
            'proof_image' => 'payments/demo-bukti-lunas.jpg',
            'status' => 'diterima',
            'paid_at' => now()->subDays(2),
        ]);

        // 4. Acara sudah selesai
        $makeOrder([
            'event_date' => now()->subDays(7)->toDateString(),
            'event_location' => 'Pendopo Kabupaten Magelang',
            'status' => 'selesai',
        ]);

        // 5. Ditolak admin
        $makeOrder([
            'event_date' => now()->addDays(5)->toDateString(),
            'event_location' => 'Taman Bungker, Borobudur',
            'status' => 'batal',
            'admin_note' => 'Tanggal sudah terisi pesanan lain, silakan pilih tanggal berikutnya.',
        ]);

        // Tanggal diblokir
        BlockedDate::firstOrCreate(
            ['date' => now()->addDays(25)->toDateString()],
            ['reason' => 'libur - tim full untuk acara lain']
        );
    }
}
