<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{

    public function up(): void
    {
        Schema::table('invoices_parts', function (Blueprint $table) {

            if (!Schema::hasColumn('invoice_parts','invoice_id')) {

    $table->foreignId('invoice_id')
          ->constrained()
          ->cascadeOnDelete();

}

        });
    }


    public function down(): void
    {
        Schema::table('invoices_parts', function (Blueprint $table) {

            $table->dropForeign(['invoice_id']);

            $table->dropColumn('invoice_id');

        });
    }

};