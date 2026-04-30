<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class PokeApiService
{
    protected string $baseUrl = 'https://pokeapi.co/api/v2';

    /**
     * Obtener listado de Pokémon.
     */
    public function getList(int $limit = 20): ?array
    {
        $response = Http::timeout(8)->get("{$this->baseUrl}/pokemon?limit={$limit}");

        return $response->successful() ? $response->json() : null;
    }

    /**
     * Obtener detalle de un Pokémon por nombre.
     */
    public function getByName(string $name): ?array
    {
        $normalized = $this->normalizeName($name);
        $response = Http::timeout(8)->get("{$this->baseUrl}/pokemon/{$normalized}");

        return $response->successful() ? $response->json() : null;
    }

    /**
     * Normalizar nombre: trim + lowercase.
     */
    public function normalizeName(string $name): string
    {
        return strtolower(trim($name));
    }
}
