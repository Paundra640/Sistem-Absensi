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
        Schema::table('users', function (Blueprint $table) {
            $table->string('student_id')->unique()->nullable()->after('email');
            $table->string('class')->nullable()->after('student_id');
            $table->string('grade')->nullable()->after('class');
            $table->string('phone')->nullable()->after('grade');
            $table->text('address')->nullable()->after('phone');
            $table->string('photo_path')->nullable()->after('address');
            $table->enum('role', ['admin', 'student'])->default('student')->after('photo_path');
            $table->boolean('is_active')->default(true)->after('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'student_id',
                'class',
                'grade',
                'phone',
                'address',
                'photo_path',
                'role',
                'is_active'
            ]);
        });
    }
};