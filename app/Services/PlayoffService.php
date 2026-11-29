<?php

namespace App\Services;

use App\Models\PlayoffMatch;
use App\Models\Team;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use ReflectionMethod;

class PlayoffService
{
    public function getTopQualifiedTeams(int $limit = 4): Collection
    {
        $rows = collect();

        if (class_exists(StandingsService::class)) {
            $standingsService = app(StandingsService::class);
            foreach (['calculate', 'getStandings', 'standings', 'table', 'compute', 'generate', 'index'] as $method) {
                if (method_exists($standingsService, $method)) {
                    $ref = new ReflectionMethod($standingsService, $method);
                    if ($ref->getNumberOfRequiredParameters() === 0) {
                        $result = $standingsService->$method();
                        $rows = collect(is_array($result) ? $result : ($result ?? []));
                        break;
                    }
                }
            }
        }

        $orderedTeams = collect();

        foreach ($rows as $row) {
            $teamId = null;
            if (is_array($row)) {
                $teamId = $row['team_id'] ?? ($row['team']['id'] ?? ($row['id'] ?? null));
            } elseif (is_object($row)) {
                $teamId = $row->team_id ?? ($row->team->id ?? ($row->id ?? null));
            }

            if ($teamId && !$orderedTeams->contains('id', $teamId)) {
                $team = Team::find($teamId);
                if ($team) {
                    $orderedTeams->push($team);
                }
            }

            if ($orderedTeams->count() >= $limit) {
                break;
            }
        }

        if ($orderedTeams->count() < $limit) {
            $extra = Team::whereNotIn('id', $orderedTeams->pluck('id'))
                ->orderBy('id')
                ->take($limit - $orderedTeams->count())
                ->get();
            $orderedTeams = $orderedTeams->concat($extra);
        }

        return $orderedTeams->values();
    }

    public function generateBracket(): void
    {
        $topTeams = $this->getTopQualifiedTeams(4);

        if ($topTeams->count() < 4) {
            throw new InvalidArgumentException('Se requieren al menos 4 equipos registrados para generar los Playoffs.');
        }

        DB::transaction(function () use ($topTeams) {
            PlayoffMatch::query()->delete();

            // Semifinal 1: 1° vs 4°
            PlayoffMatch::create([
                'round'            => 'semifinal',
                'bracket_position' => 1,
                'home_seed'        => 1,
                'away_seed'        => 4,
                'home_team_id'     => $topTeams[0]->id,
                'away_team_id'     => $topTeams[3]->id,
                'played_at'        => now()->addDays(2)->setTime(18, 0),
                'venue'            => 'Coliseo Cerrado de Abancay',
                'status'           => 'scheduled',
            ]);

            // Semifinal 2: 2° vs 3°
            PlayoffMatch::create([
                'round'            => 'semifinal',
                'bracket_position' => 2,
                'home_seed'        => 2,
                'away_seed'        => 3,
                'home_team_id'     => $topTeams[1]->id,
                'away_team_id'     => $topTeams[2]->id,
                'played_at'        => now()->addDays(2)->setTime(20, 0),
                'venue'            => 'Coliseo Cerrado de Abancay',
                'status'           => 'scheduled',
            ]);

            // Tercer Puesto (en espera de perdedores de semifinal)
            PlayoffMatch::create([
                'round'            => 'third_place',
                'bracket_position' => 1,
                'played_at'        => now()->addDays(5)->setTime(18, 0),
                'venue'            => 'Coliseo Cerrado de Abancay',
                'status'           => 'pending',
            ]);

            // Gran Final (en espera de ganadores de semifinal)
            PlayoffMatch::create([
                'round'            => 'final',
                'bracket_position' => 1,
                'played_at'        => now()->addDays(5)->setTime(20, 0),
                'venue'            => 'Coliseo Cerrado de Abancay',
                'status'           => 'pending',
            ]);
        });
    }

    public function recordResult(
        PlayoffMatch $match,
        int $homeScore,
        int $awayScore,
        ?string $notes = null,
        ?string $playedAt = null,
        ?string $venue = null
    ): PlayoffMatch {
        if (!$match->home_team_id || !$match->away_team_id) {
            throw new InvalidArgumentException('Aún no están definidos ambos equipos para este cruce.');
        }

        if ($homeScore === $awayScore) {
            throw new InvalidArgumentException('En Playoffs FIBA no existen empates. Debe haber un ganador tras prórroga.');
        }

        return DB::transaction(function () use ($match, $homeScore, $awayScore, $notes, $playedAt, $venue) {
            $winnerId = $homeScore > $awayScore ? $match->home_team_id : $match->away_team_id;
            $loserId  = $homeScore > $awayScore ? $match->away_team_id : $match->home_team_id;

            $winnerSeed = $homeScore > $awayScore ? $match->home_seed : $match->away_seed;
            $loserSeed  = $homeScore > $awayScore ? $match->away_seed : $match->home_seed;

            $match->update([
                'home_score'     => $homeScore,
                'away_score'     => $awayScore,
                'winner_team_id' => $winnerId,
                'notes'          => $notes,
                'played_at'      => $playedAt ?: $match->played_at,
                'venue'          => $venue ?: $match->venue,
                'status'         => 'finished',
            ]);

            if ($match->round === 'semifinal') {
                $finalMatch = PlayoffMatch::where('round', 'final')->first();
                $thirdMatch = PlayoffMatch::where('round', 'third_place')->first();

                if ($finalMatch) {
                    if ($match->bracket_position === 1) {
                        $finalMatch->home_team_id = $winnerId;
                        $finalMatch->home_seed = $winnerSeed;
                    } else {
                        $finalMatch->away_team_id = $winnerId;
                        $finalMatch->away_seed = $winnerSeed;
                    }
                    if ($finalMatch->home_team_id && $finalMatch->away_team_id && $finalMatch->status === 'pending') {
                        $finalMatch->status = 'scheduled';
                    }
                    $finalMatch->save();
                }

                if ($thirdMatch) {
                    if ($match->bracket_position === 1) {
                        $thirdMatch->home_team_id = $loserId;
                        $thirdMatch->home_seed = $loserSeed;
                    } else {
                        $thirdMatch->away_team_id = $loserId;
                        $thirdMatch->away_seed = $loserSeed;
                    }
                    if ($thirdMatch->home_team_id && $thirdMatch->away_team_id && $thirdMatch->status === 'pending') {
                        $thirdMatch->status = 'scheduled';
                    }
                    $thirdMatch->save();
                }
            }

            return $match->fresh(['homeTeam', 'awayTeam', 'winnerTeam']);
        });
    }

    public function getBracketData(): array
    {
        $semifinals = PlayoffMatch::with(['homeTeam', 'awayTeam', 'winnerTeam'])
            ->where('round', 'semifinal')
            ->orderBy('bracket_position')
            ->get();

        $thirdPlace = PlayoffMatch::with(['homeTeam', 'awayTeam', 'winnerTeam'])
            ->where('round', 'third_place')
            ->first();

        $final = PlayoffMatch::with(['homeTeam', 'awayTeam', 'winnerTeam'])
            ->where('round', 'final')
            ->first();

        $champion = null;
        $runnerUp = null;

        if ($final && $final->status === 'finished' && $final->winner_team_id) {
            $champion = $final->winnerTeam;
            $runnerUp = $final->winner_team_id === $final->home_team_id
                ? $final->awayTeam
                : $final->homeTeam;
        }

        return [
            'semifinals' => $semifinals,
            'thirdPlace' => $thirdPlace,
            'final'      => $final,
            'champion'   => $champion,
            'runnerUp'   => $runnerUp,
            'topSeeds'   => $this->getTopQualifiedTeams(4),
        ];
    }
}
