<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('business_units', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('name')->unique();
            $table->string('code')->unique()->nullable();
            $table->text('description')->nullable();
            $table->foreignUlid('parent_id')->nullable()->constrained('business_units')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::table('departments', function (Blueprint $table) {
            $table->foreignUlid('business_unit_id')->nullable()->after('id')->constrained('business_units')->nullOnDelete();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignUlid('business_unit_id')->nullable()->after('department_id')->constrained('business_units')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['business_unit_id']);
            $table->dropColumn(['business_unit_id']);
        });

        Schema::table('departments', function (Blueprint $table) {
            $table->dropForeign(['business_unit_id']);
            $table->dropColumn(['business_unit_id']);
        });

        Schema::dropIfExists('business_units');
    }
};
