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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            // Relasi inti
            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('user_id')->nullable();

            // Identitas karyawan
            $table->string('employee_code')->nullable(); // NIP / kode internal
            $table->string('full_name');
            $table->enum('gender', ['male', 'female'])->nullable();
            $table->date('date_of_birth')->nullable();

            // Kontak
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();

            // Status kepegawaian
            $table->enum('employment_status', [
                'permanent',
                'contract',
                'intern',
                'freelance'
            ])->default('permanent');

            $table->date('join_date')->nullable();
            $table->date('exit_date')->nullable();

            $table->enum('status', [
                'active',
                'inactive',
                'resigned',
                'terminated'
            ])->default('active');

            $table->timestamps();

            
            // Index untuk performa & multitenant
            $table->index('company_id');
            $table->index('user_id');
            $table->index('employee_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
