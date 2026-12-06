<?php

namespace Tests\Feature;

use App\Models\Player;
use App\Models\Team;
use Database\Seeders\TeamSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class PlayerCsvImportTest extends TestCase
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


    public function test_admin_can_download_players_csv_template(): void
    {
        $response = $this->get(route('admin.players.template'));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');

        $content = $response->streamedContent();
        $this->assertStringContainsString('first_name,last_name,jersey_number,position,height_cm,birthdate', $content);
    }

    public function test_admin_can_import_valid_players_from_csv(): void
    {
        $this->seed(TeamSeeder::class);
        $team = Team::firstOrFail();

        $csvContent = implode("\n", [
            'first_name,last_name,jersey_number,position,height_cm,birthdate',
            'José,Pérez,7,base,178,2003-04-12',
            'Luis,Quispe,12,ala_pivot,194,2001-09-20',
        ]);

        $file = UploadedFile::fake()->createWithContent('plantilla.csv', $csvContent);

        $response = $this->post(route('admin.players.import'), [
            'team_id'  => $team->id,
            'csv_file' => $file,
        ]);

        $response->assertRedirect(route('admin.players.index', ['equipo' => $team->id]));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('players', [
            'team_id'       => $team->id,
            'first_name'    => 'José',
            'last_name'     => 'Pérez',
            'jersey_number' => 7,
            'position'      => 'base',
            'height_cm'     => 178,
        ]);

        $this->assertDatabaseHas('players', [
            'team_id'       => $team->id,
            'first_name'    => 'Luis',
            'last_name'     => 'Quispe',
            'jersey_number' => 12,
            'position'      => 'ala_pivot',
            'height_cm'     => 194,
        ]);
    }

    public function test_admin_can_import_semicolon_delimited_csv(): void
    {
        $this->seed(TeamSeeder::class);
        $team = Team::firstOrFail();

        $csvContent = implode("\n", [
            'first_name;last_name;jersey_number;position;height_cm;birthdate',
            'Pedro;Huamán;9;Escolta;183;15/01/2002',
        ]);

        $file = UploadedFile::fake()->createWithContent('plantilla_excel.csv', $csvContent);

        $response = $this->post(route('admin.players.import'), [
            'team_id'  => $team->id,
            'csv_file' => $file,
        ]);

        $response->assertRedirect(route('admin.players.index', ['equipo' => $team->id]));
        $this->assertDatabaseHas('players', [
            'team_id'       => $team->id,
            'first_name'    => 'Pedro',
            'jersey_number' => 9,
            'position'      => 'escolta',
        ]);
    }

    public function test_import_rejects_duplicate_jersey_number_atomically(): void
    {
        $this->seed(TeamSeeder::class);
        $team = Team::firstOrFail();

        Player::create([
            'team_id'       => $team->id,
            'first_name'    => 'Jugador',
            'last_name'     => 'Existente',
            'jersey_number' => 10,
            'position'      => 'base',
        ]);

        $csvContent = implode("\n", [
            'first_name,last_name,jersey_number,position,height_cm,birthdate',
            'Nuevo,Valido,5,alero,188,2002-06-10',
            'Nuevo,Duplicado,10,pivot,198,2000-02-18',
        ]);

        $file = UploadedFile::fake()->createWithContent('duplicados.csv', $csvContent);

        $response = $this->post(route('admin.players.import'), [
            'team_id'  => $team->id,
            'csv_file' => $file,
        ]);

        $response->assertSessionHasErrors('csv_file');
        $this->assertDatabaseMissing('players', [
            'team_id'       => $team->id,
            'jersey_number' => 5,
        ]);
    }

    public function test_import_rejects_invalid_position(): void
    {
        $this->seed(TeamSeeder::class);
        $team = Team::firstOrFail();

        $csvContent = implode("\n", [
            'first_name,last_name,jersey_number,position,height_cm,birthdate',
            'Marco,Rojas,22,arquero,180,2002-08-08',
        ]);

        $file = UploadedFile::fake()->createWithContent('posicion_invalida.csv', $csvContent);

        $response = $this->post(route('admin.players.import'), [
            'team_id'  => $team->id,
            'csv_file' => $file,
        ]);

        $response->assertSessionHasErrors('csv_file');
        $this->assertDatabaseCount('players', 0);
    }
}
