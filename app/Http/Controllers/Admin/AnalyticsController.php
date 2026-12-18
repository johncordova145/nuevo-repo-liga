<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GameMatch;
use App\Models\News;
use App\Models\Player;
use App\Models\PlayerMatchStat;
use App\Models\PlayoffMatch;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    private function normalizeCategory(?string $category): string
    {
        $clean = strtolower(trim((string) $category));

        return array_key_exists($clean, Team::CATEGORIES) ? $clean : 'todos';
    }

    public function indicators(Request $request): View
    {
        $categoria = $this->normalizeCategory($request->query('categoria'));

        $teamsQuery = Team::withCount('players');
        if ($categoria !== 'todos') {
            $teamsQuery->where('category', $categoria);
        }
        $teams = $teamsQuery->orderBy('name')->get();
        $teamIds = $teams->pluck('id');

        $matchesQuery = GameMatch::with(['homeTeam', 'awayTeam'])->withCount('playerStats');
        if ($categoria !== 'todos') {
            $matchesQuery->where(function ($q) use ($teamIds) {
                $q->whereIn('home_team_id', $teamIds)->orWhereIn('away_team_id', $teamIds);
            });
        }
        $matches = $matchesQuery->orderByDesc('played_at')->get();

        $totalMatches = $matches->count();
        $finishedMatches = $matches->where('status', GameMatch::FINISHED);
        $liveMatchesCount = $matches->where('status', GameMatch::LIVE)->count();
        $scheduledMatchesCount = $matches->where('status', GameMatch::SCHEDULED)->count();
        $finishedCount = $finishedMatches->count();

        $completionRate = $totalMatches > 0 ? round(($finishedCount / $totalMatches) * 100, 1) : 0.0;

        $finishedWithStatsCount = $finishedMatches->where('player_stats_count', '>', 0)->count();
        $statsCoverageRate = $finishedCount > 0 ? round(($finishedWithStatsCount / $finishedCount) * 100, 1) : 0.0;

        $totalTeams = $teams->count();
        $totalPlayers = $teams->sum('players_count');
        $avgPlayersPerTeam = $totalTeams > 0 ? round($totalPlayers / $totalTeams, 1) : 0.0;

        $playoffsTotal = PlayoffMatch::count();
        $playoffsFinished = PlayoffMatch::where('status', 'finished')->count();
        $publishedNews = News::published()->count();
        $draftNews = News::whereNull('published_at')->count();

        $allTeams = Team::withCount('players')->get();
        $allMatches = GameMatch::select('id', 'home_team_id', 'away_team_id', 'status')->get();

        $categoryBreakdown = collect(Team::CATEGORIES)->map(function (string $label, string $key) use ($allTeams, $allMatches) {
            $catTeams = $allTeams->where('category', $key);
            $catTeamIds = $catTeams->pluck('id');
            $catMatches = $allMatches->filter(fn ($m) => $catTeamIds->contains($m->home_team_id) || $catTeamIds->contains($m->away_team_id));
            $catFinished = $catMatches->where('status', GameMatch::FINISHED)->count();
            $catTotal = $catMatches->count();

            return [
                'key'       => $key,
                'label'     => $label,
                'teams'     => $catTeams->count(),
                'players'   => $catTeams->sum('players_count'),
                'matches'   => $catTotal,
                'finished'  => $catFinished,
                'pending'   => max($catTotal - $catFinished, 0),
                'progress'  => $catTotal > 0 ? (int) round(($catFinished / $catTotal) * 100) : 0,
            ];
        })->values();

        $matchesWithoutStats = $finishedMatches->where('player_stats_count', 0)->take(6);
        $incompleteRosters = $teams->where('players_count', '<', 5)->take(6);

        return view('admin.analytics.indicators', [
            'categoria'              => $categoria,
            'categories'             => Team::CATEGORIES,
            'totalMatches'           => $totalMatches,
            'finishedCount'          => $finishedCount,
            'liveMatchesCount'       => $liveMatchesCount,
            'scheduledMatchesCount'  => $scheduledMatchesCount,
            'completionRate'         => $completionRate,
            'finishedWithStatsCount' => $finishedWithStatsCount,
            'statsCoverageRate'      => $statsCoverageRate,
            'totalTeams'             => $totalTeams,
            'totalPlayers'           => $totalPlayers,
            'avgPlayersPerTeam'      => $avgPlayersPerTeam,
            'playoffsTotal'          => $playoffsTotal,
            'playoffsFinished'       => $playoffsFinished,
            'publishedNews'          => $publishedNews,
            'draftNews'              => $draftNews,
            'categoryBreakdown'      => $categoryBreakdown,
            'matchesWithoutStats'    => $matchesWithoutStats,
            'incompleteRosters'      => $incompleteRosters,
        ]);
    }

    public function statistics(Request $request): View
    {
        $categoria = $this->normalizeCategory($request->query('categoria'));

        $teamsQuery = Team::query();
        if ($categoria !== 'todos') {
            $teamsQuery->where('category', $categoria);
        }
        $teams = $teamsQuery->orderBy('name')->get();
        $teamIds = $teams->pluck('id');

        $statsRows = PlayerMatchStat::with(['player.team', 'team'])
            ->when($categoria !== 'todos', fn ($q) => $q->whereIn('team_id', $teamIds))
            ->get();

        $playerRankings = $statsRows->groupBy('player_id')->map(function ($rows) {
            $first = $rows->first();
            $player = $first->player;
            $games = $rows->count();
            $points = (int) $rows->sum('points');
            $rebounds = (int) $rows->sum('rebounds');
            $assists = (int) $rows->sum('assists');
            $fouls = (int) $rows->sum('fouls');

            return [
                'player_name' => $player?->full_name ?: 'Jugador #' . $first->player_id,
                'jersey'      => $player?->jersey_number ?? '-',
                'position'    => $player ? $player->positionLabel() : '-',
                'team_name'   => $first->team->name ?? ($player?->team?->name ?? 'Sin equipo'),
                'games'       => $games,
                'points'      => $points,
                'ppg'         => $games > 0 ? round($points / $games, 1) : 0.0,
                'rebounds'    => $rebounds,
                'rpg'         => $games > 0 ? round($rebounds / $games, 1) : 0.0,
                'assists'     => $assists,
                'apg'         => $games > 0 ? round($assists / $games, 1) : 0.0,
                'fouls'       => $fouls,
                'efficiency'  => $points + $rebounds + $assists - $fouls,
            ];
        })->sortByDesc('points')->values();

        $topScorer = $playerRankings->sortByDesc('points')->first();
        $topRebounder = $playerRankings->sortByDesc('rebounds')->first();
        $topAssister = $playerRankings->sortByDesc('assists')->first();

        $finishedMatches = GameMatch::finished()
            ->when($categoria !== 'todos', function ($q) use ($teamIds) {
                $q->whereIn('home_team_id', $teamIds)->orWhereIn('away_team_id', $teamIds);
            })
            ->get();

        $teamPerformance = $teams->map(function (Team $team) use ($finishedMatches) {
            $pj = 0; $pg = 0; $pp = 0; $pf = 0; $pc = 0; $ptsFiba = 0;

            foreach ($finishedMatches as $match) {
                if ($match->home_team_id !== $team->id && $match->away_team_id !== $team->id) {
                    continue;
                }
                $isHome = $match->home_team_id === $team->id;
                $scored = (int) ($isHome ? $match->home_score : $match->away_score);
                $allowed = (int) ($isHome ? $match->away_score : $match->home_score);

                $pj++;
                $pf += $scored;
                $pc += $allowed;

                if ($scored > $allowed) {
                    $pg++;
                    $ptsFiba += 2;
                } else {
                    $pp++;
                    $ptsFiba += 1;
                }
            }

            return [
                'team'     => $team->name,
                'category' => Team::CATEGORIES[$team->category] ?? ucfirst((string) $team->category),
                'pj'       => $pj,
                'pg'       => $pg,
                'pp'       => $pp,
                'win_pct'  => $pj > 0 ? round(($pg / $pj) * 100, 1) : 0.0,
                'pf'       => $pf,
                'pc'       => $pc,
                'avg_pf'   => $pj > 0 ? round($pf / $pj, 1) : 0.0,
                'avg_pc'   => $pj > 0 ? round($pc / $pj, 1) : 0.0,
                'dif'      => $pf - $pc,
                'pts_fiba' => $ptsFiba,
            ];
        })->sortByDesc('pts_fiba')->sortByDesc('dif')->values();

        return view('admin.analytics.statistics', [
            'categoria'       => $categoria,
            'categories'      => Team::CATEGORIES,
            'topScorer'       => $topScorer,
            'topRebounder'    => $topRebounder,
            'topAssister'     => $topAssister,
            'playerRankings'  => $playerRankings->take(15),
            'teamPerformance' => $teamPerformance,
        ]);
    }
}
