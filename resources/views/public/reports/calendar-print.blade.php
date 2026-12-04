<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendario Imprimible - {{ $month->translatedFormat('F Y') }}</title>
    <style>
        @page { size: A4 portrait; margin: 12mm; }
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; margin: 0; padding: 20px; background: #e2e8f0; color: #0f172a; }
        .toolbar { max-width: 210mm; margin: 0 auto 14px; display: flex; justify-content: space-between; gap: 10px; }
        .btn { padding: 9px 16px; border-radius: 8px; font-size: 13px; font-weight: 700; text-decoration: none; border: none; cursor: pointer; }
        .btn-back { background: #334155; color: #fff; }
        .btn-print { background: #f59e0b; color: #0f172a; }
        .btn-pdf { background: #0f172a; color: #f8fafc; }
        .sheet { max-width: 210mm; min-height: 270mm; margin: 0 auto; background: #fff; padding: 16mm 14mm; box-shadow: 0 8px 24px rgba(15,23,42,.14); }
        .report-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 3px solid #f59e0b; padding-bottom: 12px; margin-bottom: 18px; }
        .brand h1 { margin: 0; font-size: 17px; }
        .brand p { margin: 2px 0 0; font-size: 11px; color: #475569; text-transform: uppercase; font-weight: 700; }
        .meta { text-align: right; font-size: 11px; color: #334155; line-height: 1.5; }
        .report-title { margin: 0 0 14px; font-size: 15px; font-weight: 800; text-transform: uppercase; }
        .day-block { margin-bottom: 14px; page-break-inside: avoid; }
        .day-title { background: #fef3c7; color: #92400e; border: 1px solid #fcd34d; padding: 6px 10px; font-size: 12px; font-weight: 800; text-transform: uppercase; display: flex; justify-content: space-between; }
        table { width: 100%; border-collapse: collapse; font-size: 11.5px; }
        thead th { background: #0f172a; color: #fbbf24; padding: 7px 8px; text-align: left; border: 1px solid #0f172a; }
        tbody td { padding: 7px 8px; border: 1px solid #cbd5e1; }
        tbody tr:nth-child(even) { background: #f8fafc; }
        .empty-box { border: 1px dashed #94a3b8; padding: 24px; text-align: center; color: #475569; font-size: 13px; }
        .footnote { margin-top: 18px; padding-top: 10px; border-top: 1px solid #cbd5e1; font-size: 10.5px; color: #475569; display: flex; justify-content: space-between; }
        @media print {
            body { background: #fff; padding: 0; }
            .no-print { display: none !important; }
            .sheet { box-shadow: none; padding: 0; min-height: auto; max-width: 100%; }
            thead th, .day-title { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body>
    <div class="toolbar no-print">
        <a href="{{ route('calendar.public', ['mes' => $month->format('Y-m'), 'categoria' => $categoria]) }}" class="btn btn-back">← Volver al Calendario</a>
        <div style="display:flex; gap:8px;">
            <button type="button" onclick="window.print()" class="btn btn-print">Imprimir / Guardar PDF</button>
            <a href="{{ route('calendar.pdf', ['mes' => $month->format('Y-m'), 'categoria' => $categoria]) }}" class="btn btn-pdf">Descargar PDF</a>
        </div>
    </div>

    <article class="sheet">
        <header class="report-header">
            <div class="brand">
                <h1>LIGA DISTRITAL DE BASKETBALL ABANCAY</h1>
                <p>Guerreros del Ampay • Programación Oficial</p>
            </div>
            <div class="meta">
                <div><strong>Mes:</strong> {{ ucfirst($month->translatedFormat('F Y')) }}</div>
                <div><strong>Categoría / Fase:</strong> {{ $categoryLabel }}</div>
                <div><strong>Emitido:</strong> {{ $generatedAt->format('d/m/Y H:i') }}</div>
            </div>
        </header>

        <h2 class="report-title">Calendario Oficial de Partidos ({{ $totalMatches }} encuentro{{ $totalMatches === 1 ? '' : 's' }})</h2>

        @forelse($days as $dateString => $matchesOnDay)
            <section class="day-block">
                <div class="day-title">
                    <span>{{ \Carbon\Carbon::parse($dateString)->translatedFormat('l, d \d\e F \d\e Y') }}</span>
                    <span>{{ count($matchesOnDay) }} partido{{ count($matchesOnDay) === 1 ? '' : 's' }}</span>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th style="width:58px;">HORA</th>
                            <th>ENCUENTRO</th>
                            <th style="width:95px;">CATEGORÍA</th>
                            <th style="width:85px;">MARCADOR</th>
                            <th style="width:90px;">ESTADO</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($matchesOnDay as $match)
                            <tr>
                                <td><strong>{{ \Carbon\Carbon::parse($match->played_at)->format('H:i') }}</strong></td>
                                <td><strong>{{ $match->homeTeam->name ?? 'Local' }}</strong> vs <strong>{{ $match->awayTeam->name ?? 'Visita' }}</strong></td>
                                <td>{{ strtoupper($match->category ?: ($match->homeTeam->category ?? 'General')) }}</td>
                                <td>{{ $match->status === 'finished' ? $match->home_score . ' - ' . $match->away_score : 'Pendiente' }}</td>
                                <td>{{ $match->status === 'finished' ? 'Finalizado' : 'Programado' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </section>
        @empty
            <div class="empty-box">No hay partidos programados para {{ ucfirst($month->translatedFormat('F Y')) }} en la categoría seleccionada.</div>
        @endforelse

        <footer class="footnote">
            <span>Sede Principal: Coliseo Cerrado de Abancay</span>
            <span>F.D.P.B. • Abancay</span>
        </footer>
    </article>
</body>
</html>
