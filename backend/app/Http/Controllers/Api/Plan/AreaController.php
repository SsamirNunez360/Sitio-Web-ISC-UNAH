<?php

namespace App\Http\Controllers\Api\Plan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Area\StoreAreaRequest;
use App\Http\Requests\Area\UpdateAreaRequest;
use App\Http\Resources\AreaResource;
use App\Models\Area;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class AreaController extends Controller
{
    /**
     * GET /api/areas (público) — ordenadas por "orden" salvo que se pida otro ?orden=
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $areas = Area::query()
            ->buscar($request->query('buscar'))
            ->ordenar($request->query('orden', 'orden'))
            ->paginate($this->porPagina($request))
            ->withQueryString();

        return AreaResource::collection($areas);
    }

    public function show(int $id): AreaResource
    {
        return new AreaResource(Area::findOrFail($id));
    }

    public function store(StoreAreaRequest $request): JsonResponse
    {
        $datos = $request->validated();

        $area = new Area;
        $area->nombre = $datos['nombre'];
        $area->slug = $datos['slug'];
        $area->color = $datos['color'];
        $area->descripcion = $datos['descripcion'] ?? null;
        $area->orden = $datos['orden'] ?? ((int) Area::max('orden') + 1);
        $area->save();

        return (new AreaResource($area))->response()->setStatusCode(201);
    }

    public function update(UpdateAreaRequest $request, int $id): AreaResource
    {
        $area = Area::findOrFail($id);

        foreach (['nombre', 'slug', 'color', 'descripcion', 'orden'] as $campo) {
            if ($request->has($campo)) {
                $area->{$campo} = $request->validated($campo);
            }
        }

        $area->save();

        return new AreaResource($area);
    }

    /**
     * Borrado suave (va a la papelera) con transacción y deleted_by. 409 si tiene asignaturas.
     */
    public function destroy(int $id): Response
    {
        $this->enviarAPapelera(Area::class, $id);

        return response()->noContent();
    }

    /** GET /api/areas/papelera — áreas eliminadas, con quién y cuándo. */
    public function papelera(Request $request): AnonymousResourceCollection
    {
        $areas = Area::onlyTrashed()->orderByDesc('deleted_at')->paginate($this->porPagina($request));

        return AreaResource::collection($areas->withQueryString());
    }

    /** POST /api/areas/{id}/restaurar */
    public function restaurar(int $id): AreaResource
    {
        return new AreaResource($this->sacarDePapelera(Area::class, $id));
    }
}
