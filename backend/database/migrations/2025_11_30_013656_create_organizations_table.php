<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organizations', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->enum('org_role', ['lnu_admin', 'lnu_employee', 'student_org', 'school_org']);
            $table->enum('org_type', ['admin', 'office', 'academic', 'non_academic']);
            $table->timestamps();

            $table->index('org_role');
            $table->index('org_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organizations');
    }
};
