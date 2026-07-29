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
        Schema::create('mechanicdash', function (Blueprint $table) {
            $table->id();
             $table->string('job_id')->unique(); // e.g., #JOB-00125
        $table->string('customer_name');
        $table->string('vehicle_plate');
        $table->string('service_type');
        $table->date('assigned_date');
        $table->string('status')->default('Pending'); // Pending, In Progress, Completed
        $table->text('description')->nullable();
        $table->foreignId('mechanic_id')->constrained('users')->onDelete('cascade'); // Assuming mechanics are users
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mechanicdash');
    }
};
