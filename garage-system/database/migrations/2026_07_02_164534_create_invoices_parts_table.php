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
        Schema::create('invoices_parts', function (Blueprint $table) {
            $table->id();

            $table->string('part_name');
            $table->integer('quantity');
            $table->decimal('unit_price',10,2);
            $table->decimal('total',10,2);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices_parts');
    }
};
