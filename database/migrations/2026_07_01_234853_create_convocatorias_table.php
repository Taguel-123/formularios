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
        Schema::create('convocatorias', function (Blueprint $table) {
            $table->id();
            $table->string('entidad_convocante');
            $table->string('nro_convocatoria');
            $table->string('cuce');
            $table->string('tipo_convocatoria')->default('Primera Convocatoria');
            $table->text('objeto_contratacion');
            $table->string('lugar_entrega')->nullable();
            $table->date('fecha_apertura')->nullable();
            $table->time('hora_apertura')->nullable();
            $table->string('resolucion_administrativa_nro')->nullable();
            $table->date('resolucion_fecha')->nullable();
            $table->integer('plazo_validez_dias')->default(60);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('convocatorias');
    }
};
