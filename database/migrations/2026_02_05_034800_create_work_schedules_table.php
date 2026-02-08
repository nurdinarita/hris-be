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
        Schema::create('work_schedules', function (Blueprint $table) {
            $table->id();
            
            // Multitenant
            $table->unsignedBigInteger('company_id');

            // Identitas schedule
            $table->string('name'); // Jam Kerja Reguler
            $table->text('description')->nullable();

            // Jam kerja
            $table->time('start_time'); // 08:00
            $table->time('end_time');   // 17:00

            // Toleransi (menit)
            $table->unsignedSmallInteger('late_tolerance')
                  ->default(0);

            // Apakah fleksibel
            $table->boolean('is_flexible')->default(false);

            // Status
            $table->enum('status', ['active', 'inactive'])
                  ->default('active');

            $table->timestamps();

            // Index
            $table->index('company_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('work_schedules');
    }
};
