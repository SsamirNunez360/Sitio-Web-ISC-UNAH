<?php

namespace App\Http\Controllers\Web\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Noticia\StoreNoticiaRequest;
use App\Http\Requests\Noticia\UpdateNoticiaRequest;
use App\Models\Noticia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Módulo 3 · Noticias (panel Blade). Administrador y editor de contenido.
 * Búsqueda por título o resumen; filtros por categoría, estado y rango de fechas.
 */
class NoticiaController extends Controller
{
    private const FILTROS = ['buscar', 'categoria', 'estado', 'desde', 'hasta'];

    public function index(Request $request): View
    {
        $noticias = Noticia::query()->buscar($request->query('buscar'))->filtrosListado($request)
            ->orderByRaw('publicado_en is null desc')->orderByDesc('publicado_en')
            ->paginate($this->porPagina($request))->withQueryString();

        return view('panel.noticias.index', [
            'noticias' => $noticias,
            'filtrando' => collect(self::FILTROS)->contains(fn ($c) => $request->filled($c)),
            'rangoInvertido' => $request->filled(['desde', 'hasta']) && $request->query('desde') > $request->query('hasta'),
        ]);
    }

    public function create(): View
    {
        $noticia = new Noticia;
        $noticia->categoria = 'aviso';

        return view('panel.noticias.create', compact('noticia'));
    }

    public function store(StoreNoticiaRequest $request): RedirectResponse
    {
        $noticia = (new Noticia)->guardarDatos($request->validated(), $request->file('imagen'));

        return redirect()->route('panel.noticias.show', $noticia)->with('estado', "Se creó la noticia «{$noticia->titulo}».");
    }

    public function show(Noticia $noticia): View
    {
        return view('panel.noticias.show', ['noticia' => $noticia->load(['creador', 'editor'])]);
    }

    public function edit(Noticia $noticia): View
    {
        return view('panel.noticias.edit', compact('noticia'));
    }

    public function update(UpdateNoticiaRequest $request, Noticia $noticia): RedirectResponse
    {
        $noticia->guardarDatos($request->validated(), $request->file('imagen'), $request->boolean('quitar_imagen'));

        return redirect()->route('panel.noticias.show', $noticia)->with('estado', "Se actualizó la noticia «{$noticia->titulo}».");
    }

    public function destroy(Noticia $noticia): RedirectResponse
    {
        $this->enviarAPapelera(Noticia::class, $noticia->id);
        $volver = str_contains(url()->previous(), '/panel/noticias/') ? route('panel.noticias.index') : url()->previous();

        return redirect()->to($volver)->with('estado', "Se envió la noticia «{$noticia->titulo}» a la papelera.");
    }

    public function papelera(Request $request): View
    {
        $noticias = Noticia::onlyTrashed()->with('eliminador')->buscar($request->query('buscar'))
            ->orderByDesc('deleted_at')->paginate($this->porPagina($request))->withQueryString();

        return view('panel.noticias.papelera', compact('noticias'));
    }

    public function restaurar(int $id): RedirectResponse
    {
        $noticia = $this->sacarDePapelera(Noticia::class, $id);

        return redirect()->route('panel.noticias.papelera')->with('estado', "Se restauró la noticia «{$noticia->titulo}».");
    }
}
