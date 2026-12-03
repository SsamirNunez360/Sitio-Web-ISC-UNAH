<?php

namespace App\Http\Controllers\Api\Maestros;

use App\Http\Controllers\Controller;
use App\Http\Requests\Docente\StoreDocenteRequest;
use App\Http\Requests\Docente\UpdateDocenteRequest;
use App\Http\Resources\DocenteResource;
use App\Models\Docente;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

/**
 * Módulo 2 · Docentes. CRUD del administrador y lectura pública del directorio (/maestros).
 * Para enviar foto use multipart/form-data (en actualizar: POST con _method=PUT).
 */
class DocenteController extends Controller
{
    private const RELACIONES = ['asignaturas.area'];

    /** GET /api/docentes ?buscar= &tipo= &activo= &publicado= &area_id= &orden= &per_page= */
    public function index(Request $request): AnonymousResourceCollection
    {
        $consulta = Docente::query()->with(self::RELACIONES)->buscar($request->query('buscar'));
        $request->filled('orden') ? $consulta->ordenar($request->query('orden')) : $consulta->orderBy('nombre_completo');

        $consulta->when($request->filled('tipo'), fn ($q) => $q->where('tipo', $request->query('tipo')));
        foreach (['activo', 'publicado'] as $filtro) {
            $consulta->when($request->filled($filtro), fn ($q) => $q->where($filtro, $request->boolean($filtro)));
        }
        $consulta->when($request->filled('area_id'), fn ($q) => $q->whereHas(
            'asignaturas', fn ($a) => $a->where('area_id', (int) $request->query('area_id'))
        ));

        return DocenteResource::collection($consulta->paginate($this->porPagina($request))->withQueryString());
    }

    /** GET /api/maestros (público): solo docentes publicados y activos, por nombre. */
    public function directorio(Request $request): AnonymousResourceCollection
    {
        $docentes = Docente::visibles()->with(self::RELACIONES)
            ->buscar($request->query('buscar'))->orderBy('nombre_completo')
            ->paginate($this->porPagina($request))->withQueryString();

        return DocenteResource::collection($docentes);
    }

    /** GET /api/maestros/{id} (público) */
    public function perfil(int $id): DocenteResource
    {
        return new DocenteResource(Docente::visibles()->with(self::RELACIONES)->findOrFail($id));
    }

    public function show(int $id): DocenteResource
    {
        return new DocenteResource(Docente::with(self::RELACIONES)->findOrFail($id));
    }

    public function store(StoreDocenteRequest $request): JsonResponse
    {
        $docente = (new Docente)->guardarDatos($request->validated(), $request->file('foto'));

        return (new DocenteResource($docente->load(self::RELACIONES)))->response()->setStatusCode(201);
    }

    public function update(UpdateDocenteRequest $request, int $id): DocenteResource
    {
        $docente = Docente::findOrFail($id)
            ->guardarDatos($request->validated(), $request->file('foto'), $request->boolean('quitar_foto'));

        return new DocenteResource($docente->load(self::RELACIONES));
    }

    /** Borrado suave con transacción y deleted_by. */
    public function destroy(int $id): Response
    {
        $this->enviarAPapelera(Docente::class, $id);

        return response()->noContent();
    }

    /** GET /api/docentes/papelera */
    public function papelera(Request $request): AnonymousResourceCollection
    {
        $docentes = Docente::onlyTrashed()->orderByDesc('deleted_at')->paginate($this->porPagina($request));

        return DocenteResource::collection($docentes->withQueryString());
    }

    /** POST /api/docentes/{id}/restaurar */
    public function restaurar(int $id): DocenteResource
    {
        return new DocenteResource($this->sacarDePapelera(Docente::class, $id)->load(self::RELACIONES));
    }
}
