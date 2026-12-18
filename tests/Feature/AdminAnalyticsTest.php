<?php

namespace Tests\Feature;

use App\Models\GameMatch;
use App\Models\Player;
use App\Models\PlayerMatchStat;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    private function createUserWithRole(string $role): User
    {
        $user = User::factory()->create();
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
}
