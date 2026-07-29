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
            // remove old mechanic text column
            $table->dropColumn('mechanic');

            // add mechanic relationship
            $table->foreignId('mechanic_id')
                ->nullable()
                ->after('vehicle_id')
                ->constrained('mechanics')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
             $table->dropForeign(['mechanic_id']);

            $table->dropColumn('mechanic_id');

            $table->string('mechanic')->nullable();
        });
    }
};
