<?php

namespace App\Http\Controllers;

use App\Models\GameMatch;
use App\Models\News;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function index(\Illuminate\Http\Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $news = \App\Models\News::published()
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%");
                });
            })
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('public.news.index', compact('news', 'search'));
    }

    public function show(string $slug): View
    {
        $article = \App\Models\News::published()
            ->with('author')
            ->where('slug', $slug)
            ->firstOrFail();

        $related = \App\Models\News::published()
            ->where('id', '!=', $article->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('public.news.show', compact('article', 'related'));
    }
    public function home(): View
    {
        $news = News::whereNotNull('published_at')->latest('published_at')->paginate(6);

        
        $matches = GameMatch::with(['homeTeam', 'awayTeam'])->onDate(today())->orderBy('played_at')->get();
        $matchesTitle = 'Partidos de hoy';

        if ($matches->isEmpty()) {
            $matches = GameMatch::with(['homeTeam', 'awayTeam'])
                ->scheduled()->where('played_at', '>=', now())
                ->orderBy('played_at')->take(4)->get();
            $matchesTitle = 'Próximos partidos';
        }

     
        $finished = GameMatch::finished()->get();
        $tables = [];
        foreach (Team::CATEGORIES as $key => $label) {
            $tables[$label] = Team::standings($key, null, $finished)->take(5);
        }

        return view('public.home', compact('news', 'matches', 'matchesTitle', 'tables'));
    }

    public function matches(Request $request): View
    {
        $selected = $this->parseDate($request->query('fecha'));

        $matches = GameMatch::with(['homeTeam', 'awayTeam'])
            ->onDate($selected)
            ->orderBy('played_at')
            ->get();

        
        $groups = $matches->groupBy(fn ($m) => $m->homeTeam->category);

    
        $days = collect(range(-3, 6))->map(fn ($offset) => $selected->copy()->addDays($offset));

        return view('public.matches', [
            'selected' => $selected,
            'days' => $days,
            'prev' => $selected->copy()->subDays(7)->toDateString(),
            'next' => $selected->copy()->addDays(7)->toDateString(),
            'groups' => $groups,
            'liveCount' => $matches->where('status', GameMatch::LIVE)->count(),
        ]);
    }

    public function matchShow(GameMatch $game): View
    {
        $game->load([
            'homeTeam.players' => fn ($q) => $q->orderBy('jersey_number'),
            'awayTeam.players' => fn ($q) => $q->orderBy('jersey_number'),
        ]);

        return view('public.match-show', ['match' => $game]);
    }

    public function ranking(Request $request): View
    {
        $finished = GameMatch::finished()->get();
        $panels = [];

        foreach (Team::CATEGORIES as $key => $label) {
            $overall = Team::standings($key, null, $finished);

            $zones = Team::where('category', $key)->whereNotNull('zone')
                ->distinct()->orderBy('zone')->pluck('zone')
                ->mapWithKeys(fn ($zone) => [$zone => Team::standings($key, $zone, $finished)]);

            $panels[$key] = [
                'label' => $label,
                'overall' => $overall,
                'zones' => $zones,
                'attack' => Team::leadersBy($overall, 'pf', true),
                'defense' => Team::leadersBy($overall, 'pa', false),
            ];
        }

        $active = array_key_exists((string) $request->query('categoria'), $panels)
            ? $request->query('categoria')
            : array_key_first($panels);

        return view('public.ranking', compact('panels', 'active'));
    }

   public function calendar(Request $request): View
    {
        $month = $this->parseMonth($request->query('mes'));

        $query = GameMatch::with(['homeTeam', 'awayTeam'])
            ->whereBetween('played_at', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()])
            ->orderBy('played_at');

        if ($request->filled('team_id')) {
            $teamId = $request->query('team_id');
            $query->where(function ($q) use ($teamId) {
                $q->where('home_team_id', $teamId)
                  ->orWhere('away_team_id', $teamId);
            });
        }

        if ($request->filled('categoria')) {
            $category = $request->query('categoria');
            $query->whereHas('homeTeam', fn ($q) => $q->where('category', $category));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        if ($request->filled('stage')) {
            $query->where('stage', $request->query('stage'));
        }

        $matches = $query->get();
        $days = $matches->groupBy(fn ($m) => $m->played_at->toDateString());

        $teams = Team::orderBy('name')->get();
        $categories = Team::CATEGORIES;
        $statuses = GameMatch::STATUSES;
        $stages = GameMatch::whereNotNull('stage')->distinct()->orderBy('stage')->pluck('stage');

        return view('public.calendar', [
            'month' => $month,
            'prev' => $month->copy()->subMonth()->format('Y-m'),
            'next' => $month->copy()->addMonth()->format('Y-m'),
            'days' => $days,
            'matches' => $matches,
            'teams' => $teams,
            'categories' => $categories,
            'statuses' => $statuses,
            'stages' => $stages,
        ]);
    }

    public function newsShow(News $news): View
    {
        abort_unless($news->isPublished(), 404); 

        $others = News::published()->whereKeyNot($news->id)->latest('published_at')->take(3)->get();

        return view('public.news-show', compact('news', 'others'));
    }

   
    private function parseDate(?string $value): Carbon
    {
        if ($value && preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            try {
                return Carbon::createFromFormat('Y-m-d', $value)->startOfDay();
            } catch (\Throwable) {
     
            }
        }

        return today();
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
