<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Borrado lógico para todas las entidades del panel y una marca para
     * poder ocultar un elemento de la papelera sin borrarlo de la base.
     */
    private array $tablas = [
        'emprendimientos',
        'necesidades',
        'eventos',
        'emprendedores',
        'users',
    ];

    public function up(): void
    {
        foreach ($this->tablas as $tabla) {
            if (! Schema::hasTable($tabla)) {
                continue;
            }

            Schema::table($tabla, function (Blueprint $table) use ($tabla) {
                if (! Schema::hasColumn($tabla, 'deleted_at')) {
                    $table->softDeletes();
                }

                if (! Schema::hasColumn($tabla, 'oculto_papelera')) {
                    $table->boolean('oculto_papelera')->default(false);
                }
            });
        }
    }

    public function down(): void
    {
        foreach ($this->tablas as $tabla) {
            if (! Schema::hasTable($tabla)) {
                continue;
            }

            Schema::table($tabla, function (Blueprint $table) use ($tabla) {
                if (Schema::hasColumn($tabla, 'oculto_papelera')) {
                    $table->dropColumn('oculto_papelera');
                }

                if (Schema::hasColumn($tabla, 'deleted_at')) {
                    $table->dropSoftDeletes();
                }
            });
        }
    }
};
