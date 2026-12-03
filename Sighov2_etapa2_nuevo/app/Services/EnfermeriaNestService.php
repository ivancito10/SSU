<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EnfermeriaNestService
{
    protected string $baseUrl;

    public function __construct()
    {
        $url = config('services.nestjs.url', 'http://localhost:3000/api');
        $this->baseUrl = rtrim($url, '/');
        if (!str_ends_with($this->baseUrl, '/api')) {
            $this->baseUrl .= '/api';
        }
    }

    /**
     * Obtiene el token emitido por NestJS almacenado en la sesión
     */
    protected function getToken(): string
    {
        return (string) session('nest_access_token', '');
    }

    public function obtenerPacientePorId(int $idPersona): ?array
    {
        $token = $this->getToken();

        if ($token === '') {
            Log::warning("EnfermeriaNestService: sin token en sesión para paciente #{$idPersona}");
            return null;
        }

        try {
            $response = Http::withToken($token)
                ->acceptJson()
                ->timeout(5)
                ->get("{$this->baseUrl}/pacientes/{$idPersona}");

            if ($response->status() === 401) {
                // Token inválido o vencido: se invalida para no reintentar en cada fila
                session()->forget('nest_access_token');
                Log::warning('EnfermeriaNestService: 401 de NestJS, token descartado');
                return null;
            }

            if ($response->successful()) {
                $body = $response->json();
                if (!is_array($body)) {
                    return null;
                }
                if (isset($body['especialista']) && is_array($body['especialista'])) {
                    return $body['especialista'];
                }
                if (isset($body['data']['especialista']) && is_array($body['data']['especialista'])) {
                    return $body['data']['especialista'];
                }
                if (isset($body['datos']['especialista']) && is_array($body['datos']['especialista'])) {
                    return $body['datos']['especialista'];
                }
                if (isset($body['data']) && is_array($body['data'])) {
                    return $body['data'];
                }
                if (isset($body['datos']) && is_array($body['datos'])) {
                    return $body['datos'];
                }
                return $body;
            }

            Log::warning("EnfermeriaNestService: HTTP {$response->status()} en paciente #{$idPersona}");
            return null;
        } catch (\Throwable $th) {
            Log::error('EnfermeriaNestService: ' . $th->getMessage());
            return null;
        }
    }

    public function buscarPacientes(?string $termino = '', int $page = 1, int $limit = 20): array
    {
        $token = $this->getToken();

        if ($token === '') {
            return ['data' => [], 'meta' => []];
        }

        try {
            $response = Http::withToken($token)
                ->acceptJson()
                ->timeout(5)
                ->get("{$this->baseUrl}/pacientes", [
                    'q'     => trim($termino ?? ''),
                    'page'  => $page,
                    'limit' => $limit,
                ]);

            if ($response->status() === 401) {
                session()->forget('nest_access_token');
                return ['data' => [], 'meta' => []];
            }

            if ($response->successful()) {
                $data = $response->json();
                return isset($data['data']) ? $data : ['data' => $data, 'meta' => []];
            }

            return ['data' => [], 'meta' => []];
        } catch (\Throwable $th) {
            return ['data' => [], 'meta' => []];
        }
    }

    public function listarEspecialistasHabilitados(): array
    {
        $token = $this->getToken();

        if ($token === '') {
            return [];
        }

        try {
            $response = Http::withToken($token)
                ->acceptJson()
                ->timeout(5)
                ->get("{$this->baseUrl}/s1/plataforma/listar_especialistas_habilitados");

            if ($response->status() === 401) {
                session()->forget('nest_access_token');
                return [];
            }

            if ($response->successful()) {
                $body = $response->json();
                return $body['data'] ?? $body ?? [];
            }

            return [];
        } catch (\Throwable $th) {
            return [];
        }
    }
    /**
     * Obtiene especialistas activos con opción de búsqueda por nombre o especialidad
     */
    public function obtenerEspecialistas(string $termino = '', int $limite = 100): array
    {
        $token = $this->getToken();
        if ($token === '') {
            return [];
        }

        try {
            $query = [
                'limite' => min(max($limite, 1), 100),
                'pagina' => 1,
            ];

            if (!empty(trim($termino))) {
                $query['buscar'] = trim($termino);
            }

            $response = Http::withToken($token)
                ->withoutVerifying()
                ->acceptJson()
                ->timeout(10)
                ->get("{$this->baseUrl}/especialistas", $query);

            if ($response->status() === 401) {
                session()->forget('nest_access_token');
                return [];
            }

            if ($response->successful()) {
                $body = $response->json();
                return $body['datos'] ?? $body['data'] ?? $body ?? [];
            }
        } catch (\Throwable $e) {
            Log::warning("Error al consultar especialistas en Nest: " . $e->getMessage());
        }

        return [];
    }

    public function obtenerEspecialistaPorId(int $idEspecialista): ?array
    {
        $token = $this->getToken();
        if ($token === '') {
            return null;
        }

        try {
            $response = Http::withToken($token)
                ->withoutVerifying()
                ->acceptJson()
                ->timeout(5)
                ->get("{$this->baseUrl}/especialistas/{$idEspecialista}");

            if ($response->status() === 401) {
                session()->forget('nest_access_token');
                return null;
            }

            if ($response->successful()) {
                $body = $response->json();
                if (!is_array($body)) {
                    return null;
                }
                if (isset($body['especialista']) && is_array($body['especialista'])) {
                    return $body['especialista'];
                }
                if (isset($body['data']['especialista']) && is_array($body['data']['especialista'])) {
                    return $body['data']['especialista'];
                }
                if (isset($body['datos']['especialista']) && is_array($body['datos']['especialista'])) {
                    return $body['datos']['especialista'];
                }
                if (isset($body['data']) && is_array($body['data'])) {
                    return $body['data'];
                }
                if (isset($body['datos']) && is_array($body['datos'])) {
                    return $body['datos'];
                }
                return $body;
            }
        } catch (\Throwable $e) {
            Log::warning("Error al consultar especialista #{$idEspecialista} en Nest: " . $e->getMessage());
        }

        return null;
    }

    /**
     * Consulta por lote en NestJS (esquema afiliacion) si cada id_persona es Rentista Titular (A) o Beneficiario (B).
     */
    public function obtenerEstadoRentistas(array $idsPersonas): array
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $idsPersonas), fn ($id) => $id > 0)));
        if (empty($ids)) {
            return [];
        }

        try {
            $token = $this->getToken();
            $http = Http::withoutVerifying()
                ->acceptJson()
                ->timeout(8);

            if ($token !== '') {
                $http = $http->withToken($token);
            }

            $response = $http->post("{$this->baseUrl}/pacientes/verificar-rentistas", [
                'idsPersonas' => $ids,
            ]);

            if ($response->status() === 401) {
                session()->forget('nest_access_token');
                return [];
            }

            if (!$response->successful()) {
                Log::warning("EnfermeriaNestService: HTTP {$response->status()} en verificar-rentistas");
                return [];
            }

            $body = $response->json();
            $items = (isset($body['data']) && is_array($body['data']))
                ? $body['data']
                : (is_array($body) ? $body : []);

            $mapa = [];
            foreach ($items as $item) {
                if (is_array($item) && !empty($item['idPersona'])) {
                    $mapa[(int) $item['idPersona']] = [
                        'esRentistaA'  => (bool) ($item['esRentistaA'] ?? false),
                        'esRentistaB'  => (bool) ($item['esRentistaB'] ?? false),
                        'tipoRentista' => $item['tipoRentista'] ?? null,
                    ];
                }
            }

            return $mapa;
        } catch (\Throwable $e) {
            Log::warning('EnfermeriaNestService: error consultando rentistas en NestJS: ' . $e->getMessage());
            return [];
        }
    }
}