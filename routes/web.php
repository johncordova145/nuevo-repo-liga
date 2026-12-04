<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

use App\Http\Controllers\PublicController;
use App\Http\Controllers\StandingController;
use App\Http\Controllers\ReportExportController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\Admin\PlayerController;
use App\Http\Controllers\Admin\MatchController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LeaderController;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/partidos', [PublicController::class, 'matches'])->name('matches.public');
Route::get('/calendario', [PublicController::class, 'calendar'])->name('calendar.public');
Route::get('/ranking', [StandingController::class, 'index'])->name('ranking.public');
Route::get('/lideres', [LeaderController::class, 'index'])->name('leaders.public');
Route::get('/tabla-posiciones', [StandingController::class, 'index'])->name('standings.index');
Route::get('/noticias', [PublicController::class, 'index'])->name('news.index');
Route::get('/noticias/{slug}', [PublicController::class, 'show'])->name('news.show');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// [HU-08] Exportación PDF y Vista Imprimible de Posiciones y Calendario
Route::get('/tabla-posiciones/imprimir', [ReportExportController::class, 'standingsPrint'])->name('standings.print');
Route::get('/tabla-posiciones/pdf', [ReportExportController::class, 'standingsPdf'])->name('standings.pdf');
Route::get('/calendario/imprimir', [ReportExportController::class, 'calendarPrint'])->name('calendar.print');
Route::get('/calendario/pdf', [ReportExportController::class, 'calendarPdf'])->name('calendar.pdf');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('teams', TeamController::class);

    Route::get('players/template', [PlayerController::class, 'downloadTemplate'])->name('players.template');
    Route::post('players/import', [PlayerController::class, 'importCsv'])->name('players.import');
    Route::resource('players', PlayerController::class);

    Route::resource('matches', MatchController::class);
    Route::resource('news', AdminNewsController::class);

    Route::middleware(['auth'])->group(function () {
        Route::get('/dashboard-alt', [AdminNewsController::class, 'dashboard'])
            ->name('dashboard.alt')
            ->middleware('can:admin');
    });
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');

// [HU-02] Playoffs y Clasificación Macrorregional
Route::get('/playoffs', [\App\Http\Controllers\PlayoffPublicController::class, 'index'])->name('playoffs.public');
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/playoffs', [\App\Http\Controllers\Admin\PlayoffController::class, 'index'])->name('playoffs.index');
    Route::post('/playoffs/generate', [\App\Http\Controllers\Admin\PlayoffController::class, 'generate'])->name('playoffs.generate');
    Route::put('/playoffs/{playoffMatch}', [\App\Http\Controllers\Admin\PlayoffController::class, 'update'])->name('playoffs.update');
    Route::delete('/playoffs/reset', [\App\Http\Controllers\Admin\PlayoffController::class, 'reset'])->name('playoffs.reset');
});

// [HU-03] Gestión de plantilla de jugadores (Roster) por equipo
Route::get('/equipos', [\App\Http\Controllers\TeamPublicController::class, 'index'])->name('teams.public.index');
Route::get('/equipos/{team}', [\App\Http\Controllers\TeamPublicController::class, 'show'])->name('teams.public.show');
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/teams/{team}/roster', [\App\Http\Controllers\Admin\TeamRosterController::class, 'index'])->name('teams.roster');
    Route::post('/teams/{team}/roster', [\App\Http\Controllers\Admin\TeamRosterController::class, 'store'])->name('teams.roster.store');
    Route::put('/teams/{team}/roster/{player}', [\App\Http\Controllers\Admin\TeamRosterController::class, 'update'])->name('teams.roster.update');
    Route::delete('/teams/{team}/roster/{player}', [\App\Http\Controllers\Admin\TeamRosterController::class, 'destroy'])->name('teams.roster.destroy');
});

// [HU-04] Registro de estadísticas individuales por partido
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('matches/{match}/stats', [\App\Http\Controllers\Admin\MatchStatsController::class, 'edit'])
        ->name('matches.stats.edit');
    Route::put('matches/{match}/stats', [\App\Http\Controllers\Admin\MatchStatsController::class, 'update'])
        ->name('matches.stats.update');
});
