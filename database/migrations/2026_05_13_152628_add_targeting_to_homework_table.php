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
        Schema::table('homework', function (Blueprint $table) {
            $table->foreignId('academic_year_id')->nullable()->after('teacher_id')->constrained('academic_years')->cascadeOnDelete();
            $table->foreignId('section_id')->nullable()->after('academic_year_id')->constrained('sections')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('homework', function (Blueprint $table) {
            $table->dropForeign(['academic_year_id']);
            $table->dropForeign(['section_id']);
            $table->dropColumn(['academic_year_id', 'section_id']);
        });
    }
};
