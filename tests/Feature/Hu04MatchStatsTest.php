<?php

namespace Tests\Feature;

use App\Models\GameMatch;
use App\Models\Player;
use App\Models\PlayerMatchStat;
use App\Models\Team;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Hu04MatchStatsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $user = \App\Models\User::firstOrCreate(
            ['email' => 'admin.stats@liga.test'],
            [
                'name' => 'Admin Stats',
                'password' => bcrypt('Admin1234!'),
                'role' => 'admin',
            ]
        );

        $this->actingAs($user);
    }

    private function createTeamsAndPlayers(): array
    {
        $home = Team::create([
            'name' => 'Club Abancay',
            'code' => 'ABA',
            'category' => 'varones',
            'zone' => 'A',
            'city' => 'Abancay',
            'coach' => 'DT Local',
        ]);

        $away = Team::create([
            'name' => 'Deportivo Apurímac',
            'code' => 'APU',
            'category' => 'varones',
            'zone' => 'A',
            'city' => 'Abancay',
            'coach' => 'DT Visitante',
        ]);

        $homePlayer1 = Player::create([
            'team_id' => $home->id,
            'first_name' => 'Carlos',
            'last_name' => 'Ramos',
            'jersey_number' => 7,
            'position' => 'base',
        ]);

        $homePlayer2 = Player::create([
            'team_id' => $home->id,
            'first_name' => 'Luis',
            'last_name' => 'Quispe',
            'jersey_number' => 11,
            'position' => 'pivot',
        ]);

        $awayPlayer1 = Player::create([
            'team_id' => $away->id,
            'first_name' => 'Jorge',
            'last_name' => 'Paredes',
            'jersey_number' => 4,
            'position' => 'alero',
        ]);

        return [$home, $away, $homePlayer1, $homePlayer2, $awayPlayer1];
    }

    public function test_solo_permite_cargar_estadisticas_en_partidos_finalizados(): void
    {
        [$home, $away, $homePlayer1] = $this->createTeamsAndPlayers();

        foreach ([GameMatch::SCHEDULED, GameMatch::LIVE] as $status) {
            $match = GameMatch::create([
                'home_team_id' => $home->id,
                'away_team_id' => $away->id,
                'played_at' => now(),
                'status' => $status,
                'home_score' => $status === GameMatch::LIVE ? 20 : null,
                'away_score' => $status === GameMatch::LIVE ? 18 : null,
            ]);

            $this->get(route('admin.matches.stats.edit', $match))
                ->assertRedirect(route('admin.matches.index'))
                ->assertSessionHas('error');

            $this->put(route('admin.matches.stats.update', $match), [
                'stats' => [
                    $homePlayer1->id => [
                        'points' => 10,
                        'rebounds' => 4,
                        'assists' => 2,
                        'fouls' => 1,
                    ],
                ],
            ])
                ->assertRedirect(route('admin.matches.index'))
                ->assertSessionHas('error');

            $this->assertDatabaseCount('player_match_stats', 0);
        }
    }

    public function test_valida_enteros_mayores_o_iguales_a_cero_y_maximo_5_faltas(): void
    {
        [$home, $away, $homePlayer1] = $this->createTeamsAndPlayers();

        $match = GameMatch::create([
            'home_team_id' => $home->id,
            'away_team_id' => $away->id,
            'played_at' => now()->subDay(),
            'status' => GameMatch::FINISHED,
            'home_score' => 50,
            'away_score' => 45,
        ]);

        $this->from(route('admin.matches.stats.edit', $match))
            ->put(route('admin.matches.stats.update', $match), [
                'stats' => [
                    $homePlayer1->id => [
                        'points' => -5,
                        'rebounds' => -1,
                        'assists' => '2.5',
                        'fouls' => 6,
                    ],
                ],
            ])
            ->assertSessionHasErrors([
                "stats.{$homePlayer1->id}.points",
                "stats.{$homePlayer1->id}.rebounds",
                "stats.{$homePlayer1->id}.assists",
                "stats.{$homePlayer1->id}.fouls",
            ]);

        $this->assertDatabaseCount('player_match_stats', 0);

        $this->put(route('admin.matches.stats.update', $match), [
            'stats' => [
                $homePlayer1->id => [
                    'points' => 0,
                    'rebounds' => 0,
                    'assists' => 0,
                    'fouls' => 5,
                ],
            ],
        ])->assertRedirect(route('admin.matches.stats.edit', $match));

        $this->assertDatabaseHas('player_match_stats', [
            'game_match_id' => $match->id,
            'player_id' => $homePlayer1->id,
            'points' => 0,
            'fouls' => 5,
        ]);
    }

    public function test_muestra_advertencia_visual_si_suma_puntos_difiere_del_marcador_final(): void
    {
        [$home, $away, $homePlayer1, $homePlayer2, $awayPlayer1] = $this->createTeamsAndPlayers();

        $match = GameMatch::create([
            'home_team_id' => $home->id,
            'away_team_id' => $away->id,
            'played_at' => now()->subDay(),
            'status' => GameMatch::FINISHED,
            'home_score' => 40,
            'away_score' => 25,
        ]);

        $response = $this->followingRedirects()->put(route('admin.matches.stats.update', $match), [
            'stats' => [
                $homePlayer1->id => ['points' => 15, 'rebounds' => 5, 'assists' => 3, 'fouls' => 2],
                $homePlayer2->id => ['points' => 10, 'rebounds' => 8, 'assists' => 1, 'fouls' => 3],
                $awayPlayer1->id => ['points' => 25, 'rebounds' => 6, 'assists' => 4, 'fouls' => 1],
            ],
        ]);

        $response->assertOk();
        $response->assertSee('difiere del marcador final', false);
        $response->assertSee('Club Abancay', false);
        $response->assertSee('coincide con el marcador final (25)', false);
    }

    public function test_permite_editar_planilla_guardada_sin_duplicar_registros(): void
    {
        [$home, $away, $homePlayer1, $homePlayer2] = $this->createTeamsAndPlayers();

        $match = GameMatch::create([
            'home_team_id' => $home->id,
            'away_team_id' => $away->id,
            'played_at' => now()->subDay(),
            'status' => GameMatch::FINISHED,
            'home_score' => 30,
            'away_score' => 20,
        ]);

        $this->put(route('admin.matches.stats.update', $match), [
            'stats' => [
                $homePlayer1->id => ['points' => 12, 'rebounds' => 4, 'assists' => 2, 'fouls' => 1],
                $homePlayer2->id => ['points' => 18, 'rebounds' => 9, 'assists' => 0, 'fouls' => 2],
            ],
        ])->assertRedirect(route('admin.matches.stats.edit', $match));

        $this->assertDatabaseCount('player_match_stats', 2);

        $this->put(route('admin.matches.stats.update', $match), [
            'stats' => [
                $homePlayer1->id => ['points' => 16, 'rebounds' => 6, 'assists' => 5, 'fouls' => 3],
                $homePlayer2->id => ['points' => 14, 'rebounds' => 10, 'assists' => 1, 'fouls' => 4],
            ],
        ])->assertRedirect(route('admin.matches.stats.edit', $match));

        $this->assertDatabaseCount('player_match_stats', 2);
        $this->assertDatabaseHas('player_match_stats', [
            'game_match_id' => $match->id,
            'player_id' => $homePlayer1->id,
            'points' => 16,
            'rebounds' => 6,
            'assists' => 5,
            'fouls' => 3,
        ]);

        $this->expectException(QueryException::class);
        PlayerMatchStat::create([
            'game_match_id' => $match->id,
            'player_id' => $homePlayer1->id,
            'team_id' => $home->id,
            'points' => 1,
            'rebounds' => 0,
            'assists' => 0,
            'fouls' => 0,
        ]);
    }
}
