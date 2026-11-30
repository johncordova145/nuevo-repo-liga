<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Player;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TeamRosterController extends Controller
{
    public function index(Team $team)
    {
        $players = $team->players()
            ->orderBy('jersey_number', 'asc')
            ->get();

        $positions = Player::POSITIONS;

        return view('admin.teams.roster', compact('team', 'players', 'positions'));
    }

    public function store(Request $request, Team $team)
    {
        $validated = $request->validate([
            'full_name'     => ['required', 'string', 'max:160'],
            'jersey_number' => [
                'required',
                'integer',
                'between:0,99',
                Rule::unique('players', 'jersey_number')
                    ->where(fn ($query) => $query->where('team_id', $team->id)),
            ],
            'position'      => ['required', Rule::in(array_keys(Player::POSITIONS))],
            'height_cm'     => ['nullable', 'integer', 'between:100,250'],
        ], $this->messages());

        $names = $this->splitFullName($validated['full_name']);

        $team->players()->create([
            'first_name'    => $names['first_name'],
            'last_name'     => $names['last_name'],
            'jersey_number' => $validated['jersey_number'],
            'position'      => $validated['position'],
            'height_cm'     => $validated['height_cm'] ?? null,
        ]);

        return redirect()
            ->route('admin.teams.roster', $team)
            ->with('success', 'Jugador agregado al roster correctamente.');
    }

    public function update(Request $request, Team $team, Player $player)
    {
        abort_unless($player->team_id === $team->id, 404);

        $validated = $request->validate([
            'full_name'     => ['required', 'string', 'max:160'],
            'jersey_number' => [
                'required',
                'integer',
                'between:0,99',
                Rule::unique('players', 'jersey_number')
                    ->where(fn ($query) => $query->where('team_id', $team->id))
                    ->ignore($player->id),
            ],
            'position'      => ['required', Rule::in(array_keys(Player::POSITIONS))],
            'height_cm'     => ['nullable', 'integer', 'between:100,250'],
        ], $this->messages());

        $names = $this->splitFullName($validated['full_name']);

        $player->update([
            'first_name'    => $names['first_name'],
            'last_name'     => $names['last_name'],
            'jersey_number' => $validated['jersey_number'],
            'position'      => $validated['position'],
            'height_cm'     => $validated['height_cm'] ?? null,
        ]);

        return redirect()
            ->route('admin.teams.roster', $team)
            ->with('success', 'Jugador actualizado correctamente.');
    }

    public function destroy(Team $team, Player $player)
    {
        abort_unless($player->team_id === $team->id, 404);

        $player->delete();

        return redirect()
            ->route('admin.teams.roster', $team)
            ->with('success', 'Jugador dado de baja del roster.');
    }

    private function splitFullName(string $fullName): array
    {
        $normalized = preg_replace('/\s+/', ' ', trim($fullName));
        $parts = explode(' ', $normalized, 2);

        return [
            'first_name' => mb_substr($parts[0], 0, 80),
            'last_name'  => mb_substr($parts[1] ?? '', 0, 80),
        ];
    }

    private function messages(): array
    {
        return [
            'full_name.required'     => 'El nombre completo es obligatorio.',
            'jersey_number.required' => 'El número de dorsal es obligatorio.',
            'jersey_number.integer'  => 'El dorsal debe ser un número entero.',
            'jersey_number.between'  => 'El dorsal debe estar entre 0 y 99.',
            'jersey_number.unique'   => 'Ya existe un jugador con ese dorsal en este equipo.',
            'position.required'      => 'La posición es obligatoria.',
            'position.in'            => 'Selecciona una posición válida (Base, Escolta, Alero, Ala-Pívot o Pívot).',
            'height_cm.between'      => 'La estatura debe estar entre 100 y 250 cm.',
        ];
    }
}
