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
    Schema::create('videos', function (Blueprint $table) {
            $table->id();
            // Asociar a grado y sección (nullable para compatibilidad)
            $table->unsignedBigInteger('grado_id')->nullable();
            $table->unsignedBigInteger('seccion_id')->nullable();
            $table->string('nombre');
            $table->string('imagen');
            $table->text('descripcion');
            $table->enum('area', ['matematica', 'comunicacion']);
            // Asociar video a docente (nullable para compatibilidad con datos existentes)
            $table->unsignedBigInteger('id_docente')->nullable();
            $table->foreign('grado_id')->references('id')->on('grados')->onDelete('set null');
            $table->foreign('seccion_id')->references('id')->on('seccions')->onDelete('set null');
            $table->foreign('id_docente')->references('id')->on('docentes')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Intentar eliminar la FK/columna si existe antes de eliminar la tabla
        if (Schema::hasTable('videos')) {
            Schema::table('videos', function (Blueprint $table) {
                if (Schema::hasColumn('videos', 'id_docente')) {
                    $table->dropForeign(['id_docente']);
                    $table->dropColumn('id_docente');
                }
                if (Schema::hasColumn('videos', 'grado_id')) {
                    $table->dropForeign(['grado_id']);
                    $table->dropColumn('grado_id');
                }
                if (Schema::hasColumn('videos', 'seccion_id')) {
                    $table->dropForeign(['seccion_id']);
                    $table->dropColumn('seccion_id');
                }
            });
        }

        Schema::dropIfExists('videos');
    }
};
