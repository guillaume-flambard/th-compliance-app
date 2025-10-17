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
        Schema::create('licenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->enum('type', [
                'hotel_type_1',
                'hotel_type_2',
                'hotel_type_3',
                'hotel_type_4',
                'non_hotel_accommodation',
                'work_permit',
                'food_license',
                'liquor_license',
                'entertainment_license',
                'building_permit'
            ]);
            $table->string('license_number')->unique();
            $table->date('issued_at');
            $table->date('expires_at');
            $table->enum('status', ['valid', 'expiring_soon', 'expired'])->default('valid');
            $table->integer('rooms')->nullable(); // For hotel licenses
            $table->string('document_path')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['company_id', 'type']);
            $table->index('expires_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('licenses');
    }
};
