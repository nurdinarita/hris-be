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
        Schema::create('leave_types', function (Blueprint $table) {
            $table->id();
            
            // Multitenant
            $table->unsignedBigInteger('company_id');

            // Identitas cuti
            $table->string('name'); // Cuti Tahunan, Sakit, Melahirkan
            $table->string('code')->nullable(); // CT, CS, CM
            $table->text('description')->nullable();

            // Aturan
            $table->boolean('is_paid')->default(true); // dibayar / tidak
            $table->boolean('requires_attachment')->default(false); // surat dokter
            $table->boolean('requires_approval')->default(true);

            // Kuota
            $table->unsignedSmallInteger('quota')->nullable(); 
            // null = tidak dibatasi (misal cuti sakit)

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
        Schema::dropIfExists('leave_types');
    }
};
