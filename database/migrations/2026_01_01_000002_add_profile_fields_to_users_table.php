<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('facility_id')->nullable()->after('id')->constrained()->nullOnDelete();
            $table->foreignId('department_id')->nullable()->after('facility_id')->constrained()->nullOnDelete();
            $table->foreignId('ward_id')->nullable()->after('department_id')->constrained()->nullOnDelete();
            $table->string('title')->nullable()->after('name');
            $table->string('phone')->nullable()->after('email');
            $table->boolean('is_active')->default(true)->after('password');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('facility_id');
            $table->dropConstrainedForeignId('department_id');
            $table->dropConstrainedForeignId('ward_id');
            $table->dropColumn(['title', 'phone', 'is_active']);
        });
    }
};
