<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Asignaturas del plan de estudios y sus requisitos (tabla pivote).
     */
    public function up(): void
    {
        Schema::create('asignaturas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('area_id')->constrained('areas')->restrictOnDelete();
            $table->string('codigo', 10)->nullable()->unique();
            $table->string('nombre', 150);
            $table->unsignedTinyInteger('uv');
            $table->unsignedTinyInteger('anio');
            $table->unsignedTinyInteger('periodo');
            $table->unsignedTinyInteger('columna')->nullable();
            $table->enum('tipo', ['carrera', 'general', 'optativa', 'practica']);
            $table->boolean('es_laboratorio')->default(false);
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->foreignId('deleted_by')->nullable()->constrained('users');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['anio', 'periodo']);
        });

        Schema::create('asignatura_requisitos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asignatura_id')->constrained('asignaturas')->cascadeOnDelete();
            $table->foreignId('requisito_id')->constrained('asignaturas')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['asignatura_id', 'requisito_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asignatura_requisitos');
        Schema::dropIfExists('asignaturas');
    }
};
