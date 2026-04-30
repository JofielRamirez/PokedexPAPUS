<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use App\Models\Favorite;

class FavoriteController extends Controller
{
    public function index()
    {
        $favorites = Favorite::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        $pokemon = $favorites->map(function ($fav) {
            // Primero intentar local
            $local = $this->loadLocal($fav->pokemon_name);
            if ($local) return $local;

            // Si no, intentar API
            try {
                $response = Http::timeout(5)->get(
                    "https://pokeapi.co/api/v2/pokemon/" . strtolower($fav->pokemon_name)
                );
                if ($response->successful()) {
                    $data = $response->json();
                    return [
                        'name'   => $data['name'],
                        'number' => str_pad($data['id'], 3, '0', STR_PAD_LEFT),
                        'sprite' => $data['sprites']['front_default'],
                        'types'  => collect($data['types'])->pluck('type.name')->toArray(),
                    ];
                }
            } catch (\Exception $e) {}

            // Fallback sin imagen
            return [
                'name'   => $fav->pokemon_name,
                'number' => '???',
                'sprite' => null,
                'types'  => [],
            ];
        });

        return view('favorites.index', compact('pokemon', 'favorites'));
    }

    public function toggle(Request $request, string $name)
    {
        $userId   = Auth::id();
        $existing = Favorite::where('user_id', $userId)->where('pokemon_name', $name)->first();

        if ($existing) {
            $existing->delete();
            $message = ucfirst($name) . ' eliminado de favoritos.';
        } else {
            Favorite::create(['user_id' => $userId, 'pokemon_name' => $name]);
            $message = ucfirst($name) . ' agregado a favoritos.';
        }

        return back()->with('status', $message);
    }

    private function loadLocal(string $name): ?array
    {
        $path = 'pokemon/' . strtolower($name) . '.json';
        if (Storage::disk('local')->exists($path)) {
            $data = json_decode(Storage::disk('local')->get($path), true);
            if (!empty($data['sprite_b64'])) {
                $data['sprite'] = $data['sprite_b64'];
            }
            return $data;
        }
        return null;
    }
}