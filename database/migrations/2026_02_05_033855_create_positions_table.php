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
        Schema::create('positions', function (Blueprint $table) {
            $table->id();
            
            // Multitenant
            $table->unsignedBigInteger('company_id');

            // Opsional: posisi spesifik department
            $table->unsignedBigInteger('department_id')->nullable();

            // Identitas posisi
            $table->string('name');          // Software Engineer
            $table->string('code')->nullable(); // SE-01
            $table->string('level')->nullable(); // Staff, Lead, Manager

            // Status
            $table->enum('status', ['active', 'inactive'])
                  ->default('active');

            $table->timestamps();

            // Index penting
            $table->index('company_id');
            $table->index('department_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('positions');
    }
};
