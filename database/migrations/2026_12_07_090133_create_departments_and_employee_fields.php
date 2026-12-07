<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('code', 20)->unique();
            $table->string('description')->nullable();
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('department_id')->nullable()->after('is_active')->constrained('departments')->nullOnDelete();
            $table->string('employee_code', 30)->nullable()->unique()->after('department_id');
            $table->string('job_title', 120)->nullable()->after('employee_code');
            $table->string('phone', 30)->nullable()->after('job_title');
            $table->string('office_location', 120)->nullable()->after('phone');
            $table->string('avatar_path')->nullable()->after('office_location');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('department_id');
            $table->dropColumn(['employee_code', 'job_title', 'phone', 'office_location', 'avatar_path']);
        });

        Schema::dropIfExists('departments');
    }
};