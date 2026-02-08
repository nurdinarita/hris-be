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
        Schema::create('leave_approvals', function (Blueprint $table) {
            $table->id();
            
            // relasi ke leave request
            $table->foreignId('leave_request_id')
                ->constrained('leave_requests')
                ->cascadeOnDelete();

            // siapa yang approve / reject
            $table->foreignId('approver_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // level approval (1: atasan, 2: HR, 3: owner)
            $table->unsignedTinyInteger('level');

            // status approval
            $table->enum('status', ['pending', 'approved', 'rejected'])
                ->default('pending');

            // catatan dari approver
            $table->text('note')->nullable();

            $table->timestamp('approved_at')->nullable();

            $table->timestamps();

            // mencegah user approve 2x di level yg sama
            $table->unique(['leave_request_id', 'approver_id', 'level']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_approvals');
    }
};
