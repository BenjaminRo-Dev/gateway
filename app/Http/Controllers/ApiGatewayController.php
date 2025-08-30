<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ApiGatewayController extends Controller
{

    //Actual monolito
    public function handle(Request $request, $service, $path = '')
    {
        $baseUrl = env('SERVICIO_PRINCIPAL');

        if (!$baseUrl) {
            return response()->json(['error' => 'Servicio no encontrado'], 404);
        }

        $url = rtrim($baseUrl, '/') . '/api/' . $service . ($path ? '/' . ltrim($path, '/') : '');
        // return $url;

        $response = Http::withHeaders($request->headers->all())
            ->send($request->method(), $url, [
                'query' => $request->query(),
                'json'  => $request->all(),
            ]);

        return response($response->body(), $response->status())
            ->withHeaders($response->headers());
    }

    //TODO: Para cuando se separe en varios microservicios:
    // public function handle(Request $request, $service, $path = '')
    // {
    //     // Definir a qué microservicio va
    //     $baseUrl = match ($service) {
    //         'carreras' => env('SERVICIO_CARRERAS'),
    //         'materias' => env('SERVICIO_MATERIAS'),
    //         default => null
    //     };

    //     if (!$baseUrl) {
    //         return response()->json(['error' => 'Servicio no encontrado'], 404);
    //     }

    //     // Construir la URL final
    //     // $url = rtrim($baseUrl, '/') . '/api/' . ltrim($path, '/');
    //     $url = rtrim($baseUrl, '/') . '/api/' . ltrim($path ?: $service, '/');
    //     // return $url;

    //     // Reenviar la petición con el mismo método
    //     $response = Http::withHeaders($request->headers->all())
    //         ->send($request->method(), $url, [
    //             'query' => $request->query(),
    //             'json'  => $request->all(),
    //         ]);

    //     return response($response->body(), $response->status())
    //         ->withHeaders($response->headers());
    // }
}
