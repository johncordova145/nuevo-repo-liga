<?php

namespace App\Http\Controllers;

use App\Models\Team;

class TeamPublicController extends Controller
{
    public function index()
    {
        $teams = Team::withCount('players')
            ->orderBy('name', 'asc')
            ->get();

        return view('public.teams.index', compact('teams'));
    }

    public function show(Team $team)
    {
        $players = $team->players()
            ->orderBy('jersey_number', 'asc')
            ->get();

        return view('public.teams.show', compact('team', 'players'));
    }
}
