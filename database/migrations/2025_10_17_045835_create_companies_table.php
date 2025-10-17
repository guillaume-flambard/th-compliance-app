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
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('tax_id')->unique()->nullable();
            $table->string('registration_number')->unique()->nullable();
            $table->decimal('registered_capital', 15, 2)->default(0);
            $table->integer('thai_shareholders')->default(0);
            $table->integer('foreign_shareholders')->default(0);
            $table->integer('thai_employees')->default(0);
            $table->integer('foreign_employees')->default(0);
            $table->enum('structure_type', [
                'thai_limited',
                'boi_promoted',
                'fbl',
                'treaty_of_amity'
            ])->default('thai_limited');
            $table->boolean('ratio_compliant')->default(false);
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
