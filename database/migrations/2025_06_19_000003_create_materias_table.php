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
        Schema::create('materias', function (Blueprint $table) {
            $table->id();

            // Docente (nullable) con FK
            $table->foreignId('id_docente')->nullable()->constrained('docentes')->onDelete('set null');

            // Grado y Sección (nullable) con FK
            $table->foreignId('grado_id')->nullable()->constrained('grados')->onDelete('set null');
            $table->foreignId('seccion_id')->nullable()->constrained('seccions')->onDelete('set null');

            $table->string('nombre');
            $table->enum('tipo', ['matematica', 'comunicacion']);
            $table->text('descripcion')->nullable();
            $table->string('imagen', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materias');
    }
};
