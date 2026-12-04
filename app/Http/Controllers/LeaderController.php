<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class LeaderController extends Controller
{
    public function index(Request $request)
    {
        $categories = [
            'points'   => ['label' => 'Puntos',      'short' => 'PTS', 'unit' => 'PPP'],
            'rebounds' => ['label' => 'Rebotes',     'short' => 'REB', 'unit' => 'RPP'],
            'assists'  => ['label' => 'Asistencias', 'short' => 'AST', 'unit' => 'APP'],
        ];

        $category = $request->query('category', 'points');
        if (!array_key_exists($category, $categories)) {
            $category = 'points';
        }

        $stages = DB::table('game_matches')
            ->whereNotNull('stage')
            ->where('stage', '!=', '')
            ->distinct()
            ->orderBy('stage')
            ->pluck('stage');

        $selectedStage = $request->query('stage', 'all');

        // Detección dinámica de columnas de nombre en players
        $hasFirstLast = Schema::hasColumn('players', 'first_name') && Schema::hasColumn('players', 'last_name');
        $hasNombresApellidos = Schema::hasColumn('players', 'nombres') && Schema::hasColumn('players', 'apellidos');

        if ($hasFirstLast) {
            $nameExpr = DB::raw("TRIM(p.first_name || ' ' || p.last_name) as player_name");
            $nameGroup = ['p.first_name', 'p.last_name'];
        } elseif ($hasNombresApellidos) {
            $nameExpr = DB::raw("TRIM(p.nombres || ' ' || p.apellidos) as player_name");
            $nameGroup = ['p.nombres', 'p.apellidos'];
        } elseif (Schema::hasColumn('players', 'full_name')) {
            $nameExpr = 'p.full_name as player_name';
            $nameGroup = ['p.full_name'];
        } elseif (Schema::hasColumn('players', 'nombre')) {
            $nameExpr = 'p.nombre as player_name';
            $nameGroup = ['p.nombre'];
        } elseif (Schema::hasColumn('players', 'name')) {
            $nameExpr = 'p.name as player_name';
            $nameGroup = ['p.name'];
        } else {
            $nameExpr = DB::raw("'Jugador #' || p.id as player_name");
            $nameGroup = [];
        }

        $numberCol = Schema::hasColumn('players', 'jersey_number')
            ? 'jersey_number'
            : (Schema::hasColumn('players', 'number') ? 'number' : (Schema::hasColumn('players', 'dorsal') ? 'dorsal' : null));

        $positionCol = Schema::hasColumn('players', 'position')
            ? 'position'
            : (Schema::hasColumn('players', 'posicion') ? 'posicion' : null);

        $selectFields = [
            'p.id as player_id',
            $nameExpr,
            't.name as team_name',
            DB::raw('COUNT(DISTINCT pms.game_match_id) as games_played'),
            DB::raw("SUM(pms.{$category}) as total_stat"),
            DB::raw("ROUND(CAST(SUM(pms.{$category}) AS FLOAT) / COUNT(DISTINCT pms.game_match_id), 1) as avg_stat"),
        ];

        $groupFields = array_merge(['p.id', 't.name'], $nameGroup);

        if ($numberCol) {
            $selectFields[] = "p.{$numberCol} as jersey_number";
            $groupFields[] = "p.{$numberCol}";
        } else {
            $selectFields[] = DB::raw('NULL as jersey_number');
        }

        if ($positionCol) {
            $selectFields[] = "p.{$positionCol} as position";
            $groupFields[] = "p.{$positionCol}";
        } else {
            $selectFields[] = DB::raw('NULL as position');
        }

        $query = DB::table('player_match_stats as pms')
            ->join('players as p', 'p.id', '=', 'pms.player_id')
            ->join('teams as t', 't.id', '=', 'pms.team_id')
            ->join('game_matches as gm', 'gm.id', '=', 'pms.game_match_id');

        if ($selectedStage !== 'all' && $selectedStage !== '') {
            $query->where('gm.stage', $selectedStage);
        }

        $leaders = $query
            ->select($selectFields)
            ->groupBy($groupFields)
            ->havingRaw("SUM(pms.{$category}) > 0")
            ->orderByDesc('avg_stat')
            ->orderByDesc('total_stat')
            ->limit(10)
            ->get();

        return view('public.leaders', [
            'leaders'        => $leaders,
            'categories'     => $categories,
            'activeCategory' => $category,
            'currentMeta'    => $categories[$category],
            'stages'         => $stages,
            'selectedStage'  => $selectedStage,
        ]);
    }
}