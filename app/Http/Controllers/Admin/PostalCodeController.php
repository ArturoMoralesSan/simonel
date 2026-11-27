<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PostalCodeController extends Controller
{
    public function show(Request $request)
    {
        $postalCode = $request->input('cp');

        if (!$postalCode || !preg_match('/^\d{5}$/', $postalCode)) {
            return response()->json([
                'success' => false,
                'message' => 'Código postal requerido (5 dígitos)'
            ], 400);
        }

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . config('services.postalia.key'),
            'Accept' => 'application/json'
        ])->get("https://postalia.com.mx/api/codigos-postales/{$postalCode}");

        if (!$response->successful()) {
            report(new \RuntimeException(
                "Postalia respondió {$response->status()}: {$response->body()}"
            ));

            return response()->json([
                'success' => false,
                'message' => 'No se pudo obtener la información',
            ], 502);
        }

        $data = $response->json();

        return response()->json([
            'success' => true,
            'codigo_postal' => $data['codigo_postal'] ?? null,
            'estado' => $data['estado'] ?? null,
            'municipio' => $data['municipio'] ?? null,
            'ciudad' => $data['ciudad'] ?? null,
            'zona' => $data['zona'] ?? null,
            'colonias' => collect($data['colonias'] ?? [])->pluck('nombre')
        ]);
    }
}
