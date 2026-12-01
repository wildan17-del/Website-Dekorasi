<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('decoration_id')->constrained()->cascadeOnDelete();
            $table->date('event_date');
            $table->text('event_location');
            $table->text('notes')->nullable();
            $table->decimal('total_price', 12, 2);
            $table->decimal('dp_amount', 12, 2);
            $table->enum('status', [
                'menunggu', 'dikonfirmasi', 'dp_dibayar', 'lunas', 'selesai', 'batal',
            ])->default('menunggu');
            $table->text('admin_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
