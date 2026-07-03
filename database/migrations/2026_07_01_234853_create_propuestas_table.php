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
        Schema::create('propuestas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('convocatoria_id')->constrained('convocatorias')->cascadeOnDelete();
            $table->foreignId('empresa_id')->constrained('empresas')->cascadeOnDelete();
            $table->foreignId('representante_legal_id')->nullable()->constrained('personal')->nullOnDelete();
            $table->date('fecha_presentacion')->nullable();
            $table->decimal('monto_bs', 12, 2)->nullable();
            $table->string('monto_en_letras')->nullable();
            $table->string('estado')->default('borrador'); // borrador, presentada, adjudicada, rechazada
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('propuestas');
    }
};
