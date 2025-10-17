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
        Schema::create('tax_filings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['cit', 'vat', 'withholding', 'social_security']);
            $table->string('filing_period'); // e.g., "2024-Q1", "2024-01"
            $table->date('due_date');
            $table->date('filed_at')->nullable();
            $table->enum('status', ['pending', 'filed', 'late', 'overdue'])->default('pending');
            $table->decimal('amount', 15, 2)->nullable();
            $table->string('reference_number')->nullable();
            $table->string('document_path')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['company_id', 'type', 'filing_period']);
            $table->index('due_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tax_filings');
    }
};
