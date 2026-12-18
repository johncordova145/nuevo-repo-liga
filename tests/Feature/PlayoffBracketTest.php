<?php

namespace Tests\Feature;

use App\Models\PlayoffMatch;
use App\Models\Team;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlayoffBracketTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $admin = \App\Models\User::firstOrCreate(
            ['email' => 'admin.test@liga.pe'],
            ['name' => 'Admin Test', 'password' => bcrypt('password'), 'role' => 'admin']
        );
        $this->actingAs($admin);
    }


    public function test_generates_playoff_bracket_and_advances_winners_to_macrorregional_final(): void
    {
        $teams = collect([
            Team::create(['name' => 'Regatas Lima', 'category' => 'Mayores']),
            Team::create(['name' => 'Real Club Lima', 'category' => 'Mayores']),
            Team::create(['name' => 'Leones de Andahuaylas', 'category' => 'Mayores']),
            Team::create(['name' => 'Águilas Doradas Abancay', 'category' => 'Mayores']),
        ]);

        $this->post(route('admin.playoffs.generate'))->assertRedirect(route('admin.playoffs.index'));

        $this->assertDatabaseCount('playoff_matches', 4);

        $sf1 = PlayoffMatch::where('round', 'semifinal')->where('bracket_position', 1)->firstOrFail();
        $sf2 = PlayoffMatch::where('round', 'semifinal')->where('bracket_position', 2)->firstOrFail();

        // Rechaza empate en Playoffs FIBA
        $this->put(route('admin.playoffs.update', $sf1), [
            'home_score' => 70,
            'away_score' => 70,
        ])->assertSessionHas('error');

        // Semifinal 1: gana equipo local
        $this->put(route('admin.playoffs.update', $sf1), [
            'home_score' => 84,
            'away_score' => 76,
            'notes'      => 'Sin prórroga',
        ])->assertSessionHas('success');

        // Semifinal 2: gana equipo visitante
        $this->put(route('admin.playoffs.update', $sf2), [
            'home_score' => 68,
            'away_score' => 75,
        ])->assertSessionHas('success');

        $final = PlayoffMatch::where('round', 'final')->firstOrFail();
        $this->assertEquals($sf1->home_team_id, $final->home_team_id);
        $this->assertEquals($sf2->away_team_id, $final->away_team_id);

        // Registrar Gran Final y definir campeón Macrorregional
        $this->put(route('admin.playoffs.update', $final), [
            'home_score' => 91,
            'away_score' => 88,
        ])->assertSessionHas('success');

        $this->get(route('playoffs.public'))
            ->assertOk()
            ->assertSee($sf1->homeTeam->name);
    }
}
