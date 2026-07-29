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
        Schema::table('vehicles',function(Blueprint $table){
              $table->string('brand')->after('vehicle_number');
              $table->string('model')->after('vehicle_number');
              $table->string('engine_number')->after('vehicle_number');
              $table->string('contact_name')->nullable();
              $table->string('contact_phone')->nullable();
              $table->string('relationship')->nullable();

        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::table('vehicles', function (Blueprint $table) {
        $table->dropColumn('brand');
        $table->dropColumn('model');
         $table->dropColumn('contact_name');
        $table->dropColumn('contact_phone');
        $table->dropColumn('relationship');
    });
    }
};
