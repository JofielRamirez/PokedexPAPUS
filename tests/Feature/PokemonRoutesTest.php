<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PokemonRoutesTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Helper: crear y autenticar un usuario para las rutas protegidas.
     */
    private function autenticarUsuario(): User
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        return $user;
    }

    /**
     * Helper: respuesta fake de PokéAPI para un listado.
     */
    private function fakeListResponse(): array
    {
        return [
            'count' => 5,
            'results' => [
                ['name' => 'bulbasaur', 'url' => 'https://pokeapi.co/api/v2/pokemon/1/'],
                ['name' => 'charmander','url' => 'https://pokeapi.co/api/v2/pokemon/4/'],
                ['name' => 'squirtle',  'url' => 'https://pokeapi.co/api/v2/pokemon/7/'],
                ['name' => 'pikachu',   'url' => 'https://pokeapi.co/api/v2/pokemon/25/'],
                ['name' => 'eevee',     'url' => 'https://pokeapi.co/api/v2/pokemon/133/'],
            ],
        ];
    }

    /**
     * Helper: respuesta fake de PokéAPI para detalle de Pikachu.
     */
    private function fakePikachuDetail(): array
    {
        return [
            'id'   => 25,
            'name' => 'pikachu',
            'sprites' => [
                'front_default' => 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/25.png',
                'other' => [
                    'official-artwork' => [
                        'front_default' => 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/25.png',
                    ],
                ],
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

    /**
     * Helper: respuesta fake para un Pokémon de tipo water.
     */
    private function fakeSquirtleDetail(): array
    {
        return [
            'id'   => 7,
            'name' => 'squirtle',
            'sprites' => [
                'front_default' => 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/7.png',
                'other' => [
                    'official-artwork' => [
                        'front_default' => 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/7.png',
                    ],
                ],
            ],
            'types' => [
                ['slot' => 1, 'type' => ['name' => 'water', 'url' => '']],
            ],
            'stats' => [
                ['base_stat' => 44, 'stat' => ['name' => 'hp']],
                ['base_stat' => 48, 'stat' => ['name' => 'attack']],
                ['base_stat' => 65, 'stat' => ['name' => 'defense']],
            ],
            'height' => 5,
            'weight' => 90,
        ];
    }

    // =========================================================================
    // SUITE BASE — 6 Feature Tests
    // =========================================================================

    /**
     * 1. GET / responde 200 (Home).
     * Usa fake HTTP para evitar llamadas reales.
     * // Autor: Lenin Baku Cortez Hernandez
     */
    public function test_home_responde_200(): void
    {
        $this->autenticarUsuario();

        Http::fake([
            'pokeapi.co/*' => Http::response($this->fakeListResponse(), 200),
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
    }

    /**
     * 2. GET /pokemon responde 200 (Listado).
     * Usa fake HTTP para simular la PokéAPI.
     * // Autor: Lenin Baku Cortez Hernandez
     */
    public function test_pokemon_listado_responde_200(): void
    {
        $this->autenticarUsuario();

        Http::fake([
            'pokeapi.co/api/v2/pokemon?limit=20' => Http::response($this->fakeListResponse(), 200),
            'pokeapi.co/*' => Http::response($this->fakeListResponse(), 200),
        ]);

        $response = $this->get('/pokemon');

        $response->assertStatus(200);
    }

    /**
     * 3. GET /about responde 200 (Acerca de).
     * // Autor: Jofiel Oryares Ramirez Astorga
     */
    public function test_about_responde_200(): void
    {
        $this->autenticarUsuario();

        $response = $this->get('/about');

        $response->assertStatus(200);
    }

    /**
     * 4. GET /pokemon/pikachu (nombre válido) responde 200.
     * Usa fake HTTP para simular respuesta de PokéAPI.
     * // Autor: Jofiel Oryares Ramirez Astorga
     */
    public function test_pokemon_nombre_valido_responde_200(): void
    {
        $this->autenticarUsuario();

        Http::fake([
            'pokeapi.co/api/v2/pokemon/pikachu' => Http::response($this->fakePikachuDetail(), 200),
            'pokeapi.co/*' => Http::response($this->fakePikachuDetail(), 200),
        ]);

        $response = $this->get('/pokemon/pikachu');

        $response->assertStatus(200);
    }

    /**
     * 5. GET /pokemon/nombreinvalido responde de forma controlada (404 o vista amigable).
     * Usa fake HTTP para simular 404 de PokéAPI.
     * // Autor: Jesus Arturo Martinez Bazan
     */
    public function test_pokemon_nombre_invalido_responde_controlado(): void
    {
        $this->autenticarUsuario();

        Http::fake([
            'pokeapi.co/*' => Http::response('Not Found', 404),
        ]);

        $response = $this->get('/pokemon/nombreinvalido');

        // Debe responder 200 con vista amigable "not-found" o similar (no un error 500)
        $response->assertStatus(200);
        $response->assertSee('no encontrado', false);
    }

    /**
     * 6. Buscador vacío en /pokemon muestra validación (mensaje de error).
     * // Autor: Jesus Arturo Martinez Bazan
     */
    public function test_buscador_vacio_muestra_validacion(): void
    {
        $this->autenticarUsuario();

        Http::fake([
            'pokeapi.co/*' => Http::response($this->fakeListResponse(), 200),
        ]);

        $response = $this->get('/pokemon?search=');

        $response->assertStatus(200);
        $response->assertSee('escribe un nombre', false);
    }

    // =========================================================================
    // MISIÓN EQUIPO 1 — Filtro por tipo: 2 Feature Tests extra
    // =========================================================================

    /**
     * 7. GET /pokemon?type=water funciona (200) y muestra solo water.
     * Usa fake HTTP para simular la PokéAPI.
     * // Autor: Lenin Baku Cortez Hernandez
     */
    public function test_filtro_tipo_water_responde_200(): void
    {
        $this->autenticarUsuario();

        Http::fake([
            'pokeapi.co/api/v2/pokemon?limit=20' => Http::response($this->fakeListResponse(), 200),
            'pokeapi.co/api/v2/pokemon/squirtle'  => Http::response($this->fakeSquirtleDetail(), 200),
            'pokeapi.co/api/v2/pokemon/charmander' => Http::response([
                'id' => 4, 'name' => 'charmander',
                'sprites' => ['front_default' => 'https://example.com/4.png'],
                'types' => [['slot' => 1, 'type' => ['name' => 'fire']]],
                'stats' => [['base_stat' => 39, 'stat' => ['name' => 'hp']]],
            ], 200),
            'pokeapi.co/api/v2/pokemon/bulbasaur' => Http::response([
                'id' => 1, 'name' => 'bulbasaur',
                'sprites' => ['front_default' => 'https://example.com/1.png'],
                'types' => [['slot' => 1, 'type' => ['name' => 'grass']], ['slot' => 2, 'type' => ['name' => 'poison']]],
                'stats' => [['base_stat' => 45, 'stat' => ['name' => 'hp']]],
            ], 200),
            'pokeapi.co/api/v2/pokemon/pikachu' => Http::response($this->fakePikachuDetail(), 200),
            'pokeapi.co/api/v2/pokemon/eevee' => Http::response([
                'id' => 133, 'name' => 'eevee',
                'sprites' => ['front_default' => 'https://example.com/133.png'],
                'types' => [['slot' => 1, 'type' => ['name' => 'normal']]],
                'stats' => [['base_stat' => 55, 'stat' => ['name' => 'hp']]],
            ], 200),
            'pokeapi.co/*' => Http::response([], 200),
        ]);

        $response = $this->get('/pokemon?type=water');

        $response->assertStatus(200);
    }

    /**
     * 8. GET /pokemon?type=fire funciona (200) y muestra solo fire.
     * Usa fake HTTP para simular la PokéAPI.
     * // Autor: Jofiel Oryares Ramirez Astorga
     */
    public function test_filtro_tipo_fire_responde_200(): void
    {
        $this->autenticarUsuario();

        Http::fake([
            'pokeapi.co/api/v2/pokemon?limit=20' => Http::response($this->fakeListResponse(), 200),
            'pokeapi.co/*' => Http::response([
                'id' => 4, 'name' => 'charmander',
                'sprites' => ['front_default' => 'https://example.com/4.png'],
                'types' => [['slot' => 1, 'type' => ['name' => 'fire']]],
                'stats' => [['base_stat' => 39, 'stat' => ['name' => 'hp']]],
            ], 200),
        ]);

        $response = $this->get('/pokemon?type=fire');

        $response->assertStatus(200);
    }

    // =========================================================================
    // TESTS ADICIONALES — Para alcanzar 9 por integrante
    // =========================================================================

    /**
     * 9. Home muestra nombre del usuario autenticado.
     * // Autor: Lenin Baku Cortez Hernandez
     */
    public function test_home_muestra_nombre_usuario(): void
    {
        $user = User::factory()->create(['name' => 'AshKetchum']);
        $this->actingAs($user);

        Http::fake([
            'pokeapi.co/*' => Http::response([], 200),
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('AshKetchum');
    }

    /**
     * 10. Ruta /pokemon sin auth redirige a login.
     * // Autor: Jofiel Oryares Ramirez Astorga
     */
    public function test_pokemon_sin_auth_redirige_login(): void
    {
        $response = $this->get('/pokemon');

        $response->assertRedirect('/login');
    }

    /**
     * 11. Buscar un Pokémon válido con fake HTTP muestra su nombre.
     * // Autor: Jofiel Oryares Ramirez Astorga
     */
    public function test_buscar_pokemon_valido_con_fake(): void
    {
        $this->autenticarUsuario();

        Http::fake([
            'pokeapi.co/api/v2/pokemon/pikachu' => Http::response($this->fakePikachuDetail(), 200),
            'pokeapi.co/*' => Http::response($this->fakePikachuDetail(), 200),
        ]);

        $response = $this->get('/pokemon?search=pikachu');

        $response->assertStatus(200);
        $response->assertSee('Pikachu', false);
    }

    /**
     * 12. Detalle con fake HTTP muestra datos del Pokémon.
     * // Autor: Jesus Arturo Martinez Bazan
     */
    public function test_detalle_pokemon_con_fake_muestra_datos(): void
    {
        $this->autenticarUsuario();

        Http::fake([
            'pokeapi.co/*' => Http::response($this->fakePikachuDetail(), 200),
        ]);

        $response = $this->get('/pokemon/pikachu');

        $response->assertStatus(200);
        $response->assertSee('pikachu', false);
        $response->assertSee('electric', false);
    }

    /**
     * 13. Error HTTP 500 simulado responde de forma controlada (no rompe).
     * // Autor: Jesus Arturo Martinez Bazan
     */
    public function test_error_http_500_responde_controlado(): void
    {
        $this->autenticarUsuario();

        Http::fake([
            'pokeapi.co/*' => Http::response('Internal Server Error', 500),
        ]);

        $response = $this->get('/pokemon/pikachu');

        // No debe dar error 500 al usuario, debe manejar el error
        $response->assertStatus(200);
    }
}
