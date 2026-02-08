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
        Schema::create('attedances', function (Blueprint $table) {
            $table->id();
            
            // Multitenant & relasi inti
            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('employee_id');
            $table->unsignedBigInteger('employee_contract_id');

            // Tanggal kerja
            $table->date('work_date');

            // Fakta waktu
            $table->dateTime('check_in_at')->nullable();
            $table->dateTime('check_out_at')->nullable();

            // Hasil kalkulasi
            $table->integer('late_minutes')->default(0);
            $table->integer('work_minutes')->default(0);
            $table->integer('overtime_minutes')->default(0);

            // Status kehadiran
            $table->enum('status', [
                'present',
                'late',
                'absent',
                'leave',
                'holiday'
            ])->default('present');

            // Sumber data
            $table->enum('source', [
                'manual',
                'mobile',
                'web',
                'machine'
            ])->default('manual');

            $table->timestamps();

            // Index penting
            $table->unique([
                'employee_contract_id',
                'work_date'
            ]);

            $table->index('company_id');
            $table->index('employee_id');
            $table->index('work_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attedances');
    }
};
