<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Noticias de la carrera. publicado_en nulo = borrador (no sale en el sitio).
     * El autor es created_by (auditoría de ModelBase).
     */
    public function up(): void
    {
        Schema::create('noticias', function (Blueprint $table) {
            $table->id();
            $table->string('titulo', 150);
            $table->string('slug', 170)->unique();
            $table->enum('categoria', ['aviso', 'academico', 'convocatoria', 'logro', 'general']);
            $table->string('resumen', 300);
            $table->text('contenido');
            $table->string('imagen')->nullable();
            $table->dateTime('publicado_en')->nullable();
            $table->boolean('es_demo')->default(false);
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->foreignId('deleted_by')->nullable()->constrained('users');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['categoria', 'publicado_en']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('noticias');
    }
};
