<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tablas puente que el código usa (belongsToMany) y que antes se
     * armaron a mano. Cada una se crea solo si no existe, así que es
     * seguro en bases que ya las tienen.
     *
     * El nombre 2026_10_20_130000 las deja después de create_eventos y
     * antes de add_convocado_asistio_to_asistencia (21/10), que modifica
     * la tabla asistencia.
     */
    public function up(): void
    {
        if (! Schema::hasTable('asistencia')) {
            Schema::create('asistencia', function (Blueprint $table) {
                $table->unsignedBigInteger('idEvento');
                $table->unsignedBigInteger('idEmprendimiento');
                $table->primary(['idEvento', 'idEmprendimiento']);
                // convocado y asistio los agrega la migración del 21/10
            });
        }

        if (! Schema::hasTable('emprendimiento_actividad')) {
            Schema::create('emprendimiento_actividad', function (Blueprint $table) {
                $table->unsignedBigInteger('idEmprendimiento');
                $table->unsignedBigInteger('idActividad');
                $table->primary(['idEmprendimiento', 'idActividad']);
            });
        }

        if (! Schema::hasTable('emprendedor_emprendimiento')) {
            Schema::create('emprendedor_emprendimiento', function (Blueprint $table) {
                $table->unsignedBigInteger('idEmprendedor');
                $table->unsignedBigInteger('idEmprendimiento');
                $table->primary(['idEmprendedor', 'idEmprendimiento']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('emprendedor_emprendimiento');
        Schema::dropIfExists('emprendimiento_actividad');
        Schema::dropIfExists('asistencia');
    }
};
