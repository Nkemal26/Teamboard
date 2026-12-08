<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('departments', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('description');
        });

        Schema::table('announcements', function (Blueprint $table) {
            $table->string('visibility', 20)->default('general')->after('content');
            $table->foreignId('department_id')->nullable()->after('visibility')->constrained('departments')->nullOnDelete();
        });

        Schema::table('documents', function (Blueprint $table) {
            $table->string('visibility', 20)->default('general')->after('description');
            $table->foreignId('department_id')->nullable()->after('visibility')->constrained('departments')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropConstrainedForeignId('department_id');
            $table->dropColumn('visibility');
        });

        Schema::table('announcements', function (Blueprint $table) {
            $table->dropConstrainedForeignId('department_id');
            $table->dropColumn('visibility');
        });

        Schema::table('departments', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });
    }
};