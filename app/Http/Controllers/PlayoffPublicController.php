<?php

namespace App\Http\Controllers;

use App\Services\PlayoffService;
use Illuminate\View\View;

class PlayoffPublicController extends Controller
{
    public function index(PlayoffService $playoffService): View
    {
        return view('public.playoffs', $playoffService->getBracketData());
    }
}
