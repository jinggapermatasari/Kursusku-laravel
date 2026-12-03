<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('enrollments', 'participant_id')) {
            Schema::table('enrollments', function (Blueprint $table) {
                $table->foreignId('participant_id')
                    ->nullable()
                    ->after('course_id')
                    ->constrained('participants')
                    ->cascadeOnDelete();
            });
        }

        if (!Schema::hasColumn('enrollments', 'status')) {
            Schema::table('enrollments', function (Blueprint $table) {
                $table->string('status')
                    ->default('registered')
                    ->after('participant_id');
            });
        }
    }

    public function down(): void
    {
        // Tidak menghapus kolom agar data tetap aman.
    }
};
