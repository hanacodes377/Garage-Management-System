<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->string('payment_method')->nullable();

            $table->string('card_number')->nullable();
            $table->string('card_holder')->nullable();
            $table->string('reference_no')->nullable();
            $table->string('card_type')->nullable();

        $table->string('transaction_id')->nullable();

       $table->string('bank_name')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn([
                'payment_method',
                'card_number',
                'card_holder',
                'reference_no'
                 ]);
        });
    }
};
