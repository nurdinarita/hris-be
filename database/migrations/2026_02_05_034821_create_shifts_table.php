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
        Schema::create('shifts', function (Blueprint $table) {
            $table->id();

            // Multitenant
            $table->unsignedBigInteger('company_id');

            // Relasi ke work schedule (opsional)
            $table->unsignedBigInteger('work_schedule_id')->nullable();

            // Identitas shift
            $table->string('name'); // Shift Pagi, Shift Malam
            $table->string('code')->nullable(); // P, M, N

            // Jam kerja
            $table->time('start_time'); // 22:00
            $table->time('end_time');   // 06:00

            // Apakah lintas hari
            $table->boolean('is_overnight')->default(false);

            // Toleransi keterlambatan (menit)
            $table->unsignedSmallInteger('late_tolerance')->default(0);

            // Status
            $table->enum('status', ['active', 'inactive'])
                  ->default('active');

            $table->timestamps();

            // Index
            $table->index(['company_id', 'work_schedule_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shifts');
    }
};
