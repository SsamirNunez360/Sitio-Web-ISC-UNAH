<?php

namespace App\Http\Controllers\Api\Comunicacion;

use App\Http\Controllers\Controller;
use App\Http\Requests\Noticia\StoreNoticiaRequest;
use App\Http\Requests\Noticia\UpdateNoticiaRequest;
use App\Http\Resources\NoticiaResource;
use App\Models\Noticia;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

/**
 * Módulo 3 · Noticias.
 * Público: /api/noticias (solo publicadas). Gestión (admin y editor): /api/gestion/noticias.
 * Para subir imagen use multipart/form-data (en actualizar: POST con _method=PUT).
 */
class NoticiaController extends Controller
{
    /** GET /api/noticias ?buscar= &categoria= &desde= &hasta= */
    public function publicas(Request $request): AnonymousResourceCollection
    {
        $noticias = Noticia::publicadas()->buscar($request->query('buscar'))
            ->filtrosListado($request)
            ->orderByDesc('publicado_en')
            ->paginate($this->porPagina($request))->withQueryString();

        return NoticiaResource::collection($noticias);
    }

    /** GET /api/noticias/{slug} */
    public function publica(string $slug): NoticiaResource
    {
        return new NoticiaResource(Noticia::publicadas()->where('slug', $slug)->firstOrFail());
    }

    /** GET /api/gestion/noticias ?buscar= &categoria= &estado= &desde= &hasta= &orden= */
    public function index(Request $request): AnonymousResourceCollection
    {
        $consulta = Noticia::query()->buscar($request->query('buscar'))->filtrosListado($request);
        $request->filled('orden')
            ? $consulta->ordenar($request->query('orden'))
            : $consulta->orderByRaw('publicado_en is null desc')->orderByDesc('publicado_en');

        return NoticiaResource::collection($consulta->paginate($this->porPagina($request))->withQueryString());
    }

    public function show(int $id): NoticiaResource
    {
        return new NoticiaResource(Noticia::findOrFail($id));
    }

    public function store(StoreNoticiaRequest $request): JsonResponse
    {
        $noticia = (new Noticia)->guardarDatos($request->validated(), $request->file('imagen'));

        return (new NoticiaResource($noticia))->response()->setStatusCode(201);
    }

    public function update(UpdateNoticiaRequest $request, int $id): NoticiaResource
    {
        $noticia = Noticia::findOrFail($id)
            ->guardarDatos($request->validated(), $request->file('imagen'), $request->boolean('quitar_imagen'));

        return new NoticiaResource($noticia);
    }

    public function destroy(int $id): Response
    {
        $this->enviarAPapelera(Noticia::class, $id);

        return response()->noContent();
    }

    public function papelera(Request $request): AnonymousResourceCollection
    {
        $noticias = Noticia::onlyTrashed()->orderByDesc('deleted_at')->paginate($this->porPagina($request));

        return NoticiaResource::collection($noticias->withQueryString());
    }

    public function restaurar(int $id): NoticiaResource
    {
        return new NoticiaResource($this->sacarDePapelera(Noticia::class, $id));
    }
}
