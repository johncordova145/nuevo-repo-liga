<?php







use App\Http\Controllers\Admin\UserController;use App\Http\Controllers\Admin\PlayoffController;use App\Http\Controllers\Admin\MatchStatsController;use App\Http\Controllers\Admin\TeamRosterController;use App\Http\Controllers\TeamPublicController;use App\Http\Controllers\PlayoffPublicController;use Illuminate\Support\Facades\Route;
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

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/partidos', [PublicController::class, 'matches'])->name('matches.public');
Route::get('/calendario', [PublicController::class, 'calendar'])->name('calendar.public');
Route::get('/ranking', [StandingController::class, 'index'])->name('ranking.public');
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




Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');

// [HU-02] Playoffs y Clasificación Macrorregional
Route::get('/playoffs', [\App\Http\Controllers\PlayoffPublicController::class, 'index'])->name('playoffs.public');



// [HU-03] Gestión de plantilla de jugadores (Roster) por equipo
Route::get('/equipos', [\App\Http\Controllers\TeamPublicController::class, 'index'])->name('teams.public.index');
Route::get('/equipos/{team}', [\App\Http\Controllers\TeamPublicController::class, 'show'])->name('teams.public.show');



// [HU-04] Registro de estadísticas individuales por partido

// Rutas administrativas protegidas por roles (HU-07 / HU-11 / HU-12)
Route::middleware(['auth', 'role:admin,planillero'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/indicadores', [\App\Http\Controllers\Admin\AnalyticsController::class, 'indicators'])->name('dashboard.indicators');
    Route::get('/estadisticas', [\App\Http\Controllers\Admin\AnalyticsController::class, 'statistics'])->name('dashboard.statistics');
    Route::get('/metricas', [\App\Http\Controllers\Admin\AnalyticsController::class, 'metrics'])->name('dashboard.metrics');

    // Jugadores e importación CSV [HU-10]
    Route::get('players/template', [PlayerController::class, 'downloadTemplate'])->name('players.template');
    Route::post('players/import', [PlayerController::class, 'importCsv'])->name('players.import');
    Route::resource('players', PlayerController::class);

    // Partidos [HU-01] y Estadísticas individuales por partido [HU-04]
    Route::resource('matches', MatchController::class);
    Route::get('matches/{match}/stats', [MatchStatsController::class, 'edit'])->name('matches.stats.edit');
    Route::put('matches/{match}/stats', [MatchStatsController::class, 'update'])->name('matches.stats.update');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Equipos y Plantillas / Roster [HU-03]
    Route::resource('teams', TeamController::class);
    Route::get('teams/{team}/roster', [TeamRosterController::class, 'index'])->name('teams.roster');
    Route::post('teams/{team}/roster', [TeamRosterController::class, 'store'])->name('teams.roster.store');
    Route::put('teams/{team}/roster/{player}', [TeamRosterController::class, 'update'])->name('teams.roster.update');
    Route::delete('teams/{team}/roster/{player}', [TeamRosterController::class, 'destroy'])->name('teams.roster.destroy');

    // Playoffs y Macrorregional [HU-02]
    Route::get('playoffs', [PlayoffController::class, 'index'])->name('playoffs.index');
    Route::post('playoffs/generate', [PlayoffController::class, 'generate'])->name('playoffs.generate');
    Route::put('playoffs/{playoffMatch}', [PlayoffController::class, 'update'])->name('playoffs.update');
    Route::delete('playoffs/reset', [PlayoffController::class, 'reset'])->name('playoffs.reset');

    // Noticias [HU-03]
    Route::resource('news', AdminNewsController::class);
    Route::get('dashboard-alt', [AdminNewsController::class, 'dashboard'])->name('dashboard.alt');

    // Gestión de Usuarios y Roles [HU-07]
    Route::get('usuarios', [UserController::class, 'index'])->name('users.index');
    Route::patch('usuarios/{user}/rol', [UserController::class, 'updateRole'])->name('users.updateRole');
});
