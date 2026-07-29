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
        Schema::table('services', function (Blueprint $table) {
            $table->string('phone')->nullable();
            $table->string('model')->nullable();
            $table->string('year')->nullable();
            $table->string('mileage')->nullable();
            $table->foreignId('mechanic_id')
            ->constrained()
            ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn([
                'phone',
                'model',
                'year',
                'mileage',
                'mechanic'
            ]);
        });
    }
};
