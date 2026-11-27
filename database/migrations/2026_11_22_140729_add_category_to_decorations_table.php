<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('decorations', function (Blueprint $table) {
            $table->string('category')->default('pernikahan')->after('theme')->index();
        });

        // Data lama: tema modern dipakai untuk backdrop lamaran, rustic untuk wisuda.
        DB::table('decorations')->where('theme', 'modern')->update(['category' => 'lamaran']);
        DB::table('decorations')->where('theme', 'rustic')->update(['category' => 'wisuda']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('decorations', function (Blueprint $table) {
            $table->dropIndex(['category']);
            $table->dropColumn('category');
        });
    }
};
