<?php

namespace App\Services;

class PokemonMapper
{
    /**
     * Mapear datos crudos de PokéAPI a estructura limpia.
     *
     * @param  array  $data  JSON decodificado de PokéAPI
     * @return array  Estructura limpia con: name, sprite, types, hp, attack, defense
     */
    public function map(array $data): array
    {
        return [
            'name'    => $data['name'] ?? 'unknown',
            'sprite'  => $data['sprites']['front_default'] ?? null,
            'types'   => $this->extractTypes($data),
            'hp'      => $this->extractStat($data, 'hp'),
            'attack'  => $this->extractStat($data, 'attack'),
            'defense' => $this->extractStat($data, 'defense'),
        ];
    }

    /**
     * Extraer tipos del Pokémon.
     */
    public function extractTypes(array $data): array
    {
        if (empty($data['types']) || !is_array($data['types'])) {
            return [];
        }

        return collect($data['types'])
            ->pluck('type.name')
            ->filter()
            ->values()
            ->toArray();
    }

    /**
     * Extraer un stat específico (hp, attack, defense).
     */
    public function extractStat(array $data, string $statName): int
    {
        if (empty($data['stats']) || !is_array($data['stats'])) {
            return 0;
        }

        foreach ($data['stats'] as $stat) {
            if (isset($stat['stat']['name']) && $stat['stat']['name'] === $statName) {
                return (int) ($stat['base_stat'] ?? 0);
            }
        }

        return 0;
    }

    /**
     * Normalizar nombre de Pokémon (trim + lowercase).
     */
    public function normalizeName(string $name): string
    {
        return strtolower(trim($name));
    }

    /**
     * Filtrar una lista de Pokémon por tipo.
     * MISIÓN EQUIPO 1: Filtro por tipo.
     *
     * @param  array   $pokemonList  Lista de Pokémon (cada uno con key 'types')
     * @param  string  $type         Tipo a filtrar (ej: "water", "fire")
     * @return array   Lista filtrada con solo los Pokémon de ese tipo
     */
    public function filtrarPorTipo(array $pokemonList, string $type): array
    {
        $type = strtolower(trim($type));

        return array_values(array_filter($pokemonList, function ($pokemon) use ($type) {
            $types = $pokemon['types'] ?? [];
            return in_array($type, array_map('strtolower', $types));
        }));
    }
}
