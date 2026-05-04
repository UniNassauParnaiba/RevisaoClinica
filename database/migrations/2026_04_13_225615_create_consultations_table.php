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
        Schema::create('consultations', function (Blueprint $table) {
            $table->id();
            $table->dateTime('data_horario');
            $table->decimal('valor', 8, 2);
            $table->enum('tipos', ['padrao', 'retorno', 'cancelado']);
            $table->string('paciente', 256);
            $table->string('medico', 256);
            $table->boolean('status');
            $table->timestamps();
            $table->softDeletes('deleted_at');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consultations');
    }
};
