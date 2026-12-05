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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('sku', 40)->unique();
            $table->string('slug')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->foreignId('category_id')->constrained();
            $table->foreignId('brand_id')->nullable()->constrained();
            $table->foreignId('base_unit_id')->constrained('units');
            $table->foreignId('sell_unit_id')->constrained('units');
            $table->decimal('sell_unit_qty', 12, 4)->default(1);
            $table->decimal('sell_rounding', 6, 4)->default(1);
            $table->unsignedBigInteger('base_price');
            $table->decimal('moq', 12, 4)->default(1);
            $table->decimal('weight_kg', 10, 3)->nullable();
            $table->decimal('min_stock', 12, 4)->default(0);
            $table->string('image')->nullable();
            $table->string('image_path')->nullable();
            $table->string('badge_note', 60)->nullable();
            $table->string('badge_tone', 20)->nullable();
            $table->string('standard_code', 60)->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['category_id', 'is_active']);
            $table->index('base_price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
