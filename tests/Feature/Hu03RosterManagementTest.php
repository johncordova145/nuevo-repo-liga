<?php

namespace Tests\Feature;

use App\Models\Player;
use App\Models\Team;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Hu03RosterManagementTest extends TestCase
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


    private function createTeam(string $name, string $code): Team
    {
        return Team::create([
            'name'     => $name,
            'code'     => $code,
            'category' => 'hombres',
            'city'     => 'Abancay',
        ]);
    }

    public function test_valida_campos_obligatorios_rango_dorsal_y_posicion_fiba(): void
    {
        $team = $this->createTeam('Club Abancay', 'ABA');

        $this->post(route('admin.teams.roster.store', $team), [
            'full_name'     => '',
            'jersey_number' => 105,
            'position'      => 'delantero',
        ])->assertSessionHasErrors(['full_name', 'jersey_number', 'position']);

        $this->post(route('admin.teams.roster.store', $team), [
            'full_name'     => 'Diego Morales',
            'jersey_number' => 0,
            'position'      => 'base',
            'height_cm'     => 185,
        ])->assertRedirect(route('admin.teams.roster', $team));

        $this->assertDatabaseHas('players', [
            'team_id'       => $team->id,
            'first_name'    => 'Diego',
            'last_name'     => 'Morales',
            'jersey_number' => 0,
            'position'      => 'base',
            'height_cm'     => 185,
        ]);
    }

    public function test_impide_duplicar_dorsal_en_el_mismo_equipo_backend_y_bd(): void
    {
        $teamA = $this->createTeam('Andinos BC', 'AND');
        $teamB = $this->createTeam('Apurimac BC', 'APU');

        $teamA->players()->create([
            'first_name'    => 'Carlos',
            'last_name'     => 'Ramos',
            'jersey_number' => 7,
            'position'      => 'escolta',
        ]);

        // Mismo equipo y mismo dorsal -> rechazado por backend
        $this->post(route('admin.teams.roster.store', $teamA), [
            'full_name'     => 'Luis Quispe',
            'jersey_number' => 7,
            'position'      => 'alero',
        ])->assertSessionHasErrors(['jersey_number']);

        // Distinto equipo con el mismo dorsal -> permitido
        $this->post(route('admin.teams.roster.store', $teamB), [
            'full_name'     => 'Luis Quispe',
            'jersey_number' => 7,
            'position'      => 'alero',
        ])->assertSessionHasNoErrors();

        // Índice único en base de datos
        $this->expectException(QueryException::class);
        Player::create([
            'team_id'       => $teamA->id,
            'first_name'    => 'Duplicado',
            'last_name'     => 'Directo',
            'jersey_number' => 7,
            'position'      => 'pivot',
        ]);
    }

    public function test_edita_y_elimina_jugador_sin_errores(): void
    {
        $team = $this->createTeam('Titanes', 'TIT');
        $player = $team->players()->create([
            'first_name'    => 'Renzo',
            'last_name'     => 'Paredes',
            'jersey_number' => 15,
            'position'      => 'ala_pivot',
            'height_cm'     => 194,
        ]);

        $this->put(route('admin.teams.roster.update', [$team, $player]), [
            'full_name'     => 'Renzo Paredes Silva',
            'jersey_number' => 15,
            'position'      => 'pivot',
            'height_cm'     => 196,
        ])->assertRedirect(route('admin.teams.roster', $team));

        $this->assertDatabaseHas('players', [
            'id'            => $player->id,
            'first_name'    => 'Renzo',
            'last_name'     => 'Paredes Silva',
            'jersey_number' => 15,
            'position'      => 'pivot',
            'height_cm'     => 196,
        ]);

        $this->delete(route('admin.teams.roster.destroy', [$team, $player]))
            ->assertRedirect(route('admin.teams.roster', $team));

        $this->assertDatabaseMissing('players', ['id' => $player->id]);
    }

    public function test_vista_publica_muestra_plantilla_ordenada_por_dorsal(): void
    {
        $team = $this->createTeam('Halcones', 'HAL');

        $team->players()->create(['first_name' => 'Pedro', 'last_name' => 'Pivot', 'jersey_number' => 34, 'position' => 'pivot']);
        $team->players()->create(['first_name' => 'Mateo', 'last_name' => 'Base', 'jersey_number' => 2, 'position' => 'base']);
        $team->players()->create(['first_name' => 'Lucas', 'last_name' => 'Alero', 'jersey_number' => 11, 'position' => 'alero']);

        $this->get(route('teams.public.show', $team))
            ->assertOk()
            ->assertSeeInOrder(['#2', 'Mateo Base', '#11', 'Lucas Alero', '#34', 'Pedro Pivot']);
    }
}
