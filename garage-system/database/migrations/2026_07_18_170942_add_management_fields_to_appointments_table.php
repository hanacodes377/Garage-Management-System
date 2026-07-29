<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {

            // Secure link token
            $table->string('token')
                  ->unique()
                  ->nullable()
                  ->after('status');


            // Reason for rejection/cancellation
            $table->text('reason')
                  ->nullable()
                  ->after('token');


            // Cancellation date/time
            $table->timestamp('cancelled_at')
                  ->nullable()
                  ->after('reason');

        });
    }


    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {

            $table->dropColumn([
                'token',
                'reason',
                'cancelled_at'
            ]);

        });
    }
};