<?php

namespace Tests\Feature;

use App\Models\GameMatch;
use App\Models\Team;
use App\Models\User;
use App\Services\StandingsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class MatchResultStandingsTest extends TestCase
{
    use RefreshDatabase;

    private function createAdminUser(): User
    {
        $attributes = [
            'name' => 'Admin Liga',
            'email' => 'admin_' . uniqid() . '@liga.test',
            'password' => bcrypt('password'),
        ];

        if (Schema::hasColumn('users', 'role')) {
            $attributes['role'] = 'admin';
        }

        if (Schema::hasColumn('users', 'is_admin')) {
            $attributes['is_admin'] = true;
        }

        $user = new User();
        $user->forceFill($attributes);
        $user->save();

        return $user;
    }

    public function test_registrar_resultado_actualiza_marcador_y_recalcula_tabla_fiba(): void
    {
        $admin = $this->createAdminUser();

        $halcones = Team::create([
            'name' => 'Halcones Abancay',
            'code' => 'HAL',
            'category' => 'mayores',
            'zone' => 'Apurímac',
            'city' => 'Abancay',
        ]);

        $toros = Team::create([
            'name' => 'Toros Andahuaylas',
            'code' => 'TOR',
            'category' => 'mayores',
            'zone' => 'Apurímac',
            'city' => 'Andahuaylas',
        ]);

        $match = GameMatch::create([
            'home_team_id' => $halcones->id,
            'away_team_id' => $toros->id,
            'played_at' => now(),
            'stage' => 'Fecha 1',
            'venue' => 'Coliseo Cerrado',
            'status' => GameMatch::SCHEDULED,
        ]);

        $response = $this->actingAs($admin)->put(route('admin.matches.update', $match), [
            'home_team_id' => $halcones->id,
            'away_team_id' => $toros->id,
            'played_at' => $match->played_at->format('Y-m-d H:i:s'),
            'stage' => 'Fecha 1',
            'venue' => 'Coliseo Cerrado',
            'status' => GameMatch::FINISHED,
            'home_score' => 78,
            'away_score' => 72,
            'notes' => 'Definido en el último cuarto',
        ]);

        $response->assertRedirect(route('admin.matches.index'));

        $this->assertDatabaseHas('game_matches', [
            'id' => $match->id,
            'status' => GameMatch::FINISHED,
            'home_score' => 78,
            'away_score' => 72,
            'notes' => 'Definido en el último cuarto',
        ]);

        $standings = app(StandingsService::class)->calculate('mayores');

        $this->assertEquals('Halcones Abancay', $standings[0]->equipo);
        $this->assertEquals(2, $standings[0]->puntos);
        $this->assertEquals(6, $standings[0]->dif);

        $this->assertEquals('Toros Andahuaylas', $standings[1]->equipo);
        $this->assertEquals(1, $standings[1]->puntos);
        $this->assertEquals(-6, $standings[1]->dif);

        $this->get(route('standings.index', ['categoria' => 'mayores']))
            ->assertOk()
            ->assertSee('Halcones Abancay')
            ->assertSee('Toros Andahuaylas');
    }

    public function test_no_permite_registrar_partido_finalizado_en_empate(): void
    {
        $admin = $this->createAdminUser();

        $teamA = Team::create([
            'name' => 'Club Alpha',
            'code' => 'ALP',
            'category' => 'mayores',
            'city' => 'Abancay',
        ]);

        $teamB = Team::create([
            'name' => 'Club Beta',
            'code' => 'BET',
            'category' => 'mayores',
            'city' => 'Abancay',
        ]);

        $match = GameMatch::create([
            'home_team_id' => $teamA->id,
            'away_team_id' => $teamB->id,
            'played_at' => now(),
            'status' => GameMatch::SCHEDULED,
        ]);

        $response = $this->actingAs($admin)->put(route('admin.matches.update', $match), [
            'home_team_id' => $teamA->id,
            'away_team_id' => $teamB->id,
            'played_at' => $match->played_at->format('Y-m-d H:i:s'),
            'status' => GameMatch::FINISHED,
            'home_score' => 65,
            'away_score' => 65,
        ]);

        $response->assertSessionHasErrors('away_score');
    }
}
