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
        Schema::create('regulations', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->enum('category', [
                'licensing',
                'taxation',
                'labor',
                'immigration',
                'property',
                'general'
            ]);
            $table->text('content');
            $table->text('summary')->nullable();
            $table->date('effective_from')->nullable();
            $table->date('effective_until')->nullable();
            $table->string('source_url')->nullable();
            $table->json('tags')->nullable();
            $table->timestamps();
        });

        // Add full-text search index (MySQL/MariaDB only)
        if (config('database.default') === 'mysql') {
            DB::statement('ALTER TABLE regulations ADD FULLTEXT fulltext_index (title, content, summary)');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('regulations');
    }
};
