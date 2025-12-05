<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clearances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('clearance_period_id')->constrained('clearance_periods')->onDelete('cascade');
            $table->foreignId('office_organization_id')->constrained('office_organizations')->onDelete('cascade');
            $table->string('organization_office');
            $table->string('requirement_name');
            $table->text('requirement_description')->nullable();
            $table->foreignId('signatory_id')->constrained('office_organizations')->onDelete('restrict');
            $table->enum('signatory_position', ['president', 'vice_president', 'treasurer', 'secretary', 'employee', 'admin', 'other']);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('clearance_period_id');
            $table->index('organization_office');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clearances');
    }
};