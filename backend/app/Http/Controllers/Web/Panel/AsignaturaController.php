<?php

namespace App\Http\Controllers\Web\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Asignatura\StoreAsignaturaRequest;
use App\Http\Requests\Asignatura\UpdateAsignaturaRequest;
use App\Models\Area;
use App\Models\Asignatura;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Módulo 1 · Asignaturas del plan de estudio (panel Blade).
 * Búsqueda por código o nombre; filtros por área, año y tipo; paginación del servidor.
 */
class AsignaturaController extends Controller
{
    private const FILTROS = ['area_id', 'anio', 'tipo'];

    public function index(Request $request): View
    {
        $consulta = Asignatura::query()->with('area')->buscar($request->query('buscar'));

        foreach (self::FILTROS as $filtro) {
            $consulta->when($request->filled($filtro), fn ($q) => $q->where($filtro, $request->query($filtro)));
        }

        $request->filled('orden')
            ? $consulta->ordenar($request->query('orden'))
            : $consulta->orderBy('anio')->orderBy('periodo')->orderBy('columna');

        return view('panel.asignaturas.index', [
            'asignaturas' => $consulta->paginate($this->porPagina($request))->withQueryString(),
            'areas' => Area::orderBy('orden')->get(['id', 'nombre']),
            'filtrando' => collect(['buscar', ...self::FILTROS])->contains(fn ($c) => $request->filled($c)),
        ]);
    }

    public function create(): View
    {
        $asignatura = new Asignatura;
        $asignatura->tipo = 'carrera';

        return view('panel.asignaturas.create', $this->catalogos($asignatura));
    }

    public function store(StoreAsignaturaRequest $request): RedirectResponse
    {
        $asignatura = (new Asignatura)->guardarDatos($this->datos($request));

        return redirect()->route('panel.asignaturas.show', $asignatura)
            ->with('estado', "Se creó la asignatura «{$asignatura->nombre}».");
    }

    public function show(Asignatura $asignatura): View
    {
        $asignatura->load(['area', 'requisitos', 'habilita', 'creador', 'editor']);

        return view('panel.asignaturas.show', compact('asignatura'));
    }

    public function edit(Asignatura $asignatura): View
    {
        return view('panel.asignaturas.edit', $this->catalogos($asignatura->load('requisitos')));
    }

    public function update(UpdateAsignaturaRequest $request, Asignatura $asignatura): RedirectResponse
    {
        $asignatura->guardarDatos($this->datos($request));

        return redirect()->route('panel.asignaturas.show', $asignatura)
            ->with('estado', "Se actualizó la asignatura «{$asignatura->nombre}».");
    }

    /** Borrado suave (papelera). Si es requisito de otra, regresa con el motivo. */
    public function destroy(Asignatura $asignatura): RedirectResponse
    {
        $this->enviarAPapelera(Asignatura::class, $asignatura->id);

        // Desde el listado vuelve con los mismos filtros; desde la ficha, al listado.
        $volver = str_contains(url()->previous(), '/panel/asignaturas/') ? route('panel.asignaturas.index') : url()->previous();

        return redirect()->to($volver)->with('estado', "Se envió la asignatura «{$asignatura->nombre}» a la papelera.");
    }

    public function papelera(Request $request): View
    {
        $asignaturas = Asignatura::onlyTrashed()->with(['area', 'eliminador'])
            ->buscar($request->query('buscar'))
            ->orderByDesc('deleted_at')
            ->paginate($this->porPagina($request))->withQueryString();

        return view('panel.asignaturas.papelera', compact('asignaturas'));
    }

    public function restaurar(int $id): RedirectResponse
    {
        $asignatura = $this->sacarDePapelera(Asignatura::class, $id);

        return redirect()->route('panel.asignaturas.papelera')
            ->with('estado', "Se restauró la asignatura «{$asignatura->nombre}».");
    }

    /** En el formulario, ningún requisito marcado significa "sin requisitos". */
    private function datos(FormRequest $request): array
    {
        return $request->validated() + ['requisitos' => [], 'es_laboratorio' => false];
    }

    private function catalogos(Asignatura $asignatura): array
    {
        return [
            'asignatura' => $asignatura,
            'areas' => Area::orderBy('orden')->get(['id', 'nombre']),
            'posibles' => Asignatura::whereKeyNot($asignatura->id ?? 0)->whereNotNull('codigo')
                ->orderBy('anio')->orderBy('periodo')->orderBy('codigo')->get(['id', 'codigo', 'nombre', 'anio', 'periodo']),
        ];
    }
}
