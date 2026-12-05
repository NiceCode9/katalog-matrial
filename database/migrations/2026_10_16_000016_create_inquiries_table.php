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
            $table->string('code', 20)->unique();
            $table->string('submission_token', 36)->unique();
            $table->string('type', 20);
            $table->string('source', 30);
            $table->string('company_name')->nullable();
            $table->string('pic_name');
            $table->string('phone', 30);
            $table->string('email');
            $table->string('project_name')->nullable();
            $table->string('project_value_range', 60)->nullable();
            $table->string('payment_pref', 20)->nullable();
            $table->text('message')->nullable();
            $table->string('file_path')->nullable();
            $table->string('file_name')->nullable();
            $table->json('payload')->nullable();
            $table->string('status', 20)->default('baru');
            $table->text('internal_note')->nullable();
            $table->timestamp('consented_at')->nullable();
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('handled_at')->nullable();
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
