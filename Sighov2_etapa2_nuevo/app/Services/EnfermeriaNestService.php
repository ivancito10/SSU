<?php

namespace App\Services;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EnfermeriaNestService
{
    protected string $baseUrl;

    public function __construct()
    {
        $url = trim((string) config('services.nestjs.url', ''));
        if ($url === '') {
            $this->baseUrl = '';
            return;
        }
        $this->baseUrl = rtrim($url, '/');
        if (!str_ends_with($this->baseUrl, '/api')) {
            $this->baseUrl .= '/api';
        }
    }

    /**
     * Clave de caché aislada por URL base para no reutilizar tokens al cambiar de entorno en .env
     */
    protected function cacheTokenKey(): string
    {
        return 'nestjs_service_token_' . md5($this->baseUrl);
    }

    /**
     * Obtiene el JWT de NestJS desde sesión, caché o autenticando con las credenciales de config('services.nestjs.*').
     */
    protected function getToken(bool $forzarRenovacion = false): string
    {
        if ($this->baseUrl === '') {
            Log::error('EnfermeriaNestService: SERVICES_NESTJS_URL no está configurado en .env');
            return '';
        }

        $cacheKey = $this->cacheTokenKey();

        if (!$forzarRenovacion) {
            $tokenSesion = (string) session('nest_access_token', '');
            if ($tokenSesion !== '') {
                return $tokenSesion;
            }

            $tokenCompartido = (string) session('access_token', '');
            if ($tokenCompartido !== '') {
                return $tokenCompartido;
            }

            $tokenCache = (string) Cache::get($cacheKey, '');
            if ($tokenCache !== '') {
                return $tokenCache;
            }
        } else {
            session()->forget('nest_access_token');
            Cache::forget($cacheKey);
        }

        $username = (string) config('services.nestjs.username', '');
        $password = (string) config('services.nestjs.password', '');

        if ($username === '' || $password === '') {
            return '';
        }

        try {
            $response = Http::withoutVerifying()
                ->acceptJson()
                ->timeout(5)
                ->post("{$this->baseUrl}/auth/login", [
                    'username' => $username,
                    'password' => $password,
                ]);

            if ($response->successful()) {
                $token = (string) ($response->json('accessToken') ?? $response->json('access_token') ?? '');
                if ($token !== '') {
                    Cache::put($cacheKey, $token, now()->addHours(7));
                    session(['nest_access_token' => $token]);
                    return $token;
                }
            }

            Log::warning("EnfermeriaNestService: login automático falló con HTTP {$response->status()}");
        } catch (\Throwable $e) {
            Log::warning('EnfermeriaNestService: error en login automático: ' . $e->getMessage());
        }

        return '';
    }

    /**
     * Ejecuta una petición HTTP hacia NestJS con Bearer token y reintento único si responde 401.
     */
    protected function requestWithAuth(string $method, string $path, array $payload = [], int $timeout = 5): ?Response
    {
        $token = $this->getToken();
        if ($token === '') {
            return null;
        }

        $endpoint = "{$this->baseUrl}/" . ltrim($path, '/');
        $metodo = strtolower($method);

        $response = Http::withToken($token)
            ->withoutVerifying()
            ->acceptJson()
            ->timeout($timeout)
            ->{$metodo}($endpoint, $payload);

        if ($response->status() === 401) {
            $nuevoToken = $this->getToken(true);
            if ($nuevoToken === '') {
                Log::warning('EnfermeriaNestService: 401 de NestJS, token descartado');
                return null;
            }

            $response = Http::withToken($nuevoToken)
                ->withoutVerifying()
                ->acceptJson()
                ->timeout($timeout)
                ->{$metodo}($endpoint, $payload);
        }

        return $response;
    }

    /**
     * Extrae el arreglo útil de respuestas envueltas en especialista/data/datos.
     */
    protected function unwrapNestedData(mixed $body): ?array
    {
        if (!is_array($body)) {
            return null;
        }

        foreach (['especialista', 'data', 'datos'] as $clave) {
            if (isset($body[$clave]) && is_array($body[$clave])) {
                if (isset($body[$clave]['especialista']) && is_array($body[$clave]['especialista'])) {
                    return $body[$clave]['especialista'];
                }
                return $body[$clave];
            }
        }

        return $body;
    }

    public function obtenerPacientePorId(int $idPersona): ?array
    {
        try {
            $response = $this->requestWithAuth('get', "pacientes/{$idPersona}", [], 5);

            if (!$response) {
                Log::warning("EnfermeriaNestService: sin token válido para paciente #{$idPersona}");
                return null;
            }

            if ($response->successful()) {
                return $this->unwrapNestedData($response->json());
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
        try {
            $response = $this->requestWithAuth('get', 'pacientes', [
                'q'     => trim($termino ?? ''),
                'page'  => $page,
                'limit' => $limit,
            ], 5);

            if ($response && $response->successful()) {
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
        try {
            $response = $this->requestWithAuth('get', 's1/plataforma/listar_especialistas_habilitados', [], 5);

            if ($response && $response->successful()) {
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
        try {
            $query = [
                'limite' => min(max($limite, 1), 100),
                'pagina' => 1,
            ];

            if (!empty(trim($termino))) {
                $query['buscar'] = trim($termino);
            }

            $response = $this->requestWithAuth('get', 'especialistas', $query, 10);

            if ($response && $response->successful()) {
                $body = $response->json();
                return $body['datos'] ?? $body['data'] ?? $body ?? [];
            }
        } catch (\Throwable $e) {
            Log::warning('Error al consultar especialistas en Nest: ' . $e->getMessage());
        }

        return [];
    }

    public function obtenerEspecialistaPorId(int $idEspecialista): ?array
    {
        try {
            $response = $this->requestWithAuth('get', "especialistas/{$idEspecialista}", [], 5);

            if ($response && $response->successful()) {
                return $this->unwrapNestedData($response->json());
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
            $response = $this->requestWithAuth('post', 'pacientes/verificar-rentistas', [
                'idsPersonas' => $ids,
            ], 8);

            if (!$response) {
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
