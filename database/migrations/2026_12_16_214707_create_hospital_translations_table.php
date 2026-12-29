<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('hospital_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hospital_id')
                ->constrained('hospitals')
                ->cascadeOnDelete();

            $table->string('locale')->index();
            $table->string('name');
            $table->longText('description')->nullable();

            $table->unique(['hospital_id', 'locale']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hospital_translations');
    }
};
