<?php

namespace App\Http\Controllers\Api\Plan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Asignatura\StoreAsignaturaRequest;
use App\Http\Requests\Asignatura\UpdateAsignaturaRequest;
use App\Http\Resources\AsignaturaResource;
use App\Models\Asignatura;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class AsignaturaController extends Controller
{
    private const CAMPOS = ['area_id', 'codigo', 'nombre', 'uv', 'anio', 'periodo', 'columna', 'tipo', 'es_laboratorio'];

    /**
     * GET /api/asignaturas (público) ?area_id= &anio= &periodo= &tipo= &buscar= &orden=
     * Sin ?orden= se ordena como en el plan: año, periodo y columna.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $consulta = Asignatura::query()->with('area')->buscar($request->query('buscar'));

        foreach (['area_id', 'anio', 'periodo', 'tipo'] as $filtro) {
            $consulta->when($request->filled($filtro), fn ($q) => $q->where($filtro, $request->query($filtro)));
        }

        $request->filled('orden')
            ? $consulta->ordenar($request->query('orden'))
            : $consulta->orderBy('anio')->orderBy('periodo')->orderBy('columna');

        return AsignaturaResource::collection($consulta->paginate($this->porPagina($request))->withQueryString());
    }

    public function show(int $id): AsignaturaResource
    {
        return new AsignaturaResource(Asignatura::with(['area', 'requisitos', 'habilita'])->findOrFail($id));
    }

    /** GET /api/asignaturas/codigo/ISC-305 — para las páginas públicas por código. */
    public function porCodigo(string $codigo): AsignaturaResource
    {
        $asignatura = Asignatura::where('codigo', strtoupper($codigo))->firstOrFail();

        return $this->show($asignatura->id);
    }

    public function store(StoreAsignaturaRequest $request): JsonResponse
    {
        $asignatura = new Asignatura;
        $this->guardar($asignatura, $request->validated());

        return (new AsignaturaResource($asignatura->load(['area', 'requisitos'])))->response()->setStatusCode(201);
    }

    public function update(UpdateAsignaturaRequest $request, int $id): AsignaturaResource
    {
        $asignatura = Asignatura::findOrFail($id);
        $this->guardar($asignatura, $request->validated());

        return new AsignaturaResource($asignatura->load(['area', 'requisitos', 'habilita']));
    }

    /** Borrado suave con transacción y deleted_by. 409 si es requisito de otra asignatura activa. */
    public function destroy(int $id): Response
    {
        $this->enviarAPapelera(Asignatura::class, $id);

        return response()->noContent();
    }

    /** GET /api/asignaturas/papelera — asignaturas eliminadas, con quién y cuándo. */
    public function papelera(Request $request): AnonymousResourceCollection
    {
        $asignaturas = Asignatura::onlyTrashed()->with('area')->orderByDesc('deleted_at')->paginate($this->porPagina($request));

        return AsignaturaResource::collection($asignaturas->withQueryString());
    }

    /** POST /api/asignaturas/{id}/restaurar — 422 si su área está en la papelera. */
    public function restaurar(int $id): AsignaturaResource
    {
        return new AsignaturaResource($this->sacarDePapelera(Asignatura::class, $id)->load('area'));
    }

    private function guardar(Asignatura $asignatura, array $datos): void
    {
        foreach (self::CAMPOS as $campo) {
            if (array_key_exists($campo, $datos)) {
                $asignatura->{$campo} = $datos[$campo];
            }
        }
        $asignatura->save();

        if (array_key_exists('requisitos', $datos)) {
            $asignatura->requisitos()->sync($datos['requisitos']);
        }
    }
}
