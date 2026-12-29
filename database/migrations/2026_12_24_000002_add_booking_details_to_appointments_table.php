<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            if (! Schema::hasColumn('appointments', 'patient_id')) {
                $table->unsignedBigInteger('patient_id')->nullable()->after('id')->index();
            }
            if (! Schema::hasColumn('appointments', 'hospital_id')) {
                $table->unsignedBigInteger('hospital_id')->nullable()->after('patient_id')->index();
            }
            if (! Schema::hasColumn('appointments', 'governorate')) {
                $table->string('governorate')->nullable()->after('section_id');
            }
            if (! Schema::hasColumn('appointments', 'appointment_time')) {
                $table->string('appointment_time', 50)->nullable()->after('appointment_patient');
            }
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            foreach (['appointment_time', 'governorate', 'hospital_id', 'patient_id'] as $column) {
                if (Schema::hasColumn('appointments', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
