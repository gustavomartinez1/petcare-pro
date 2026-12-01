<?php

use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        // Habilita las rutas de la API REST (prefijo /api).
        // Laravel 13 no las incluye por defecto en un proyecto nuevo.
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Toda petición a /api/* recibe los errores en formato JSON.
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // 404: el Route Model Binding no encontró la mascota, o la ruta no existe.
        // Se devuelve un mensaje claro SIN exponer nombres de clases internas.
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if (! $request->is('api/*')) {
                return null;
            }

            $mensaje = $e->getPrevious() instanceof ModelNotFoundException
                ? 'Mascota no encontrada.'
                : 'Recurso no encontrado.';

            return response()->json(['message' => $mensaje], 404);
        });

        // 500: error inesperado. En producción (APP_DEBUG=false) se oculta
        // el detalle de la excepción; el error completo queda en storage/logs.
        $exceptions->render(function (Throwable $e, Request $request) {
            $esErrorControlado = $e instanceof HttpExceptionInterface
                || $e instanceof ValidationException
                || $e instanceof HttpResponseException
                || $e instanceof AuthenticationException;

            if (! $request->is('api/*') || config('app.debug') || $esErrorControlado) {
                return null;
            }

            return response()->json([
                'message' => 'Ocurrió un error interno inesperado. Intente más tarde.',
            ], 500);
        });
    })->create();
