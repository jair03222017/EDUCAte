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
    Schema::create('usersE', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('docente_id')->nullable();
        $table->unsignedBigInteger('alumno_id')->nullable();
        $table->string('name');
        $table->string('email')->unique();
        $table->timestamp('email_verified_at')->nullable();
        $table->string('password');
        $table->enum('role', ['admin', 'student', 'teacher'])->default('student');
        $table->string('profile_image')->default('default-profile.png');
        $table->rememberToken();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('usersE');
}
};
