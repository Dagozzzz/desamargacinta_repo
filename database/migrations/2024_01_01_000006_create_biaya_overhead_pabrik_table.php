<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('biaya_overhead_pabrik')) {
            Schema::create('biaya_overhead_pabrik', function (Blueprint $table) {
                $table->integer('id_bop', true); // AUTO_INCREMENT
                $table->string('komponen_biaya', 100);
                $table->decimal('total_biaya', 15, 2)->default(0.00);
            });
        }
    }

    public function down(): void
    {
        //
    }
};
