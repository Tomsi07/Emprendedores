<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Sin efecto a propósito: el proyecto usa las tablas en plural
        // (emprendedores, emprendimientos, etc.). Antes esta migración las
        // borraba; se dejó vacía para que no destruya datos en bases nuevas.
    }

    public function down(): void
    {
        //
    }
};