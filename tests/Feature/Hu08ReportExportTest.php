<?php

namespace Tests\Feature;

use App\Models\GameMatch;
use App\Models\Team;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Hu08ReportExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_views_display_print_and_pdf_export_links(): void
    {
        $standingsResponse = $this->get(route('standings.index', ['categoria' => 'u19']));
        $standingsResponse->assertOk();
        $standingsResponse->assertSee(route('standings.print', ['categoria' => 'u19']), false);
        $standingsResponse->assertSee(route('standings.pdf', ['categoria' => 'u19']), false);

        $calendarResponse = $this->get(route('calendar.public', ['mes' => '2026-11', 'categoria' => 'u19']));
        $calendarResponse->assertOk();
        $calendarResponse->assertSee(route('calendar.print', ['mes' => '2026-11', 'categoria' => 'u19']));
        $calendarResponse->assertSee(route('calendar.pdf', ['mes' => '2026-11', 'categoria' => 'u19']));
    }

    public function test_standings_printable_view_renders_teams_and_respects_category_filter(): void
    {
        $teamA = Team::create(['name' => 'Titanes U19', 'code' => 'TU1', 'category' => 'u19', 'city' => 'Abancay']);
        $teamB = Team::create(['name' => 'Leones U19', 'code' => 'LU1', 'category' => 'u19', 'city' => 'Abancay']);
        $teamOther = Team::create(['name' => 'Condores Mayores', 'code' => 'CM1', 'category' => 'mayores', 'city' => 'Abancay']);

        GameMatch::create([
            'home_team_id' => $teamA->id,
            'away_team_id' => $teamB->id,
            'played_at'    => now()->subDay(),
            'status'       => 'finished',
            'home_score'   => 82,
            'away_score'   => 70,
        ]);

        $response = $this->get(route('standings.print', ['categoria' => 'u19']));

        $response->assertOk();
        $response->assertSee('Tabla de Posiciones Oficial');
        $response->assertSeeInOrder(['Titanes U19', 'Leones U19']);
        $response->assertDontSee($teamOther->name);
    }

    public function test_standings_pdf_export_returns_valid_pdf_document(): void
    {
        $teamA = Team::create(['name' => 'Guerreros Abancay', 'code' => 'GA1', 'category' => 'mayores', 'city' => 'Abancay']);
        $teamB = Team::create(['name' => 'Andinos Apurimac', 'code' => 'AA1', 'category' => 'mayores', 'city' => 'Abancay']);

        GameMatch::create([
            'home_team_id' => $teamA->id,
            'away_team_id' => $teamB->id,
            'played_at'    => now()->subDay(),
            'status'       => 'finished',
            'home_score'   => 76,
            'away_score'   => 68,
        ]);

        $response = $this->get(route('standings.pdf', ['categoria' => 'mayores']));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringContainsString('attachment; filename="tabla-posiciones-mayores-', (string) $response->headers->get('Content-Disposition'));
        $this->assertStringStartsWith('%PDF-1.4', $response->getContent());
        $this->assertStringEndsWith('%%EOF', $response->getContent());
        $this->assertStringContainsString('Guerreros Abancay', $response->getContent());
    }

    public function test_calendar_printable_view_filters_by_month_and_category(): void
    {
        $teamA = Team::create(['name' => 'Halcones U14', 'code' => 'HU4', 'category' => 'u14', 'city' => 'Abancay']);
        $teamB = Team::create(['name' => 'Pumas U14', 'code' => 'PU4', 'category' => 'u14', 'city' => 'Abancay']);
        $teamC = Team::create(['name' => 'Aguilas Mayores', 'code' => 'AM1', 'category' => 'mayores', 'city' => 'Abancay']);

        GameMatch::create([
            'home_team_id' => $teamA->id,
            'away_team_id' => $teamB->id,
            'played_at'    => '2026-11-15 18:00:00',
            'status'       => 'scheduled',
        ]);

        GameMatch::create([
            'home_team_id' => $teamC->id,
            'away_team_id' => $teamB->id,
            'played_at'    => '2026-11-16 20:00:00',
            'status'       => 'scheduled',
        ]);

        GameMatch::create([
            'home_team_id' => $teamA->id,
            'away_team_id' => $teamB->id,
            'played_at'    => '2026-12-05 18:00:00',
            'status'       => 'scheduled',
        ]);

        $response = $this->get(route('calendar.print', ['mes' => '2026-11', 'categoria' => 'u14']));

        $response->assertOk();
        $response->assertSee('Halcones U14');
        $response->assertSee('Pumas U14');
        $response->assertDontSee('Aguilas Mayores');
        $response->assertSee('1 encuentro');
    }

    public function test_calendar_pdf_export_returns_valid_pdf_document(): void
    {
        $teamA = Team::create(['name' => 'Titanes Sur', 'code' => 'TS1', 'category' => 'mayores', 'city' => 'Abancay']);
        $teamB = Team::create(['name' => 'Club Ampay', 'code' => 'CA1', 'category' => 'mayores', 'city' => 'Abancay']);

        GameMatch::create([
            'home_team_id' => $teamA->id,
            'away_team_id' => $teamB->id,
            'played_at'    => '2026-11-20 19:30:00',
            'status'       => 'finished',
            'home_score'   => 90,
            'away_score'   => 85,
        ]);

        $response = $this->get(route('calendar.pdf', ['mes' => '2026-11', 'categoria' => 'todos']));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/pdf');
        $this->assertSame('attachment; filename="calendario-2026-11-todos.pdf"', $response->headers->get('Content-Disposition'));
        $this->assertStringStartsWith('%PDF-1.4', $response->getContent());
        $this->assertStringContainsString('Titanes Sur vs Club Ampay', $response->getContent());
    }

    public function test_empty_reports_render_without_errors(): void
    {
        $this->get(route('standings.print', ['categoria' => 'u14']))->assertOk();
        $this->get(route('standings.pdf', ['categoria' => 'u14']))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $this->get(route('calendar.print', ['mes' => '2026-01']))->assertOk();
        $this->get(route('calendar.pdf', ['mes' => '2026-01']))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
    }
}
