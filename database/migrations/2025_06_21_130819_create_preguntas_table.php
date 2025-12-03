<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('preguntas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contenido_id')->constrained('contenidos')->onDelete('cascade');
            $table->text('enunciado');
            $table->string('imagen')->nullable();
            $table->integer('puntos')->default(1);
            $table->timestamps();
            $table->index('contenido_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('preguntas');
    }
};