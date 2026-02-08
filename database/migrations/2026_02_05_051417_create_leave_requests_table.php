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
        Schema::create('leave_requests', function (Blueprint $table) {
            $table->id();
            
            // Multitenant
            $table->unsignedBigInteger('company_id');

            // Relasi utama
            $table->unsignedBigInteger('employee_id');
            $table->unsignedBigInteger('leave_type_id');

            // Rentang cuti
            $table->date('start_date');
            $table->date('end_date');
            $table->unsignedSmallInteger('total_days');

            // Alasan & lampiran
            $table->text('reason')->nullable();
            $table->string('attachment')->nullable();

            // Status approval
            $table->enum('status', [
                'pending',
                'approved',
                'rejected',
                'cancelled'
            ])->default('pending');

            // Siapa memproses
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();

            $table->timestamps();

            // Index
            $table->index([
                'company_id',
                'employee_id',
                'leave_type_id',
                'status'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_requests');
    }
};
