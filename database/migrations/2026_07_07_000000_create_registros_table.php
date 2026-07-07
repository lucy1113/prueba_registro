<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ejecuta la migración.
     */
    public function up(): void
    {
        Schema::create('registros', function (Blueprint $table) {
            $table->id();

            // Código de registro: 1 carácter, por defecto '2'
            $table->char('codigo_registro', 1)->default('2');

            // Texto tal cual lo escribe el usuario, ej:
            // "Burgos , veronica vs mariscal - diaz - torres"
            $table->text('asunto_largo');

            // Resultado calculado de 32 caracteres (incluye el sufijo SNNS)
            $table->char('asunto_corto', 32);

            // CBU de 22 caracteres
            $table->char('cbu', 22);

            // Legajo de 4 dígitos (con ceros a la izquierda)
            $table->char('legajo', 4);

            // Línea final de 92 caracteres ya armada, para no tener que
            // recalcularla cada vez que se quiera regenerar el .txt
            $table->char('linea_generada', 92);

            $table->timestamps();
        });
    }

    /**
     * Revierte la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('registros');
    }
};
