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
            $table->string('role')->default('student')->after('email');
            $table->string('student_id')->nullable()->after('role');
            $table->string('class')->nullable()->after('student_id');
            $table->string('grade')->nullable()->after('class');
            $table->boolean('is_active')->default(true)->after('grade');
            $table->json('face_descriptor')->nullable()->after('is_active');
            $table->string('phone')->nullable()->after('face_descriptor');
            $table->text('address')->nullable()->after('phone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role',
                'student_id', 
                'class',
                'grade',
                'is_active',
                'face_descriptor',
                'phone',
                'address'
            ]);
        });
    }
};
