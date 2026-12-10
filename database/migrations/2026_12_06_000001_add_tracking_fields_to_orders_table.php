<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('qc_at')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->string('courier')->nullable();
            $table->string('tracking_number')->nullable();
        });

        DB::table('orders')->where('order_status', 'diproses')->update(['order_status' => 'confirmed']);
        DB::table('orders')->whereNull('confirmed_at')->update(['confirmed_at' => DB::raw('created_at')]);
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['confirmed_at', 'qc_at', 'shipped_at', 'completed_at', 'courier', 'tracking_number']);
        });
    }
};
