<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('implementations', function (Blueprint $table) {
            $table->foreignUuid('contact_id');
            $table->foreignId('assignment_id');
            $table->json('link');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('implementations');
    }
};
