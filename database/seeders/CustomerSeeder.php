<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Design;
use App\Models\Payment;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin Auliia Decoration',
            'email' => 'admin@auliia.id',
            'password' => 'password',
            'role' => 'admin',
            'phone' => '081111111111',
        ]);

        $customer = User::create([
            'name' => 'Siti Aminah',
            'email' => 'customer@auliia.id',
            'password' => 'password',
            'role' => 'customer',
            'phone' => '081298765432',
            'address' => 'Jl. Merdeka No. 10, Magelang',
        ]);

        $vendor = Vendor::where('is_verified', true)->first();
        $package = $vendor?->packages()->where('tier', 'gold')->first();
        $theme = 'rustic';

        $design = Design::create([
            'user_id' => $customer->id,
            'vendor_id' => $vendor?->id,
            'title' => 'Pernikahan Rustic di Magelang',
            'theme' => $theme,
            'color' => '#e8dcc0',
            'flowers' => 'Baby Breath',
            'ornaments' => 'Rangkaian Daun',
            'pelaminan' => 'Rustic Kayu',
            'notes' => 'Ingin suasana hangat dengan pencahayaan kuning.',
            'status' => 'sent',
        ]);

        if ($package && $vendor) {
            $booking = Booking::create([
                'booking_code' => 'AD-'.now()->format('Ymd').'-DEMO01',
                'user_id' => $customer->id,
                'vendor_id' => $vendor->id,
                'package_id' => $package->id,
                'design_id' => $design->id,
                'customer_name' => $customer->name,
                'phone' => $customer->phone,
                'wedding_date' => now()->addMonths(3)->toDateString(),
                'address' => 'Jl. Merdeka No. 10, Magelang',
                'location' => 'Gedung Wirasena, Magelang',
                'notes' => 'Mohon bawa contoh bunga baby breath.',
                'total_amount' => $package->price,
                'dp_amount' => round($package->price * 0.5),
                'remaining_amount' => $package->price - round($package->price * 0.5),
                'status' => 'accepted',
            ]);

            Payment::create([
                'booking_id' => $booking->id,
                'type' => 'dp',
                'amount' => $booking->dp_amount,
                'method' => 'transfer',
                'status' => 'paid',
                'proof_code' => 'TRX-DEMODP1',
                'paid_at' => now()->subDays(2),
            ]);

            Payment::create([
                'booking_id' => $booking->id,
                'type' => 'final',
                'amount' => $booking->remaining_amount,
                'status' => 'unpaid',
            ]);
        }

        unset($admin);
    }
}
