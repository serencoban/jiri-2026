<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('implementations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('contact_id')->constrained('contacts')->cascadeOnDelete();;
            $table->foreignId('assignment_id')->constrained()->cascadeOnDelete();
            $table->json('links');
            $table->boolean('is_excluded')->default(false);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('implementations');
    }
};
