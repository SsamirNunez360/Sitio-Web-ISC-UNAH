<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->configurarLimites();
    }

    /**
     * login: 6 intentos por minuto por cuenta e IP (alternar usuario y correo
     * no da más intentos) y 20 por minuto por IP.
     * api: 60 peticiones por minuto por usuario autenticado o IP.
     */
    private function configurarLimites(): void
    {
        $demasiados = fn () => response()->json(
            ['message' => 'Demasiados intentos. Espere un minuto e intente de nuevo.'],
            429
        );

        RateLimiter::for('login', fn (Request $request) => [
            Limit::perMinute(6)
                ->by(mb_strtolower(trim((string) $request->input('login'))).'|'.$request->ip())
                ->response($demasiados),
            Limit::perMinute(20)->by($request->ip())->response($demasiados),
        ]);

        RateLimiter::for('api', fn (Request $request) => Limit::perMinute(60)
            ->by($request->user()?->id ?: $request->ip())
            ->response($demasiados));
    }
}
