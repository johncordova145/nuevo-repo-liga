<?php

namespace App\Services;

use App\Models\GameMatch;
use App\Models\Team;
use Illuminate\Support\Collection;

class StandingsService
{
   
    public function calculate(?string $category = null): Collection
    {
        $teamsQuery = Team::query()->orderBy('name');

        if ($category && $category !== 'todos') {
            $teamsQuery->where(function ($q) use ($category) {
                $q->where('category', 'like', '%' . $category . '%');
            });
        }

        $teams = $teamsQuery->get();

        $matches = GameMatch::finished()
            ->whereNotNull('home_score')
            ->whereNotNull('away_score')
            ->get();

        return $teams->map(function (Team $team) use ($matches) {
            $pj = 0;
            $pg = 0;
            $pp = 0;
            $pf = 0;
            $pc = 0;

            foreach ($matches as $match) {
                $isHome = $match->home_team_id === $team->id;
                $isAway = $match->away_team_id === $team->id;

                if (! $isHome && ! $isAway) {
                    continue;
                }

                $pj++;
                $scored = $isHome ? (int) $match->home_score : (int) $match->away_score;
                $allowed = $isHome ? (int) $match->away_score : (int) $match->home_score;

                $pf += $scored;
                $pc += $allowed;

                if ($scored > $allowed) {
                    $pg++;
                } elseif ($scored < $allowed) {
                    $pp++;
                }
            }

            $puntos = ($pg * 2) + ($pp * 1);
            $dif = $pf - $pc;

            return (object) [
                'team_id'  => $team->id,
                'equipo'   => $team->name,
                'code'     => $team->code,
                'category' => $team->category,
                'zone'     => $team->zone,
                'pj'       => $pj,
                'pg'       => $pg,
                'pp'       => $pp,
                'pf'       => $pf,
                'pc'       => $pc,
                'dif'      => $dif,
                'puntos'   => $puntos,
            ];
        })->sort(function ($a, $b) {
            
            return [$b->puntos, $b->dif, $b->pf] <=> [$a->puntos, $a->dif, $a->pf];
        })->values();
    }
}