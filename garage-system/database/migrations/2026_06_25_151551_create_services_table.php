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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
$table->foreignId('vehicle_id')->constrained()->onDelete('cascade');

            $table->string('service_type');
            $table->string('priority');

            $table->text('complaint');
            $table->text('notes')->nullable();

            $table->date('service_date');

            $table->enum('status',[
                'Pending',
                'Assigned',
                'In Progress',
                'Completed'
            ])->default('Pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
