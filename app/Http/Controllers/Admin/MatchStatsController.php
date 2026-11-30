<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GameMatch;
use App\Models\Player;
use App\Models\PlayerMatchStat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MatchStatsController extends Controller
{
    public function edit(GameMatch $match): View|RedirectResponse
    {
        if (! $match->isFinished()) {
            return redirect()
                ->route('admin.matches.index')
                ->with('error', 'Solo se pueden cargar estadísticas en partidos cuyo estado sea Finalizado.');
        }

        $match->load(['homeTeam', 'awayTeam']);

        $homePlayers = Player::where('team_id', $match->home_team_id)
            ->orderBy('jersey_number')
            ->get();

        $awayPlayers = Player::where('team_id', $match->away_team_id)
            ->orderBy('jersey_number')
            ->get();

        $existingStats = PlayerMatchStat::where('game_match_id', $match->id)
            ->get()
            ->keyBy('player_id');

        $homePointsSum = $homePlayers->sum(fn ($p) => (int) ($existingStats->get($p->id)?->points ?? 0));
        $awayPointsSum = $awayPlayers->sum(fn ($p) => (int) ($existingStats->get($p->id)?->points ?? 0));

        return view('admin.matches.stats', [
            'match' => $match,
            'homePlayers' => $homePlayers,
            'awayPlayers' => $awayPlayers,
            'existingStats' => $existingStats,
            'homePointsSum' => $homePointsSum,
            'awayPointsSum' => $awayPointsSum,
            'hasSavedStats' => $existingStats->isNotEmpty(),
        ]);
    }

    public function update(Request $request, GameMatch $match): RedirectResponse
    {
        if (! $match->isFinished()) {
            return redirect()
                ->route('admin.matches.index')
                ->with('error', 'Solo se pueden registrar estadísticas en partidos cuyo estado sea Finalizado.');
        }

        $validated = $request->validate([
            'stats' => ['required', 'array'],
            'stats.*.points' => ['required', 'integer', 'min:0'],
            'stats.*.rebounds' => ['required', 'integer', 'min:0'],
            'stats.*.assists' => ['required', 'integer', 'min:0'],
            'stats.*.fouls' => ['required', 'integer', 'min:0', 'max:5'],
        ], [
            'stats.required' => 'No hay jugadores para registrar estadísticas.',
            'stats.*.points.required' => 'Los puntos son obligatorios.',
            'stats.*.points.integer' => 'Los puntos deben ser un número entero.',
            'stats.*.points.min' => 'Los puntos deben ser mayores o iguales a 0.',
            'stats.*.rebounds.required' => 'Los rebotes son obligatorios.',
            'stats.*.rebounds.integer' => 'Los rebotes deben ser un número entero.',
            'stats.*.rebounds.min' => 'Los rebotes deben ser mayores o iguales a 0.',
            'stats.*.assists.required' => 'Las asistencias son obligatorias.',
            'stats.*.assists.integer' => 'Las asistencias deben ser un número entero.',
            'stats.*.assists.min' => 'Las asistencias deben ser mayores o iguales a 0.',
            'stats.*.fouls.required' => 'Las faltas son obligatorias.',
            'stats.*.fouls.integer' => 'Las faltas deben ser un número entero.',
            'stats.*.fouls.min' => 'Las faltas deben ser mayores o iguales a 0.',
            'stats.*.fouls.max' => 'Un jugador no puede registrar más de 5 faltas.',
        ]);

        $validPlayers = Player::whereIn('team_id', [$match->home_team_id, $match->away_team_id])
            ->get()
            ->keyBy('id');

        $submittedIds = array_map('intval', array_keys($validated['stats']));
        $allowedIds = $validPlayers->keys()->map(fn ($id) => (int) $id)->all();

        if (! empty(array_diff($submittedIds, $allowedIds))) {
            return back()
                ->withErrors(['stats' => 'Uno o más jugadores no pertenecen a los equipos de este partido.'])
                ->withInput();
        }

        DB::transaction(function () use ($match, $validated, $validPlayers) {
            foreach ($validated['stats'] as $playerId => $row) {
                $player = $validPlayers->get((int) $playerId);

                PlayerMatchStat::updateOrCreate(
                    [
                        'game_match_id' => $match->id,
                        'player_id' => $player->id,
                    ],
                    [
                        'team_id' => $player->team_id,
                        'points' => (int) $row['points'],
                        'rebounds' => (int) $row['rebounds'],
                        'assists' => (int) $row['assists'],
                        'fouls' => (int) $row['fouls'],
                    ]
                );
            }
        });

        $savedStats = PlayerMatchStat::where('game_match_id', $match->id)->get();
        $homeSum = (int) $savedStats->where('team_id', $match->home_team_id)->sum('points');
        $awaySum = (int) $savedStats->where('team_id', $match->away_team_id)->sum('points');

        $warnings = [];
        if ($match->home_score !== null && $homeSum !== (int) $match->home_score) {
            $warnings[] = "Local ({$match->homeTeam->name}): la suma de puntos individuales ({$homeSum}) difiere del marcador final ({$match->home_score}).";
        }
        if ($match->away_score !== null && $awaySum !== (int) $match->away_score) {
            $warnings[] = "Visitante ({$match->awayTeam->name}): la suma de puntos individuales ({$awaySum}) difiere del marcador final ({$match->away_score}).";
        }

        $redirect = redirect()
            ->route('admin.matches.stats.edit', $match)
            ->with('success', 'Planilla de estadísticas guardada correctamente.');

        if (! empty($warnings)) {
            $redirect->with('score_warnings', $warnings);
        }

        return $redirect;
    }
}
