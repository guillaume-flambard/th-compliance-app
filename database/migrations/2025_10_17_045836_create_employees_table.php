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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('nationality');
            $table->boolean('is_thai_national');
            $table->enum('position_level', ['staff', 'manager', 'director'])->default('staff');
            $table->date('hired_at');
            $table->date('work_permit_expires_at')->nullable();
            $table->decimal('monthly_salary', 10, 2);
            $table->boolean('social_security_enrolled')->default(false);
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['company_id', 'is_thai_national']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
