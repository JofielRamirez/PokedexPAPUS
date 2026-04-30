<?php

namespace Tests\Unit;

use App\Services\PokemonMapper;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class PokemonMapperTest extends TestCase
{
    private PokemonMapper $mapper;

    protected function setUp(): void
    {
        parent::setUp();
        $this->mapper = new PokemonMapper();
    }

    // =========================================================================
    // SUITE BASE — 8 Unit Tests
    // =========================================================================

    /**
     * 1. El mapper devuelve un arreglo con las llaves esperadas.
     * // Autor: Lenin Baku Cortez Hernandez
     */
    public function test_mapper_devuelve_arreglo_con_llaves_esperadas(): void
    {
        $rawData = $this->pikachuData();

        $result = $this->mapper->map($rawData);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('name', $result);
        $this->assertArrayHasKey('sprite', $result);
        $this->assertArrayHasKey('types', $result);
        $this->assertArrayHasKey('hp', $result);
        $this->assertArrayHasKey('attack', $result);
        $this->assertArrayHasKey('defense', $result);
    }

    /**
     * 2. Extrae tipos correctamente cuando hay 1 tipo.
     * // Autor: Lenin Baku Cortez Hernandez
     */
    public function test_extrae_tipos_correctamente_con_un_tipo(): void
    {
        $rawData = $this->pikachuData(); // Pikachu solo tiene "electric"

        $result = $this->mapper->map($rawData);

        $this->assertCount(1, $result['types']);
        $this->assertEquals('electric', $result['types'][0]);
    }

    /**
     * 3. Extrae tipos correctamente cuando hay 2 tipos.
     * // Autor: Lenin Baku Cortez Hernandez
     */
    public function test_extrae_tipos_correctamente_con_dos_tipos(): void
    {
        $rawData = $this->bulbasaurData(); // Bulbasaur tiene "grass" y "poison"

        $result = $this->mapper->map($rawData);

        $this->assertCount(2, $result['types']);
        $this->assertContains('grass', $result['types']);
        $this->assertContains('poison', $result['types']);
    }

    /**
     * 4. Extrae stats hp/attack/defense correctamente.
     * // Autor: Jofiel Oryares Ramirez Astorga
     */
    public function test_extrae_stats_hp_attack_defense_correctamente(): void
    {
        $rawData = $this->pikachuData();

        $result = $this->mapper->map($rawData);

        $this->assertEquals(35, $result['hp']);
        $this->assertEquals(55, $result['attack']);
        $this->assertEquals(40, $result['defense']);
    }

    /**
     * 5. Maneja respuesta incompleta (faltan campos) sin romper.
     * // Autor: Jofiel Oryares Ramirez Astorga
     */
    public function test_maneja_respuesta_incompleta_sin_romper(): void
    {
        $rawData = [
            'name' => 'missingno',
            // No tiene sprites, types, ni stats
        ];

        $result = $this->mapper->map($rawData);

        $this->assertEquals('missingno', $result['name']);
        $this->assertNull($result['sprite']);
        $this->assertEmpty($result['types']);
        $this->assertEquals(0, $result['hp']);
        $this->assertEquals(0, $result['attack']);
        $this->assertEquals(0, $result['defense']);
    }

    /**
     * 6. Maneja respuesta vacía sin romper.
     * // Autor: Jofiel Oryares Ramirez Astorga
     */
    public function test_maneja_respuesta_vacia_sin_romper(): void
    {
        $rawData = [];

        $result = $this->mapper->map($rawData);

        $this->assertIsArray($result);
        $this->assertEquals('unknown', $result['name']);
        $this->assertNull($result['sprite']);
        $this->assertEmpty($result['types']);
        $this->assertEquals(0, $result['hp']);
        $this->assertEquals(0, $result['attack']);
        $this->assertEquals(0, $result['defense']);
    }

    /**
     * 7. Normalización de nombre (trim/lower).
     * // Autor: Jesus Arturo Martinez Bazan
     */
    public function test_normalizacion_de_nombre_trim_lower(): void
    {
        $this->assertEquals('pikachu', $this->mapper->normalizeName('  Pikachu  '));
        $this->assertEquals('charizard', $this->mapper->normalizeName('CHARIZARD'));
        $this->assertEquals('bulbasaur', $this->mapper->normalizeName('  BulbaSaur'));
    }

    /**
     * 8. Manejo de "pokemon no encontrado" (respuesta 404) de forma controlada.
     *    Simulamos que la data que llega es null/vacía cuando la API da 404.
     * // Autor: Jesus Arturo Martinez Bazan
     */
    public function test_manejo_pokemon_no_encontrado_controlado(): void
    {
        // Cuando la API devuelve 404, PokeApiService retorna null.
        // El mapper debe manejar un array vacío sin lanzar excepciones.
        $rawData = [];

        $result = $this->mapper->map($rawData);

        $this->assertIsArray($result);
        $this->assertEquals('unknown', $result['name']);
        $this->assertEquals(0, $result['hp']);
    }

    // =========================================================================
    // MISIÓN EQUIPO 1 — Filtro por tipo: 2 Unit Tests extra
    // =========================================================================

    /**
     * 9. filtrarPorTipo(lista, "water") devuelve solo water.
     * // Autor: Lenin Baku Cortez Hernandez
     */
    public function test_filtrar_por_tipo_water_devuelve_solo_water(): void
    {
        $lista = $this->pokemonListForFilter();

        $result = $this->mapper->filtrarPorTipo($lista, 'water');

        $this->assertCount(2, $result); // squirtle y gyarados
        foreach ($result as $pokemon) {
            $this->assertContains('water', $pokemon['types']);
        }
    }

    /**
     * 10. filtrarPorTipo(lista, "fantasma") devuelve vacío.
     * // Autor: Jofiel Oryares Ramirez Astorga
     */
    public function test_filtrar_por_tipo_fantasma_devuelve_vacio(): void
    {
        $lista = $this->pokemonListForFilter();

        $result = $this->mapper->filtrarPorTipo($lista, 'fantasma');

        $this->assertEmpty($result);
    }

    // =========================================================================
    // TÉCNICA ÚNICA — Tests parametrizados (Data Provider) probando 3 tipos
    // =========================================================================

    /**
     * 11-13. Test parametrizado: filtra correctamente por water, fire y grass.
     * // Autor: Jesus Arturo Martinez Bazan
     */
    #[DataProvider('tiposProvider')]
    public function test_filtrar_por_tipo_parametrizado(string $tipo, int $esperados): void
    {
        $lista = $this->pokemonListForFilter();

        $result = $this->mapper->filtrarPorTipo($lista, $tipo);

        $this->assertCount($esperados, $result);
        foreach ($result as $pokemon) {
            $this->assertContains($tipo, $pokemon['types']);
        }
    }

    public static function tiposProvider(): array
    {
        return [
            'filtro water'  => ['water', 2],   // squirtle, gyarados
            'filtro fire'   => ['fire', 1],     // charmander
            'filtro grass'  => ['grass', 1],    // bulbasaur
        ];
    }

    // =========================================================================
    // TESTS ADICIONALES — Para alcanzar 9 por integrante
    // =========================================================================

    /**
     * 14. El mapper extrae correctamente el sprite.
     * // Autor: Lenin Baku Cortez Hernandez
     */
    public function test_mapper_extrae_sprite_correctamente(): void
    {
        $rawData = $this->pikachuData();

        $result = $this->mapper->map($rawData);

        $this->assertNotNull($result['sprite']);
        $this->assertStringContainsString('25.png', $result['sprite']);
    }

    /**
     * 15. El mapper maneja sprite nulo (sin sprites).
     * // Autor: Lenin Baku Cortez Hernandez
     */
    public function test_mapper_maneja_sprite_nulo(): void
    {
        $rawData = [
            'name' => 'test',
            'sprites' => ['front_default' => null],
            'types' => [],
            'stats' => [],
        ];

        $result = $this->mapper->map($rawData);

        $this->assertNull($result['sprite']);
    }

    /**
     * 16. extractStat retorna 0 cuando stats es array vacío.
     * // Autor: Jofiel Oryares Ramirez Astorga
     */
    public function test_extract_stat_con_stats_vacio_retorna_cero(): void
    {
        $rawData = ['stats' => []];

        $this->assertEquals(0, $this->mapper->extractStat($rawData, 'hp'));
        $this->assertEquals(0, $this->mapper->extractStat($rawData, 'attack'));
        $this->assertEquals(0, $this->mapper->extractStat($rawData, 'defense'));
    }

    /**
     * 17. extractTypes con array de types vacío retorna array vacío.
     * // Autor: Jofiel Oryares Ramirez Astorga
     */
    public function test_extract_types_con_array_vacio(): void
    {
        $rawData = ['types' => []];

        $result = $this->mapper->extractTypes($rawData);

        $this->assertIsArray($result);
        $this->assertEmpty($result);
    }

    /**
     * 18. normalizeName con string vacío devuelve string vacío.
     * // Autor: Jesus Arturo Martinez Bazan
     */
    public function test_normalize_name_string_vacio(): void
    {
        $this->assertEquals('', $this->mapper->normalizeName(''));
        $this->assertEquals('', $this->mapper->normalizeName('   '));
    }

    /**
     * 19. filtrarPorTipo con lista vacía devuelve vacío.
     * // Autor: Jesus Arturo Martinez Bazan
     */
    public function test_filtrar_por_tipo_lista_vacia(): void
    {
        $result = $this->mapper->filtrarPorTipo([], 'water');

        $this->assertEmpty($result);
    }

    /**
     * 20. filtrarPorTipo ignora mayúsculas/minúsculas.
     * // Autor: Jesus Arturo Martinez Bazan
     */
    public function test_filtrar_por_tipo_ignora_case(): void
    {
        $lista = $this->pokemonListForFilter();

        $result = $this->mapper->filtrarPorTipo($lista, 'WATER');

        $this->assertCount(2, $result);
    }

    // =========================================================================
    // HELPERS — Datos de prueba simulando PokéAPI
    // =========================================================================

    private function pikachuData(): array
    {
        return [
            'id'   => 25,
            'name' => 'pikachu',
            'sprites' => [
                'front_default' => 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/25.png',
            ],
            'types' => [
                ['slot' => 1, 'type' => ['name' => 'electric', 'url' => '']],
            ],
            'stats' => [
                ['base_stat' => 35, 'stat' => ['name' => 'hp']],
                ['base_stat' => 55, 'stat' => ['name' => 'attack']],
                ['base_stat' => 40, 'stat' => ['name' => 'defense']],
                ['base_stat' => 50, 'stat' => ['name' => 'special-attack']],
                ['base_stat' => 50, 'stat' => ['name' => 'special-defense']],
                ['base_stat' => 90, 'stat' => ['name' => 'speed']],
            ],
            'height' => 4,
            'weight' => 60,
        ];
    }

    private function bulbasaurData(): array
    {
        return [
            'id'   => 1,
            'name' => 'bulbasaur',
            'sprites' => [
                'front_default' => 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/1.png',
            ],
            'types' => [
                ['slot' => 1, 'type' => ['name' => 'grass', 'url' => '']],
                ['slot' => 2, 'type' => ['name' => 'poison', 'url' => '']],
            ],
            'stats' => [
                ['base_stat' => 45, 'stat' => ['name' => 'hp']],
                ['base_stat' => 49, 'stat' => ['name' => 'attack']],
                ['base_stat' => 49, 'stat' => ['name' => 'defense']],
            ],
            'height' => 7,
            'weight' => 69,
        ];
    }

    /**
     * Lista de Pokémon ya mapeados, para probar filtrarPorTipo.
     */
    private function pokemonListForFilter(): array
    {
        return [
            ['name' => 'squirtle',   'types' => ['water'],          'hp' => 44, 'attack' => 48, 'defense' => 65],
            ['name' => 'charmander', 'types' => ['fire'],           'hp' => 39, 'attack' => 52, 'defense' => 43],
            ['name' => 'bulbasaur',  'types' => ['grass', 'poison'],'hp' => 45, 'attack' => 49, 'defense' => 49],
            ['name' => 'pikachu',    'types' => ['electric'],       'hp' => 35, 'attack' => 55, 'defense' => 40],
            ['name' => 'gyarados',   'types' => ['water', 'flying'],'hp' => 95, 'attack' => 125,'defense' => 79],
        ];
    }
}
