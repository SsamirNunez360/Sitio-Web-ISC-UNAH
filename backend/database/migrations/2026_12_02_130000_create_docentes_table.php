<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Docentes del directorio de Maestros y las asignaturas que pueden impartir (pivote).
     * Las áreas de un docente no se guardan: se calculan de sus asignaturas.
     */
    public function up(): void
    {
        Schema::create('docentes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->unique()->constrained('users');
            $table->string('nombre_completo', 120);
            $table->string('nombre_corto', 60);
            $table->enum('tratamiento', ['Ing.', 'Lic.', 'MSc.', 'PhD.']);
            $table->enum('tipo', ['planta', 'externo']);
            $table->enum('grado', ['licenciatura', 'ingenieria', 'maestria', 'doctorado'])->nullable();
            $table->string('titulo', 150)->nullable();
            $table->string('correo', 120)->nullable()->unique();
            $table->string('foto')->nullable();
            $table->text('trayectoria')->nullable();
            $table->boolean('activo')->default(true);
            $table->boolean('publicado')->default(true);
            $table->boolean('es_demo')->default(false);
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->foreignId('deleted_by')->nullable()->constrained('users');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['tipo', 'activo']);
        });

        Schema::create('asignatura_docente', function (Blueprint $table) {
            $table->id();
            $table->foreignId('docente_id')->constrained('docentes')->cascadeOnDelete();
            $table->foreignId('asignatura_id')->constrained('asignaturas')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['docente_id', 'asignatura_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asignatura_docente');
        Schema::dropIfExists('docentes');
    }
};
