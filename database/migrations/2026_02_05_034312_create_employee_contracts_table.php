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
        Schema::create('employee_contracts', function (Blueprint $table) {
            $table->id();
            
            // Relasi inti
            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('employee_id');

            // Struktur organisasi saat kontrak
            $table->unsignedBigInteger('department_id')->nullable();
            $table->unsignedBigInteger('position_id')->nullable();

            // Status kerja
            $table->enum('employment_type', [
                'permanent',
                'contract',
                'intern',
                'freelance'
            ]);

            // Durasi kontrak
            $table->date('start_date');
            $table->date('end_date')->nullable();

            // Informasi tambahan
            $table->string('contract_number')->nullable();
            $table->text('notes')->nullable();

            // Status kontrak
            $table->enum('status', ['active', 'ended', 'terminated'])
                  ->default('active');

            $table->timestamps();

            // Index penting
            $table->index('company_id');
            $table->index('employee_id');
            $table->index('department_id');
            $table->index('position_id');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_contracts');
    }
};
