<?php

namespace App\Http\Controllers;

use App\Models\Emprendedor;
use App\Models\Emprendimiento;
use App\Models\Evento;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Inertia\Inertia;

class PapeleraController extends Controller
{
    /**
     * Catálogo de entidades que se eliminan lógicamente. La clave es el
     * valor que viaja en la URL; nunca se recibe un nombre de clase.
     */
    private const ENTIDADES = [
        'emprendimiento' => [
            'modelo'   => Emprendimiento::class,
            'etiqueta' => 'Emprendimiento',
            'nombre'   => 'nombreEmprendimiento',
            'detalle'  => 'rubro',
        ],
        'evento' => [
            'modelo'   => Evento::class,
            'etiqueta' => 'Evento',
            'nombre'   => 'nombreEvento',
            'detalle'  => 'lugar',
        ],
        'emprendedor' => [
            'modelo'   => Emprendedor::class,
            'etiqueta' => 'Emprendedor',
            'nombre'   => 'nombreEmprendedor',
            'detalle'  => 'email',
        ],
        'usuario' => [
            'modelo'   => User::class,
            'etiqueta' => 'Usuario',
            'nombre'   => 'name',
            'detalle'  => 'email',
        ],
    ];

    public function index()
    {
        $items = collect();

        foreach (self::ENTIDADES as $tipo => $config) {
            $config['modelo']::onlyTrashed()
                ->where('oculto_papelera', false)
                ->get()
                ->each(function ($modelo) use ($tipo, $config, &$items) {
                    $detalle = $config['detalle']
                        ? $modelo->getAttribute($config['detalle'])
                        : '';

                    $items->push([
                        'tipo'        => $tipo,
                        'id'          => $modelo->getKey(),
                        'etiqueta'    => $config['etiqueta'],
                        'nombre'      => (string) $modelo->getAttribute($config['nombre']),
                        'detalle'     => (string) ($detalle ?? ''),
                        'eliminadoEl' => $modelo->deleted_at
                            ? $modelo->deleted_at->timezone('America/Argentina/Buenos_Aires')->format('d/m/Y H:i')
                            : '-',
                        'campos'      => $this->campos($tipo, $config['etiqueta'], $modelo),
                        '_orden'      => $modelo->deleted_at?->timestamp ?? 0,
                    ]);
                });
        }

        return Inertia::render('papelera/index', [
            'items' => $items
                ->sortByDesc('_orden')
                ->values()
                ->map(function ($item) {
                    unset($item['_orden']);
                    return $item;
                }),
        ]);
    }

    /**
     * Campos completos que se muestran en el modal "Ver más" de la papelera.
     * En la tabla los textos se recortan visualmente, acá van sin cortar.
     */
    private function campos(string $tipo, string $etiqueta, $modelo): array
    {
        $texto = fn ($valor) => ($valor === null || $valor === '') ? '-' : (string) $valor;

        $fecha = function ($valor) use ($texto) {
            if (! $valor) {
                return '-';
            }

            if ($valor instanceof CarbonInterface) {
                return $valor->format('d/m/Y');
            }

            try {
                return Carbon::parse($valor)->format('d/m/Y');
            } catch (\Throwable $e) {
                return $texto($valor);
            }
        };

        $nombreResponsable = '-';
        if ($tipo === 'emprendimiento') {
            $responsable = $modelo->emprendedor()->withTrashed()->first();
            if ($responsable) {
                $nombreResponsable = trim(
                    (string) $responsable->nombreEmprendedor . ' ' . (string) ($responsable->apellido ?? '')
                ) ?: '-';
            }
        }

        $campos = match ($tipo) {
            'emprendimiento' => [
                'Rubro'               => $texto($modelo->rubro),
                'Estado'              => $texto($modelo->estado),
                'Responsable'         => $nombreResponsable,
                'Productos y servicios' => $texto($modelo->productosServicios),
            ],
            'evento' => [
                'Ciudad'         => $texto($modelo->ciudad),
                'Lugar'          => $texto($modelo->lugar),
                'Tipo de evento' => $texto($modelo->tipoDeEvento),
                'Fecha inicio'   => $fecha($modelo->fecha),
                'Fecha fin'      => $fecha($modelo->fechaFin),
            ],
            'emprendedor' => [
                'Apellido'       => $texto($modelo->apellido),
                'DNI'            => $texto($modelo->dni),
                'Teléfono'       => $texto($modelo->telefono),
                'Contacto'       => $texto($modelo->contacto),
                'Email'          => $texto($modelo->email),
                'Domicilio'      => $texto($modelo->domicilio),
                'Formalización'  => $texto($modelo->formalizacion),
            ],
            'usuario' => [
                'Email'      => $texto($modelo->email),
                'Verificado' => $modelo->email_verified_at ? 'Sí' : 'No',
            ],
            default => [],
        };

        $campos = ['Tipo' => $etiqueta] + $campos + [
            'Eliminado' => $modelo->deleted_at
                ? $modelo->deleted_at->timezone('America/Argentina/Buenos_Aires')->format('d/m/Y H:i')
                : '-',
        ];

        return collect($campos)
            ->map(fn ($valor, $etiquetaCampo) => ['etiqueta' => $etiquetaCampo, 'valor' => $valor])
            ->values()
            ->all();
    }

    public function restaurar(string $tipo, int $id)
    {
        $modelo = $this->modelo($tipo, $id);

        $modelo->restore();
        $modelo->forceFill(['oculto_papelera' => false])->save();

        // Al restaurar un emprendimiento, vuelven sus necesidades borradas
        // junto con él (el borrado del padre también marcó a los hijos).
        if ($tipo === 'emprendimiento') {
            $modelo->necesidades()->onlyTrashed()->get()->each(function ($necesidad) {
                $necesidad->restore();
                $necesidad->forceFill(['oculto_papelera' => false])->save();
            });
        }

        return back()->with('success', 'Elemento restaurado correctamente.');
    }

    /**
     * No borra nada de la base: solo saca el elemento de la vista de la
     * papelera. El registro sigue existiendo con su deleted_at.
     */
    public function ocultar(string $tipo, int $id)
    {
        $modelo = $this->modelo($tipo, $id);

        $modelo->forceFill(['oculto_papelera' => true])->save();

        return back()->with('success', 'Elemento oculto de la papelera (no se borró de la base).');
    }

    private function modelo(string $tipo, int $id)
    {
        abort_unless(isset(self::ENTIDADES[$tipo]), 404);

        return self::ENTIDADES[$tipo]['modelo']::onlyTrashed()->findOrFail($id);
    }
}
