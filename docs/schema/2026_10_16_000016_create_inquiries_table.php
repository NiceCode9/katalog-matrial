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
        Schema::create('inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20);
            $table->string('company_name')->nullable();
            $table->string('pic_name');
            $table->string('phone', 30);
            $table->string('email');
            $table->string('project_name')->nullable();
            $table->string('project_value_range', 60)->nullable();
            $table->string('payment_pref', 20)->nullable();
            $table->text('message')->nullable();
            $table->string('file_path')->nullable();
            $table->json('payload')->nullable();
            $table->string('status', 20)->default('baru');
            $table->timestamps();

            $table->index(['type', 'status', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inquiries');
    }
};
