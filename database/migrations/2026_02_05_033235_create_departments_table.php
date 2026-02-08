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
        Schema::create('departments', function (Blueprint $table) {
            $table->id();

            // Multitenant
            $table->unsignedBigInteger('company_id');

            // Identitas department
            $table->string('name');
            $table->string('code')->nullable(); // HR, IT, FIN, dll

            // Hierarki (department bisa punya sub-department)
            $table->unsignedBigInteger('parent_id')->nullable();

            // Kepala department (opsional)
            $table->unsignedBigInteger('head_employee_id')->nullable();

            // Status
            $table->enum('status', ['active', 'inactive'])
                  ->default('active');

            $table->timestamps();

            // Index penting
            $table->index('company_id');
            $table->index('parent_id');
            $table->index('head_employee_id');

            // Optional (kalau mau diperketat nanti)
            $table->foreign('company_id')->references('id')->on('companies');
            $table->foreign('parent_id')->references('id')->on('departments');
            $table->foreign('head_employee_id')->references('id')->on('employees');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('departments');
    }
};
