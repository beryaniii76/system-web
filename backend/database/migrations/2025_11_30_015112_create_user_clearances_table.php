<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_clearances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
            $table->string('student_school_id');
            $table->foreignId('clearance_period_id')->constrained('clearance_periods')->onDelete('cascade');
            $table->foreignId('clearance_id')->constrained('clearances')->onDelete('cascade');
            $table->foreignId('organization_id')->constrained('organizations')->onDelete('cascade');
            $table->string('requirement_name');
            $table->foreignId('signatory_id')->nullable()->constrained('office_organizations')->onDelete('set null');
            $table->enum('signatory_position', ['president', 'vice_president', 'treasurer', 'secretary', 'employee', 'admin', 'other'])->nullable();
            $table->enum('status', ['pending', 'signed', 'deficient', 'done'])->default('pending');
            $table->text('remarks')->nullable();
            $table->timestamp('date_signed')->nullable();
            $table->timestamps();

            $table->index('student_id');
            $table->index('student_school_id');
            $table->index('clearance_period_id');
            $table->index('clearance_id');
            $table->index('organization_id');
            $table->index('status');
            $table->unique(['student_id', 'clearance_id', 'clearance_period_id'], 'student_clearance_period_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_clearances');
    }
};