<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone', 20);
            $table->text('address')->nullable();
            $table->date('date_of_birth')->nullable();
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('duration', 100);
            $table->decimal('fee', 8, 2);
            $table->string('difficulty', 20);
            $table->boolean('is_active')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropUnique(['email']);
            $table->dropColumn(['name', 'email', 'phone', 'address', 'date_of_birth']);
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn(['name', 'description', 'duration', 'fee', 'difficulty', 'is_active']);
        });
    }
};
