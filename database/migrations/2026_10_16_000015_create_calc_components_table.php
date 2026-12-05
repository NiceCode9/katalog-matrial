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
        Schema::create('calc_components', function (Blueprint $table) {
            $table->id();
            $table->foreignId('calc_method_id')->constrained()->cascadeOnDelete();
            // restrictOnDelete: produk yang dipakai BOM kalkulator tidak boleh terhapus sembarangan
            $table->foreignId('product_id')->constrained()->restrictOnDelete();
            $table->decimal('ratio', 12, 4);
            $table->string('formula', 40)->nullable();
            $table->string('rounding', 20)->default('auto');
            $table->decimal('min_qty', 12, 4)->default(0);
            $table->string('note', 200)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('calc_components');
    }
};
