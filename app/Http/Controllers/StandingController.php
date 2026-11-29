<?php

namespace App\Http\Controllers;

use App\Services\StandingsService;
use Illuminate\Http\Request;

class StandingController extends Controller
{
    public function index(Request $request, StandingsService $standingsService)
    {
        $categoria = $request->get('categoria', 'todos');
        $teams = $standingsService->calculate($categoria);

        return view('public.standings', compact('teams', 'categoria'));
    }
}