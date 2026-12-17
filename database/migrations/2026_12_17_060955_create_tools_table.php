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
        Schema::create('tools', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code');
            $table->string('name');
            $table->boolean('is_active')->default(true);
            $table->foreignUuid('category_id')->index()->constrained('categories')->cascadeOnDelete();
            $table->string('active_code')->nullable()->storedAs('CASE WHEN deleted_at IS NULL THEN code ELSE NULL END');
            $table->timestamps();
            $table->softDeletes();
            $table->index(['deleted_at', 'name']);
            $table->index(['deleted_at', 'code']);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tools');
    }
};
