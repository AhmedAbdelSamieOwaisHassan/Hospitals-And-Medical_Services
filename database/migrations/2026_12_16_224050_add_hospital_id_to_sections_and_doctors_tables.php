<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('sections', function (Blueprint $table) {
            $table->foreignId('hospital_id')
                ->nullable()
                ->constrained('hospitals')
                ->restrictOnDelete();
        });

        Schema::table('doctors', function (Blueprint $table) {
            $table->foreignId('hospital_id')
                ->nullable()
                ->constrained('hospitals')
                ->restrictOnDelete();
        });

        DB::table('sections')->update([
            'hospital_id' => 1,
        ]);

        DB::table('doctors')->update([
            'hospital_id' => 1,
        ]);
    }

    public function down(): void
    {
        Schema::table('doctors', function (Blueprint $table) {
            $table->dropConstrainedForeignId('hospital_id');
        });

        Schema::table('sections', function (Blueprint $table) {
            $table->dropConstrainedForeignId('hospital_id');
        });
    }
};
