<?php

namespace App\Http\Controllers\Web\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Docente\StoreDocenteRequest;
use App\Http\Requests\Docente\UpdateDocenteRequest;
use App\Models\Area;
use App\Models\Asignatura;
use App\Models\Docente;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Módulo 2 · Docentes (panel Blade).
 * Búsqueda por nombre o correo; filtros por tipo, estado y área; paginación del servidor.
 */
class DocenteController extends Controller
{
    public function index(Request $request): View
    {
        $consulta = Docente::query()->with('asignaturas.area')->buscar($request->query('buscar'))
            ->when($request->filled('tipo'), fn ($q) => $q->where('tipo', $request->query('tipo')))
            ->when($request->filled('activo'), fn ($q) => $q->where('activo', $request->boolean('activo')))
            ->when($request->filled('area_id'), fn ($q) => $q->whereHas(
                'asignaturas', fn ($a) => $a->where('area_id', (int) $request->query('area_id'))
            ))
            ->orderBy('nombre_completo');

        return view('panel.docentes.index', [
            'docentes' => $consulta->paginate($this->porPagina($request))->withQueryString(),
            'areas' => Area::orderBy('orden')->get(['id', 'nombre']),
            'filtrando' => collect(['buscar', 'tipo', 'activo', 'area_id'])->contains(fn ($c) => $request->filled($c)),
        ]);
    }

    public function create(): View
    {
        $docente = new Docente;
        $docente->tratamiento = 'Ing.';
        $docente->tipo = 'planta';
        $docente->activo = true;
        $docente->publicado = true;

        return view('panel.docentes.create', $this->catalogos($docente));
    }

    public function store(StoreDocenteRequest $request): RedirectResponse
    {
        $docente = (new Docente)->guardarDatos($this->datos($request), $request->file('foto'));

        return redirect()->route('panel.docentes.show', $docente)
            ->with('estado', "Se registró al docente «{$docente->nombre_corto}».");
    }

    public function show(Docente $docente): View
    {
        $docente->load(['asignaturas.area', 'creador', 'editor']);

        return view('panel.docentes.show', compact('docente'));
    }

    public function edit(Docente $docente): View
    {
        return view('panel.docentes.edit', $this->catalogos($docente->load('asignaturas')));
    }

    public function update(UpdateDocenteRequest $request, Docente $docente): RedirectResponse
    {
        $docente->guardarDatos($this->datos($request), $request->file('foto'), $request->boolean('quitar_foto'));

        return redirect()->route('panel.docentes.show', $docente)
            ->with('estado', "Se actualizó al docente «{$docente->nombre_corto}».");
    }

    public function destroy(Docente $docente): RedirectResponse
    {
        $this->enviarAPapelera(Docente::class, $docente->id);
        $volver = str_contains(url()->previous(), '/panel/docentes/') ? route('panel.docentes.index') : url()->previous();

        return redirect()->to($volver)->with('estado', "Se envió al docente «{$docente->nombre_corto}» a la papelera.");
    }

    public function papelera(Request $request): View
    {
        $docentes = Docente::onlyTrashed()->with('eliminador')->buscar($request->query('buscar'))
            ->orderByDesc('deleted_at')->paginate($this->porPagina($request))->withQueryString();

        return view('panel.docentes.papelera', compact('docentes'));
    }

    public function restaurar(int $id): RedirectResponse
    {
        $docente = $this->sacarDePapelera(Docente::class, $id);

        return redirect()->route('panel.docentes.papelera')
            ->with('estado', "Se restauró al docente «{$docente->nombre_corto}».");
    }

    /** Casillas sin marcar no se envían: se interpretan como "no" o "ninguna". */
    private function datos(FormRequest $request): array
    {
        return $request->safe()->except(['foto', 'quitar_foto'])
            + ['asignaturas' => [], 'activo' => false, 'publicado' => false];
    }

    private function catalogos(Docente $docente): array
    {
        return [
            'docente' => $docente,
            'asignaturas' => Asignatura::with('area')->whereNotNull('codigo')
                ->orderBy('area_id')->orderBy('codigo')->get(['id', 'codigo', 'nombre', 'area_id'])->groupBy('area.nombre'),
        ];
    }
}
