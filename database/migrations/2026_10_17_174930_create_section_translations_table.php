<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('section_translations', function (Blueprint $table) {
            // $table->bigIncrements('id');
            // $table->string('locale')->index();

            // // Foreign key to sections table
            // // $table->unsignedBigInteger('section_id')
            // //       ->constrained('sections')
            // //       ->cascadeOnDelete();
            // $table->foreign('section_id')
            // ->references('id')
            // ->on('sections')
            // ->onDelete('cascade');
            // // Prevent duplicate translations for the same section and locale
            // $table->unique(['section_id', 'locale']);

            // // Fields to translate
            // $table->string('name');
            // // $table->text('description')->nullable();

            // $table->timestamps();
            $table->id();
            $table->string('locale')->index();
            $table->longText('description')->nullable();
            // $table->text('description')->nullable();
            // Foreign key to the main model
            $table->unique(['section_id', 'locale']);
            $table->foreignId('section_id')->references('id')->on('sections')->onDelete('cascade');

            // fields you want to translate
            $table->string('name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('section_translations');
    }
};
