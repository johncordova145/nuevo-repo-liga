<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePlayerRequest;
use App\Http\Requests\UpdatePlayerRequest;
use App\Models\Player;
use App\Models\Team;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PlayerController extends Controller
{
    public function index(Request $request): View
    {
        $teamId = $request->integer('equipo') ?: null;

        $players = Player::with('team')
            ->when($teamId, fn ($q) => $q->where('team_id', $teamId))
            ->orderBy('team_id')
            ->orderBy('jersey_number')
            ->paginate(15)
            ->withQueryString();

        $teams = Team::orderBy('name')->get();

        return view('admin.players.index', compact('players', 'teams', 'teamId'));
    }

    public function create(Request $request): View
    {
        return view('admin.players.create', [
            'player' => new Player(['team_id' => $request->integer('equipo') ?: null]),
            'teams' => Team::orderBy('name')->get(),
        ]);
    }

    public function store(StorePlayerRequest $request): RedirectResponse
    {
        $data = $request->validated();

        Player::create([
            'first_name'    => $data['first_name'],
            'last_name'     => $data['last_name'],
            'team_id'       => $data['team_id'],
            'jersey_number' => $data['jersey_number'],
            'position'      => $data['position'],
            'birthdate'     => $data['birthdate'] ?? null,
            'height_cm'     => $data['height_cm'] ?? null,
        ]);

        return redirect()->route('admin.players.index')->with('success', '¡Jugador registrado con éxito!');
    }

    public function edit(Player $player): View
    {
        return view('admin.players.edit', [
            'player' => $player,
            'teams' => Team::orderBy('name')->get(),
        ]);
    }

    public function update(UpdatePlayerRequest $request, Player $player): RedirectResponse
    {
        $player->update($request->validated());

        return redirect()->route('admin.players.index', ['equipo' => $player->team_id])
            ->with('success', 'Jugador actualizado.');
    }

    public function destroy(Player $player): RedirectResponse
    {
        $teamId = $player->team_id;
        $player->delete();

        return redirect()->route('admin.players.index', ['equipo' => $teamId])
            ->with('success', 'Jugador eliminado.');
    }

    public function downloadTemplate(): StreamedResponse
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="plantilla_jugadores.csv"',
        ];

        return response()->stream(function () {
            $handle = fopen('php://output', 'w');
            // BOM UTF-8 para compatibilidad directa con Excel
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, ['first_name', 'last_name', 'jersey_number', 'position', 'height_cm', 'birthdate']);
            fputcsv($handle, ['Carlos', 'Quispe', '4', 'base', '178', '2002-05-14']);
            fputcsv($handle, ['Diego', 'Huaman', '15', 'pivot', '196', '2001-11-20']);

            fclose($handle);
        }, 200, $headers);
    }

    public function importCsv(Request $request): RedirectResponse
    {
        $request->validate([
            'team_id'  => ['required', 'exists:teams,id'],
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ], [
            'team_id.required'  => 'Debes seleccionar el equipo destino.',
            'team_id.exists'    => 'El equipo seleccionado no es válido.',
            'csv_file.required' => 'Debes seleccionar un archivo CSV.',
            'csv_file.mimes'    => 'El archivo debe tener formato .csv.',
        ]);

        $teamId = (int) $request->input('team_id');
        $path = $request->file('csv_file')->getRealPath();
        $rawLines = file($path, FILE_IGNORE_NEW_LINES);

        if (!$rawLines || count($rawLines) < 2) {
            return back()->withErrors(['csv_file' => 'El archivo CSV está vacío o no contiene filas de jugadores.'])->withInput();
        }

        // Eliminar BOM UTF-8 si existe y detectar delimitador (, o ;)
        $rawLines[0] = preg_replace('/^\xEF\xBB\xBF/', '', $rawLines[0]);
        $delimiter = substr_count($rawLines[0], ';') > substr_count($rawLines[0], ',') ? ';' : ',';

        $headerRow = array_map(fn ($h) => strtolower(trim((string) $h)), str_getcsv($rawLines[0], $delimiter));
        $requiredColumns = ['first_name', 'last_name', 'jersey_number', 'position'];
        $missingColumns = array_diff($requiredColumns, $headerRow);

        if (!empty($missingColumns)) {
            return back()->withErrors([
                'csv_file' => 'Faltan columnas obligatorias en el encabezado: ' . implode(', ', $missingColumns) . '.',
            ])->withInput();
        }

        $existingJerseys = Player::where('team_id', $teamId)
            ->pluck('jersey_number')
            ->map(fn ($n) => (int) $n)
            ->all();

        $seenJerseysInCsv = [];
        $rowsToInsert = [];
        $rowErrors = [];
        $validPositions = array_keys(Player::POSITIONS);

        for ($i = 1; $i < count($rawLines); $i++) {
            $lineNumber = $i + 1;
            $line = trim($rawLines[$i]);

            if ($line === '') {
                continue;
            }

            $cells = str_getcsv($rawLines[$i], $delimiter);
            $mapped = [];

            foreach ($headerRow as $idx => $colName) {
                if ($colName !== '') {
                    $mapped[$colName] = isset($cells[$idx]) ? trim((string) $cells[$idx]) : null;
                }
            }

            $rawBirthdate = ($mapped['birthdate'] ?? '') !== '' ? $mapped['birthdate'] : null;
            if ($rawBirthdate && preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $rawBirthdate)) {
                try {
                    $rawBirthdate = Carbon::createFromFormat('d/m/Y', $rawBirthdate)->format('Y-m-d');
                } catch (\Throwable) {
                    // Dejar que el validador reporte fecha inválida
                }
            }

            $normalizedPosition = $this->normalizePosition((string) ($mapped['position'] ?? ''));

            $payload = [
                'first_name'    => $mapped['first_name'] ?? '',
                'last_name'     => $mapped['last_name'] ?? '',
                'jersey_number' => ($mapped['jersey_number'] ?? '') !== '' ? $mapped['jersey_number'] : null,
                'position'      => $normalizedPosition,
                'height_cm'     => ($mapped['height_cm'] ?? '') !== '' ? $mapped['height_cm'] : null,
                'birthdate'     => $rawBirthdate,
            ];

            $validator = Validator::make($payload, [
                'first_name'    => ['required', 'string', 'max:80'],
                'last_name'     => ['required', 'string', 'max:80'],
                'jersey_number' => ['required', 'integer', 'min:0', 'max:99'],
                'position'      => ['required', Rule::in($validPositions)],
                'height_cm'     => ['nullable', 'integer', 'min:100', 'max:250'],
                'birthdate'     => ['nullable', 'date'],
            ], [
                'first_name.required'    => 'el nombre es obligatorio',
                'last_name.required'     => 'el apellido es obligatorio',
                'jersey_number.required' => 'el dorsal es obligatorio',
                'jersey_number.integer'  => 'el dorsal debe ser un número entero (0-99)',
                'position.in'            => 'posición inválida (use: base, escolta, alero, ala_pivot, pivot)',
                'height_cm.integer'      => 'la estatura debe estar en centímetros (ej. 185)',
                'birthdate.date'         => 'fecha de nacimiento inválida (use AAAA-MM-DD)',
            ]);

            if ($validator->fails()) {
                $rowErrors[] = "Fila {$lineNumber}: " . implode('; ', $validator->errors()->all()) . '.';
                continue;
            }

            $jersey = (int) $payload['jersey_number'];

            if (in_array($jersey, $existingJerseys, true)) {
                $rowErrors[] = "Fila {$lineNumber}: el dorsal #{$jersey} ya está registrado en este equipo.";
                continue;
            }

            if (in_array($jersey, $seenJerseysInCsv, true)) {
                $rowErrors[] = "Fila {$lineNumber}: el dorsal #{$jersey} está duplicado dentro del archivo CSV.";
                continue;
            }

            $seenJerseysInCsv[] = $jersey;
            $rowsToInsert[] = [
                'team_id'       => $teamId,
                'first_name'    => $payload['first_name'],
                'last_name'     => $payload['last_name'],
                'jersey_number' => $jersey,
                'position'      => $payload['position'],
                'height_cm'     => $payload['height_cm'] !== null ? (int) $payload['height_cm'] : null,
                'birthdate'     => $payload['birthdate'],
                'created_at'    => now(),
                'updated_at'    => now(),
            ];
        }

        if (!empty($rowErrors)) {
            return back()->withErrors(['csv_file' => $rowErrors])->withInput();
        }

        if (empty($rowsToInsert)) {
            return back()->withErrors(['csv_file' => 'No se encontraron registros válidos para importar.'])->withInput();
        }

        DB::transaction(function () use ($rowsToInsert) {
            Player::insert($rowsToInsert);
        });

        $total = count($rowsToInsert);

        return redirect()
            ->route('admin.players.index', ['equipo' => $teamId])
            ->with('success', "Se importaron {$total} jugadores correctamente.");
    }

    private function normalizePosition(string $raw): string
    {
        $clean = mb_strtolower(trim($raw), 'UTF-8');
        $clean = strtr($clean, ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u']);
        $clean = str_replace(['-', ' '], '_', $clean);

        return $clean;
    }
}
