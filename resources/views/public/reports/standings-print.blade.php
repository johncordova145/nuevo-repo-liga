<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabla de Posiciones Imprimible - {{ $categoryLabel }}</title>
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
        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        thead th { background: #0f172a; color: #fbbf24; padding: 9px 8px; text-align: center; border: 1px solid #0f172a; }
        thead th.left, tbody td.left { text-align: left; }
        tbody td { padding: 8px; border: 1px solid #cbd5e1; text-align: center; }
        tbody tr:nth-child(even) { background: #f8fafc; }
        .pts { font-weight: 800; color: #b45309; }
        .footnote { margin-top: 16px; padding-top: 10px; border-top: 1px solid #cbd5e1; font-size: 10.5px; color: #475569; display: flex; justify-content: space-between; }
        @media print {
            body { background: #fff; padding: 0; }
            .no-print { display: none !important; }
            .sheet { box-shadow: none; padding: 0; min-height: auto; max-width: 100%; }
            thead th { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body>
    <div class="toolbar no-print">
        <a href="{{ route('standings.index', ['categoria' => $categoria]) }}" class="btn btn-back">← Volver a Clasificación</a>
        <div style="display:flex; gap:8px;">
            <button type="button" onclick="window.print()" class="btn btn-print">Imprimir / Guardar PDF</button>
            <a href="{{ route('standings.pdf', ['categoria' => $categoria]) }}" class="btn btn-pdf">Descargar PDF</a>
        </div>
    </div>

    <article class="sheet">
        <header class="report-header">
            <div class="brand">
                <h1>LIGA DISTRITAL DE BASKETBALL ABANCAY</h1>
                <p>Guerreros del Ampay • Reporte Oficial FIBA</p>
            </div>
            <div class="meta">
                <div><strong>Categoría / Fase:</strong> {{ $categoryLabel }}</div>
                <div><strong>Emitido:</strong> {{ $generatedAt->format('d/m/Y H:i') }}</div>
                <div><strong>Equipos:</strong> {{ $teams->count() }}</div>
            </div>
        </header>

        <h2 class="report-title">Tabla de Posiciones Oficial</h2>

        <table>
            <thead>
                <tr>
                    <th style="width:42px;">POS</th>
                    <th class="left">EQUIPO</th>
                    <th style="width:44px;">PJ</th>
                    <th style="width:44px;">PG</th>
                    <th style="width:44px;">PP</th>
                    <th style="width:50px;">PF</th>
                    <th style="width:50px;">PC</th>
                    <th style="width:52px;">DIF</th>
                    <th style="width:52px;">PTS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($teams as $index => $row)
                    <tr>
                        <td><strong>{{ $index + 1 }}</strong></td>
                        <td class="left">
                            <strong>{{ $row->equipo }}</strong>
                            @if(!empty($row->category))
                                <span style="color:#64748b; font-size:10.5px;">({{ ucfirst($row->category) }})</span>
                            @endif
                        </td>
                        <td>{{ $row->pj }}</td>
                        <td>{{ $row->pg }}</td>
                        <td>{{ $row->pp }}</td>
                        <td>{{ $row->pf }}</td>
                        <td>{{ $row->pc }}</td>
                        <td>{{ $row->dif > 0 ? '+' . $row->dif : $row->dif }}</td>
                        <td class="pts">{{ $row->puntos }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="padding:18px; color:#64748b;">No hay equipos registrados en esta categoría.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <footer class="footnote">
            <span>Reglas FIBA: Victoria = 2 pts • Derrota = 1 pt • Desempate: PTS, DIF, PF.</span>
            <span>F.D.P.B. • Abancay</span>
        </footer>
    </article>
</body>
</html>
