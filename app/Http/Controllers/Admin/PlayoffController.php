<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PlayoffMatch;
use App\Services\PlayoffService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class PlayoffController extends Controller
{
    public function __construct(private PlayoffService $playoffService)
    {
    }

    public function index(): View
    {
        return view('admin.playoffs.index', $this->playoffService->getBracketData());
    }

    public function generate(): RedirectResponse
    {
        try {
            $this->playoffService->generateBracket();
            return redirect()->route('admin.playoffs.index')
                ->with('success', 'Llaves de Playoffs generadas desde el Top 4 de la Tabla FIBA.');
        } catch (InvalidArgumentException $e) {
            return redirect()->route('admin.playoffs.index')
                ->with('error', $e->getMessage());
        }
    }

    public function update(Request $request, PlayoffMatch $playoffMatch): RedirectResponse
    {
        $validated = $request->validate([
            'home_score' => ['required', 'integer', 'min:0', 'max:250'],
            'away_score' => ['required', 'integer', 'min:0', 'max:250'],
            'played_at'  => ['nullable', 'date'],
            'venue'      => ['nullable', 'string', 'max:150'],
            'notes'      => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $this->playoffService->recordResult(
                $playoffMatch,
                (int) $validated['home_score'],
                (int) $validated['away_score'],
                $validated['notes'] ?? null,
                $validated['played_at'] ?? null,
                $validated['venue'] ?? null
            );

            return redirect()->route('admin.playoffs.index')
                ->with('success', 'Marcador registrado y llave actualizada automáticamente.');
        } catch (InvalidArgumentException $e) {
            return redirect()->route('admin.playoffs.index')
                ->with('error', $e->getMessage());
        }
    }

    public function reset(): RedirectResponse
    {
        PlayoffMatch::query()->delete();

        return redirect()->route('admin.playoffs.index')
            ->with('success', 'Cuadro de Playoffs reiniciado.');
    }
}
