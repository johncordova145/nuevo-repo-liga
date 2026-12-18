<?php

namespace Tests\Feature;

use App\Models\GameMatch;
use App\Models\Player;
use App\Models\PlayerMatchStat;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    private function createUserWithRole(string $role): User
    {
        static $seq = 1;
        $user = User::create([
            'name'     => 'Test ' . ucfirst($role) . ' ' . $seq,
            'email'    => "{$role}{$seq}@ligaabancay.test",
            'password' => Hash::make('password123'),
        ]);
        $seq++;
        $user->role = $role;
        $user->save();

        return $user;
    }

    public function test_indicadores_requiere_rol_autorizado_y_muestra_kpis_filtrados(): void
    {
        $this->get(route('admin.dashboard.indicators'))->assertRedirect(route('login'));

        $regularUser = $this->createUserWithRole('user');
        $this->actingAs($regularUser)->get(route('admin.dashboard.indicators'))->assertForbidden();

        $teamA = Team::create(['name' => 'Titanes U19', 'code' => 'TU9', 'category' => 'u19', 'city' => 'Abancay']);
        $teamB = Team::create(['name' => 'Leones U19', 'code' => 'LU9', 'category' => 'u19', 'city' => 'Abancay']);

        $match = GameMatch::create([
            'home_team_id' => $teamA->id,
            'away_team_id' => $teamB->id,
            'played_at'    => now()->subDay(),
            'status'       => GameMatch::FINISHED,
            'home_score'   => 70,
            'away_score'   => 60,
        ]);

        $planillero = $this->createUserWithRole('planillero');
        $response = $this->actingAs($planillero)->get(route('admin.dashboard.indicators', ['categoria' => 'u19']));

        $response->assertOk();
        $response->assertSee('Indicadores Clave del Campeonato');
        $response->assertSee('100%');
        $response->assertSee('Titanes U19');
        $response->assertSee(route('admin.matches.stats.edit', $match), false);
    }

    public function test_estadisticas_calcula_lideres_individuales_y_balance_de_equipos(): void
    {
        $admin = $this->createUserWithRole('admin');
        $teamA = Team::create(['name' => 'Guerreros Hombres', 'code' => 'GH1', 'category' => 'hombres', 'city' => 'Abancay']);
        $teamB = Team::create(['name' => 'Andinos Hombres', 'code' => 'AH1', 'category' => 'hombres', 'city' => 'Abancay']);

        $player = Player::create([
            'team_id'       => $teamA->id,
            'first_name'    => 'Carlos',
            'last_name'     => 'Quispe',
            'jersey_number' => 7,
            'position'      => 'base',
            'height_cm'     => 182,
        ]);

        $match = GameMatch::create([
            'home_team_id' => $teamA->id,
            'away_team_id' => $teamB->id,
            'played_at'    => now()->subDay(),
            'status'       => GameMatch::FINISHED,
            'home_score'   => 84,
            'away_score'   => 72,
        ]);

        PlayerMatchStat::create([
            'game_match_id' => $match->id,
            'player_id'     => $player->id,
            'team_id'       => $teamA->id,
            'points'        => 28,
            'rebounds'      => 9,
            'assists'       => 6,
            'fouls'         => 2,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard.statistics', ['categoria' => 'hombres']));

        $response->assertOk();
        $response->assertSee('Estadísticas Deportivas Individuales y por Equipo');
        $response->assertSee('Carlos Quispe');
        $response->assertSee('28 pts');
        $response->assertSee('Guerreros Hombres');
    }

    public function test_metricas_calcula_promedios_consistencia_y_posiciones(): void
    {
        $admin = $this->createUserWithRole('admin');
        $teamA = Team::create(['name' => 'Ampay Club', 'code' => 'AC1', 'category' => 'femenino', 'city' => 'Abancay']);
        $teamB = Team::create(['name' => 'Micaela Club', 'code' => 'MC1', 'category' => 'femenino', 'city' => 'Abancay']);

        $p1 = Player::create([
            'team_id'       => $teamA->id,
            'first_name'    => 'Lucia',
            'last_name'     => 'Vega',
            'jersey_number' => 10,
            'position'      => 'alero',
            'height_cm'     => 174,
            'birthdate'     => '2004-05-10',
        ]);

        $p2 = Player::create([
            'team_id'       => $teamB->id,
            'first_name'    => 'Sofia',
            'last_name'     => 'Diaz',
            'jersey_number' => 12,
            'position'      => 'pivot',
        ]);

        $match = GameMatch::create([
            'home_team_id' => $teamA->id,
            'away_team_id' => $teamB->id,
            'played_at'    => '2026-11-18 19:00:00',
            'status'       => GameMatch::FINISHED,
            'home_score'   => 60,
            'away_score'   => 50,
        ]);

        PlayerMatchStat::create([
            'game_match_id' => $match->id,
            'player_id'     => $p1->id,
            'team_id'       => $teamA->id,
            'points'        => 60,
            'rebounds'      => 10,
            'assists'       => 5,
            'fouls'         => 5,
        ]);

        PlayerMatchStat::create([
            'game_match_id' => $match->id,
            'player_id'     => $p2->id,
            'team_id'       => $teamB->id,
            'points'        => 50,
            'rebounds'      => 8,
            'assists'       => 3,
            'fouls'         => 3,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard.metrics'));

        $response->assertOk();
        $response->assertSee('Métricas Operativas y de Calidad de Datos');
        $response->assertSee('110');
        $response->assertSee('100%');
        $response->assertSee('Alero');
        $response->assertSee('Pívot');
    }
}
