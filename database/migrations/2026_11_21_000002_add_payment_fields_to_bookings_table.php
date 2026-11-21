<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('payment_method')->default('cash')->after('status');
            $table->string('payment_status')->default('unpaid')->after('payment_method');
            $table->string('payment_reference')->nullable()->after('payment_status');
            $table->text('qr_code_url')->nullable()->after('payment_reference');
            $table->timestamp('paid_at')->nullable()->after('qr_code_url');
        });

        DB::table('bookings')->orderBy('id')->get()->each(function ($booking) {
            DB::table('bookings')->where('id', $booking->id)->update([
                'payment_method' => 'cash',
                'payment_status' => $booking->status === 'confirmed' ? 'paid' : 'unpaid',
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn([
                'payment_method',
                'payment_status',
                'payment_reference',
                'qr_code_url',
                'paid_at',
            ]);
        });
    }
};
