<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminGameRequest;
use App\Models\Game;
use Illuminate\Support\Str;

class GameController extends Controller
{
    public function index()
    {
        $games = Game::query()
            ->withCount(['communities', 'coopSessions'])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(15);

        return view('admin.games.index', compact('games'));
    }

    public function create()
    {
        return view('admin.games.create');
    }

    public function store(AdminGameRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['platforms'] = $this->normalizePlatforms($data['platforms'] ?? null);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        Game::create($data);

        return redirect()
            ->route('admin.games.index')
            ->with('success', 'Categoría de juego creada.');
    }

    public function edit(Game $game)
    {
        return view('admin.games.edit', compact('game'));
    }

    public function update(AdminGameRequest $request, Game $game)
    {
        $data = $request->validated();
        $data['platforms'] = $this->normalizePlatforms($data['platforms'] ?? null);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $game->update($data);

        return redirect()
            ->route('admin.games.index')
            ->with('success', 'Categoría de juego actualizada.');
    }

    public function destroy(Game $game)
    {
        if ($game->communities()->exists() || $game->coopSessions()->exists()) {
            return back()->with('error', 'No puedes eliminar un juego que ya tiene comunidades o partidas. Desactívalo en su lugar.');
        }

        $game->delete();

        return back()->with('success', 'Categoría de juego eliminada.');
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'juego';
        $slug = $base;
        $counter = 2;

        while (Game::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }

    /**
     * @return array<int, string>
     */
    private function normalizePlatforms(?string $platforms): array
    {
        return collect(explode(',', (string) $platforms))
            ->map(fn (string $platform) => trim($platform))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }
}
