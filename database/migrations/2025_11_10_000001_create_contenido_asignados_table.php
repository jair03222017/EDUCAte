<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('contenido_asignados', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('contenido_id');
            $table->unsignedBigInteger('docente_id');
            $table->unsignedBigInteger('grado_id');
            $table->unsignedBigInteger('seccion_id');
            $table->timestamps();

            $table->foreign('contenido_id')->references('id')->on('contenidos')->onDelete('cascade');
            $table->foreign('docente_id')->references('id')->on('docentes')->onDelete('cascade');
            $table->foreign('grado_id')->references('id')->on('grados')->onDelete('cascade');
            $table->foreign('seccion_id')->references('id')->on('seccions')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('contenido_asignados');
    }
};
