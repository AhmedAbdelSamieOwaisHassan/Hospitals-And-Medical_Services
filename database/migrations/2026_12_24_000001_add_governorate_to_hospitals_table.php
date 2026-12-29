<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('hospitals') && ! Schema::hasColumn('hospitals', 'governorate')) {
            Schema::table('hospitals', function (Blueprint $table) {
                $table->string('governorate')->nullable()->after('address')->index();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('hospitals') && Schema::hasColumn('hospitals', 'governorate')) {
            Schema::table('hospitals', function (Blueprint $table) {
                $table->dropColumn('governorate');
            });
        }
    }
};
