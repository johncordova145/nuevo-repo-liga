<?php

namespace App\Http\Controllers;

use App\Models\GameMatch;
use App\Services\PdfReportService;
use App\Services\StandingsService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class ReportExportController extends Controller
{
    private const CATEGORY_LABELS = [
        'todos'    => 'Todas las categorías',
        'mayores'  => 'Mayores',
        'hombres'  => 'Hombres',
        'femenino' => 'Femenino',
        'u19'      => 'U19',
        'u14'      => 'U14',
    ];

    public function standingsPrint(Request $request, StandingsService $standingsService): View
    {
        $categoria = $this->normalizeCategory($request->query('categoria'));
        $categoryLabel = $this->categoryLabel($categoria);
        $teams = $standingsService->calculate($categoria);
        $generatedAt = now();

        return view('public.reports.standings-print', compact('teams', 'categoria', 'categoryLabel', 'generatedAt'));
    }

    public function standingsPdf(
        Request $request,
        StandingsService $standingsService,
        PdfReportService $pdfReportService
    ): Response {
        $categoria = $this->normalizeCategory($request->query('categoria'));
        $categoryLabel = $this->categoryLabel($categoria);
        $teams = $standingsService->calculate($categoria);
        $generatedAt = now();

        $binary = $pdfReportService->generateStandingsPdf($teams, $categoryLabel, $generatedAt);
        $filename = 'tabla-posiciones-' . $categoria . '-' . $generatedAt->format('Ymd') . '.pdf';

        return response($binary, 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control'       => 'no-store, no-cache, must-revalidate',
        ]);
    }

    public function calendarPrint(Request $request): View
    {
        $data = $this->resolveCalendarData($request);

        return view('public.reports.calendar-print', $data);
    }

    public function calendarPdf(Request $request, PdfReportService $pdfReportService): Response
    {
        $data = $this->resolveCalendarData($request);

        $binary = $pdfReportService->generateCalendarPdf(
            $data['days'],
            $data['month'],
            $data['categoryLabel'],
            $data['generatedAt']
        );

        $filename = 'calendario-' . $data['month']->format('Y-m') . '-' . $data['categoria'] . '.pdf';

        return response($binary, 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control'       => 'no-store, no-cache, must-revalidate',
        ]);
    }

    /** @return array{month: Carbon, days: Collection, totalMatches: int, categoria: string, categoryLabel: string, generatedAt: Carbon} */
    private function resolveCalendarData(Request $request): array
    {
        $month = $this->parseMonth($request->query('mes'));
        $categoria = $this->normalizeCategory($request->query('categoria'));
        $categoryLabel = $this->categoryLabel($categoria);

        $matches = GameMatch::with(['homeTeam', 'awayTeam'])
            ->whereBetween('played_at', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()])
            ->orderBy('played_at')
            ->get();

        if ($categoria !== 'todos') {
            $matches = $matches->filter(function (GameMatch $match) use ($categoria) {
                $candidate = (string) ($match->category ?: ($match->homeTeam->category ?? ''));
                return stripos($candidate, $categoria) !== false;
            })->values();
        }

        $days = $matches->groupBy(fn (GameMatch $m) => $m->played_at->toDateString());

        return [
            'month'         => $month,
            'days'          => $days,
            'totalMatches'  => $matches->count(),
            'categoria'     => $categoria,
            'categoryLabel' => $categoryLabel,
            'generatedAt'   => now(),
        ];
    }

    private function normalizeCategory(?string $value): string
    {
        $clean = strtolower(trim((string) $value));
        return $clean !== '' ? preg_replace('/[^a-z0-9_-]/', '', $clean) : 'todos';
    }

    private function categoryLabel(string $categoria): string
    {
        return self::CATEGORY_LABELS[$categoria] ?? ucfirst($categoria);
    }

    private function parseMonth(?string $value): Carbon
    {
        if ($value && preg_match('/^\d{4}-\d{2}$/', $value)) {
            try {
                return Carbon::createFromFormat('Y-m-d', $value . '-01')->startOfDay();
            } catch (\Throwable) {
            }
        }

        return today()->startOfMonth();
    }
}
