<?php

namespace App\Http\Controllers;

use App\Services\PokemonMapper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use App\Models\Favorite;

class PokemonController extends Controller
{
    private array $typeColors = [
        'fire'     => '#FF4500', 'water'    => '#1E90FF', 'grass'    => '#3CB371',
        'electric' => '#e6b800', 'psychic'  => '#FF69B4', 'ice'      => '#00CED1',
        'dragon'   => '#7B68EE', 'dark'     => '#4B0082', 'fairy'    => '#FF1493',
        'normal'   => '#A9A9A9', 'fighting' => '#B22222', 'flying'   => '#87CEEB',
        'poison'   => '#9400D3', 'ground'   => '#D2691E', 'rock'     => '#808000',
        'bug'      => '#6B8E23', 'ghost'    => '#483D8B', 'steel'    => '#708090',
    ];

    public function home()
    {
        return view('home');
    }

    public function index(Request $request)
    {
        $search    = trim($request->input('search', ''));
        $typeFilter = trim($request->input('type', ''));
        $error     = null;
        $pokemon   = [];
        $offline   = false;

        if ($request->has('search') && $search === '') {
            $error = 'Por favor escribe un nombre para buscar.';
            return view('pokemon.index', compact('pokemon', 'search', 'error', 'offline'));
        }

        if ($search !== '') {
            try {
                $cacheKey = 'poke_search_' . strtolower($search);
                $data = Cache::remember($cacheKey, 300, function () use ($search) {
                    $r = Http::timeout(6)->get("https://pokeapi.co/api/v2/pokemon/" . strtolower($search));
                    return $r->successful() ? $r->json() : null;
                });

                if ($data) {
                    $pokemon[] = $this->mapListItem($data);
                } else {
                    Cache::forget('poke_search_' . strtolower($search));
                    $local = $this->loadLocal($search);
                    if ($local) { $pokemon[] = $local; $offline = true; }
                    else $error = "No se encontro ningun Pokemon llamado \"$search\".";
                }
            } catch (\Exception) {
                $local = $this->loadLocal($search);
                if ($local) { $pokemon[] = $local; $offline = true; }
                else $error = 'Sin conexion y ese Pokemon no esta descargado.';
            }
        } else {
            try {
                $list = Cache::remember('poke_list_20', 600, function () {
                    $r = Http::timeout(8)->get('https://pokeapi.co/api/v2/pokemon?limit=20');
                    return $r->successful() ? $r->json()['results'] : null;
                });

                if ($list) {
                    // ── MISIÓN EQUIPO 1: Si hay filtro por tipo, cargar detalles ──
                    if ($typeFilter !== '') {
                        foreach ($list as $item) {
                            try {
                                $detailData = Cache::remember('poke_search_' . $item['name'], 300, function () use ($item) {
                                    $r = Http::timeout(6)->get("https://pokeapi.co/api/v2/pokemon/" . $item['name']);
                                    return $r->successful() ? $r->json() : null;
                                });
                                if ($detailData) {
                                    $pokemon[] = $this->mapListItem($detailData);
                                }
                            } catch (\Exception) {
                                // Skip pokemon que no se puede cargar
                            }
                        }

                        // Filtrar por tipo usando PokemonMapper
                        $mapper  = new PokemonMapper();
                        $pokemon = $mapper->filtrarPorTipo($pokemon, $typeFilter);

                    } else {
                        foreach ($list as $item) {
                            $parts = explode('/', rtrim($item['url'], '/'));
                            $id    = end($parts);
                            $pokemon[] = [
                                'name'   => $item['name'],
                                'number' => str_pad($id, 3, '0', STR_PAD_LEFT),
                                'sprite' => "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/{$id}.png",
                                'types'  => [],
                            ];
                        }
                    }
                } else {
                    Cache::forget('poke_list_20');
                    $pokemon = $this->loadAllLocal();
                    $offline = count($pokemon) > 0;
                    if (!$offline) $error = 'No se pudo conectar con la PokeAPI.';
                }
            } catch (\Exception) {
                $pokemon = $this->loadAllLocal();
                $offline = count($pokemon) > 0;
                if (!$offline) $error = 'Sin conexion a internet. No hay Pokemon descargados.';
            }
        }

        return view('pokemon.index', compact('pokemon', 'search', 'error', 'offline'));
    }

    public function show(string $name)
    {
        $offline      = false;
        $isFav        = Favorite::where('user_id', Auth::id())->where('pokemon_name', $name)->exists();
        $isDownloaded = Storage::disk('local')->exists('pokemon/' . strtolower($name) . '.json');

        try {
            $cacheKey = 'poke_detail_' . strtolower($name);
            $data = Cache::remember($cacheKey, 600, function () use ($name) {
                $r = Http::timeout(8)->get("https://pokeapi.co/api/v2/pokemon/" . strtolower($name));
                return $r->successful() ? $r->json() : null;
            });

            if (!$data) {
                Cache::forget('poke_detail_' . strtolower($name));
                $pokemon = $this->loadLocal($name);
                if (!$pokemon) return view('pokemon.not-found', compact('name'));
                $offline = true;
                return view('pokemon.show', compact('pokemon', 'isFav', 'isDownloaded', 'offline'));
            }

            $pokemon = $this->mapDetail($data);

        } catch (\Exception) {
            $pokemon = $this->loadLocal($name);
            if (!$pokemon) return view('pokemon.not-found', compact('name'));
            $offline = true;
        }

        return view('pokemon.show', compact('pokemon', 'isFav', 'isDownloaded', 'offline'));
    }

    public function download(string $name)
    {
        try {
            $response = Http::timeout(10)->get("https://pokeapi.co/api/v2/pokemon/" . strtolower($name));
            if ($response->failed()) return back()->with('error', 'No se pudo descargar. Verifica tu conexion.');

            $data = $this->mapDetail($response->json());

            try {
                $spriteContent   = Http::timeout(8)->get($data['sprite'])->body();
                $data['sprite_b64'] = 'data:image/png;base64,' . base64_encode($spriteContent);
            } catch (\Exception) {
                $data['sprite_b64'] = null;
            }

            Storage::disk('local')->put('pokemon/' . strtolower($name) . '.json', json_encode($data));
            return back()->with('status', ucfirst($name) . ' descargado para uso offline.');

        } catch (\Exception $e) {
            return back()->with('error', 'Error al descargar: ' . $e->getMessage());
        }
    }

    public function about()
    {
        return view('about');
    }

    private function mapListItem(array $data): array
    {
        return [
            'name'   => $data['name'],
            'number' => str_pad($data['id'], 3, '0', STR_PAD_LEFT),
            'sprite' => $data['sprites']['front_default'],
            'types'  => collect($data['types'])->pluck('type.name')->toArray(),
        ];
    }

    private function mapDetail(array $data): array
    {
        $statsRaw = collect($data['stats'])->keyBy('stat.name');
        return [
            'name'        => $data['name'],
            'number'      => str_pad($data['id'], 3, '0', STR_PAD_LEFT),
            'sprite'      => $data['sprites']['other']['official-artwork']['front_default'] ?? $data['sprites']['front_default'],
            'sprite_small'=> $data['sprites']['front_default'],
            'types'       => collect($data['types'])->pluck('type.name')->toArray(),
            'stats'       => [
                'hp'      => $statsRaw->get('hp')['base_stat']      ?? 0,
                'attack'  => $statsRaw->get('attack')['base_stat']  ?? 0,
                'defense' => $statsRaw->get('defense')['base_stat'] ?? 0,
            ],
            'height'      => $data['height'] / 10,
            'weight'      => $data['weight'] / 10,
            'typeColors'  => $this->typeColors,
        ];
    }

    private function loadLocal(string $name): ?array
    {
        $path = 'pokemon/' . strtolower($name) . '.json';
        if (Storage::disk('local')->exists($path)) {
            $data = json_decode(Storage::disk('local')->get($path), true);
            if (!empty($data['sprite_b64'])) $data['sprite'] = $data['sprite_b64'];
            return $data;
        }
        return null;
    }

    private function loadAllLocal(): array
    {
        $files = Storage::disk('local')->files('pokemon');
        $list  = [];
        foreach ($files as $file) {
            $data = json_decode(Storage::disk('local')->get($file), true);
            if ($data) {
                $list[] = [
                    'name'   => $data['name'],
                    'number' => $data['number'],
                    'sprite' => $data['sprite_b64'] ?? $data['sprite'] ?? null,
                    'types'  => $data['types'] ?? [],
                ];
            }
        }
        return $list;
    }
}
