<?php

namespace App\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class PdfReportService
{
    private const PAGE_WIDTH = 595.28;
    private const PAGE_HEIGHT = 841.89;
    private const MARGIN_X = 40.0;
    private const BOTTOM_LIMIT = 62.0;

    /** @var array<int, string> */
    private array $pages = [];
    private string $currentStream = '';
    private float $cursorY = 790.0;

    public function generateStandingsPdf(Collection $teams, string $categoryLabel, Carbon $generatedAt): string
    {
        $this->reset();
        $this->startPage(
            'TABLA DE POSICIONES OFICIAL (REGLAS FIBA)',
            'Categoria: ' . $categoryLabel . '  |  Emitido: ' . $generatedAt->format('d/m/Y H:i')
        );

        $columns = [
            ['label' => 'POS', 'x' => 44, 'w' => 30],
            ['label' => 'EQUIPO', 'x' => 76, 'w' => 210],
            ['label' => 'PJ', 'x' => 290, 'w' => 30],
            ['label' => 'PG', 'x' => 324, 'w' => 30],
            ['label' => 'PP', 'x' => 358, 'w' => 30],
            ['label' => 'PF', 'x' => 392, 'w' => 36],
            ['label' => 'PC', 'x' => 432, 'w' => 36],
            ['label' => 'DIF', 'x' => 472, 'w' => 40],
            ['label' => 'PTS', 'x' => 516, 'w' => 36],
        ];

        $this->drawTableHeader($columns);

        if ($teams->isEmpty()) {
            $this->drawText(44, $this->cursorY - 16, 'No hay equipos registrados para la categoria seleccionada.', 10, false, [0.35, 0.35, 0.35]);
            $this->cursorY -= 26;
        } else {
            foreach ($teams->values() as $index => $row) {
                if ($this->cursorY < self::BOTTOM_LIMIT + 22) {
                    $this->startPage(
                        'TABLA DE POSICIONES OFICIAL (CONTINUACION)',
                        'Categoria: ' . $categoryLabel . '  |  Emitido: ' . $generatedAt->format('d/m/Y H:i')
                    );
                    $this->drawTableHeader($columns);
                }

                $rowTop = $this->cursorY;
                if ($index % 2 === 1) {
                    $this->drawRect(self::MARGIN_X, $rowTop - 20, self::PAGE_WIDTH - (self::MARGIN_X * 2), 20, [0.96, 0.97, 0.98]);
                }

                $teamName = $this->truncate((string) $row->equipo, 34);
                if (!empty($row->category)) {
                    $teamName = $this->truncate($row->equipo . ' (' . ucfirst((string) $row->category) . ')', 36);
                }

                $dif = (int) $row->dif;
                $difText = $dif > 0 ? '+' . $dif : (string) $dif;

                $values = [
                    (string) ($index + 1),
                    $teamName,
                    (string) $row->pj,
                    (string) $row->pg,
                    (string) $row->pp,
                    (string) $row->pf,
                    (string) $row->pc,
                    $difText,
                    (string) $row->puntos,
                ];

                foreach ($columns as $i => $col) {
                    $isBold = in_array($i, [0, 1, 8], true);
                    $color = $i === 8 ? [0.78, 0.38, 0.02] : [0.10, 0.12, 0.16];
                    $this->drawText($col['x'], $rowTop - 14, $values[$i], 9, $isBold, $color);
                }

                $this->drawLine(self::MARGIN_X, $rowTop - 20, self::PAGE_WIDTH - self::MARGIN_X, $rowTop - 20, [0.86, 0.88, 0.91], 0.5);
                $this->cursorY -= 20;
            }
        }

        $this->cursorY -= 16;
        if ($this->cursorY > self::BOTTOM_LIMIT) {
            $this->drawText(
                self::MARGIN_X,
                $this->cursorY,
                'Sistema de puntuacion FIBA: Victoria = 2 pts | Derrota = 1 pt | Desempate: Puntos, Diferencia (DIF), Puntos a Favor (PF).',
                8,
                false,
                [0.42, 0.45, 0.50]
            );
        }

        return $this->compileDocument();
    }

    public function generateCalendarPdf(Collection $days, Carbon $month, string $categoryLabel, Carbon $generatedAt): string
    {
        $this->reset();
        $monthTitle = ucfirst($month->copy()->locale('es')->translatedFormat('F Y'));
        $subtitle = 'Mes: ' . $monthTitle . '  |  Categoria: ' . $categoryLabel . '  |  Emitido: ' . $generatedAt->format('d/m/Y H:i');

        $this->startPage('CALENDARIO OFICIAL DE PARTIDOS', $subtitle);

        $columns = [
            ['label' => 'HORA', 'x' => 44, 'w' => 45],
            ['label' => 'ENCUENTRO', 'x' => 94, 'w' => 230],
            ['label' => 'CATEGORIA', 'x' => 332, 'w' => 75],
            ['label' => 'MARCADOR', 'x' => 412, 'w' => 62],
            ['label' => 'ESTADO', 'x' => 480, 'w' => 72],
        ];

        if ($days->isEmpty()) {
            $this->drawTableHeader($columns);
            $this->drawText(44, $this->cursorY - 18, 'No hay partidos programados para el mes y categoria seleccionados.', 10, false, [0.35, 0.35, 0.35]);
            return $this->compileDocument();
        }

        foreach ($days as $dateString => $matchesOnDay) {
            if ($this->cursorY < self::BOTTOM_LIMIT + 65) {
                $this->startPage('CALENDARIO OFICIAL DE PARTIDOS (CONTINUACION)', $subtitle);
            }

            $dateLabel = ucfirst(Carbon::parse($dateString)->locale('es')->translatedFormat('l, d \d\e F \d\e Y'));
            $this->drawRect(self::MARGIN_X, $this->cursorY - 20, self::PAGE_WIDTH - (self::MARGIN_X * 2), 20, [0.99, 0.94, 0.86]);
            $this->drawText(46, $this->cursorY - 14, $dateLabel . ' (' . count($matchesOnDay) . ' partido(s))', 9.5, true, [0.60, 0.25, 0.02]);
            $this->cursorY -= 22;

            $this->drawTableHeader($columns);

            foreach ($matchesOnDay as $index => $match) {
                if ($this->cursorY < self::BOTTOM_LIMIT + 22) {
                    $this->startPage('CALENDARIO OFICIAL DE PARTIDOS (CONTINUACION)', $subtitle);
                    $this->drawTableHeader($columns);
                }

                $rowTop = $this->cursorY;
                if ($index % 2 === 1) {
                    $this->drawRect(self::MARGIN_X, $rowTop - 20, self::PAGE_WIDTH - (self::MARGIN_X * 2), 20, [0.96, 0.97, 0.98]);
                }

                $time = Carbon::parse($match->played_at)->format('H:i');
                $home = $match->homeTeam->name ?? 'Local';
                $away = $match->awayTeam->name ?? 'Visita';
                $fixture = $this->truncate($home . ' vs ' . $away, 40);
                $cat = strtoupper((string) ($match->category ?: ($match->homeTeam->category ?? 'General')));
                $score = $match->status === 'finished'
                    ? ((int) $match->home_score . ' - ' . (int) $match->away_score)
                    : 'Pendiente';
                $status = match ($match->status) {
                    'finished' => 'Finalizado',
                    'live' => 'En Vivo',
                    default => 'Programado',
                };

                $values = [$time, $fixture, $this->truncate($cat, 12), $score, $status];
                foreach ($columns as $i => $col) {
                    $isBold = in_array($i, [0, 1, 3], true);
                    $color = $i === 4 && $match->status === 'finished'
                        ? [0.09, 0.45, 0.22]
                        : [0.10, 0.12, 0.16];
                    $this->drawText($col['x'], $rowTop - 14, $values[$i], 8.8, $isBold, $color);
                }

                $this->drawLine(self::MARGIN_X, $rowTop - 20, self::PAGE_WIDTH - self::MARGIN_X, $rowTop - 20, [0.86, 0.88, 0.91], 0.5);
                $this->cursorY -= 20;
            }

            $this->cursorY -= 12;
        }

        return $this->compileDocument();
    }

    private function reset(): void
    {
        $this->pages = [];
        $this->currentStream = '';
        $this->cursorY = 790.0;
    }

    private function startPage(string $title, string $subtitle): void
    {
        if ($this->currentStream !== '') {
            $this->pages[] = $this->currentStream;
        }

        $this->currentStream = '';

        // Cabecera institucional
        $this->drawRect(0, self::PAGE_HEIGHT - 78, self::PAGE_WIDTH, 78, [0.06, 0.09, 0.16]);
        $this->drawRect(0, self::PAGE_HEIGHT - 82, self::PAGE_WIDTH, 4, [0.96, 0.62, 0.04]);

        $this->drawText(self::MARGIN_X, self::PAGE_HEIGHT - 30, 'LIGA DISTRITAL DE BASKETBALL ABANCAY - GUERREROS DEL AMPAY', 10, true, [0.98, 0.75, 0.14]);
        $this->drawText(self::MARGIN_X, self::PAGE_HEIGHT - 49, $title, 14, true, [1.0, 1.0, 1.0]);
        $this->drawText(self::MARGIN_X, self::PAGE_HEIGHT - 66, $subtitle, 8.5, false, [0.80, 0.84, 0.90]);

        $this->cursorY = self::PAGE_HEIGHT - 102;
    }

    /** @param array<int, array{label: string, x: float, w: float}> $columns */
    private function drawTableHeader(array $columns): void
    {
        $headerTop = $this->cursorY;
        $this->drawRect(self::MARGIN_X, $headerTop - 22, self::PAGE_WIDTH - (self::MARGIN_X * 2), 22, [0.12, 0.16, 0.23]);

        foreach ($columns as $col) {
            $this->drawText($col['x'], $headerTop - 15, $col['label'], 8.5, true, [0.98, 0.75, 0.14]);
        }

        $this->cursorY -= 22;
    }

    private function drawRect(float $x, float $y, float $w, float $h, array $rgb): void
    {
        $this->currentStream .= sprintf(
            "q %.3F %.3F %.3F rg %.2F %.2F %.2F %.2F re f Q\n",
            $rgb[0], $rgb[1], $rgb[2], $x, $y, $w, $h
        );
    }

    private function drawLine(float $x1, float $y1, float $x2, float $y2, array $rgb, float $width = 1.0): void
    {
        $this->currentStream .= sprintf(
            "q %.3F %.3F %.3F RG %.2F w %.2F %.2F m %.2F %.2F l S Q\n",
            $rgb[0], $rgb[1], $rgb[2], $width, $x1, $y1, $x2, $y2
        );
    }

    private function drawText(float $x, float $y, string $text, float $size = 10.0, bool $bold = false, array $rgb = [0, 0, 0]): void
    {
        $font = $bold ? '/F2' : '/F1';
        $encoded = $this->encodeText($text);
        $this->currentStream .= sprintf(
            "BT %s %.2F Tf %.3F %.3F %.3F rg %.2F %.2F Td (%s) Tj ET\n",
            $font, $size, $rgb[0], $rgb[1], $rgb[2], $x, $y, $encoded
        );
    }

    private function encodeText(string $text): string
    {
        $converted = @iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $text);
        if ($converted === false) {
            $converted = mb_convert_encoding($text, 'ISO-8859-1', 'UTF-8');
        }

        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $converted);
    }

    private function truncate(string $text, int $maxLength): string
    {
        if (mb_strlen($text) <= $maxLength) {
            return $text;
        }

        return rtrim(mb_substr($text, 0, $maxLength - 3)) . '...';
    }

    private function compileDocument(): string
    {
        if ($this->currentStream !== '') {
            $this->pages[] = $this->currentStream;
            $this->currentStream = '';
        }

        $totalPages = count($this->pages);

        // Añadir pie de página numerado a cada hoja
        foreach ($this->pages as $idx => $stream) {
            $footerLine = sprintf(
                "q 0.820 0.850 0.890 RG 0.70 w %.2F 42.00 m %.2F 42.00 l S Q\n",
                self::MARGIN_X,
                self::PAGE_WIDTH - self::MARGIN_X
            );
            $leftText = $this->encodeText('Documento oficial - Liga Distrital de Basketball Abancay (F.D.P.B.)');
            $rightText = $this->encodeText('Pagina ' . ($idx + 1) . ' de ' . $totalPages);

            $footerLine .= sprintf(
                "BT /F1 8.00 Tf 0.450 0.480 0.530 rg %.2F 28.00 Td (%s) Tj ET\n",
                self::MARGIN_X,
                $leftText
            );
            $footerLine .= sprintf(
                "BT /F2 8.00 Tf 0.300 0.340 0.400 rg %.2F 28.00 Td (%s) Tj ET\n",
                self::PAGE_WIDTH - 96.0,
                $rightText
            );

            $this->pages[$idx] = $stream . $footerLine;
        }

        $objects = [];
        $pageObjectIds = [];

        // 1: Catalog, 2: Pages, 3: Helvetica, 4: Helvetica-Bold
        $objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objects[2] = ''; // Placeholder
        $objects[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>';
        $objects[4] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>';

        $nextObjId = 5;
        foreach ($this->pages as $stream) {
            $pageId = $nextObjId++;
            $contentId = $nextObjId++;
            $pageObjectIds[] = $pageId;

            $objects[$pageId] = sprintf(
                '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 %.2F %.2F] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents %d 0 R >>',
                self::PAGE_WIDTH,
                self::PAGE_HEIGHT,
                $contentId
            );
            $objects[$contentId] = sprintf(
                "<< /Length %d >>\nstream\n%sendstream",
                strlen($stream),
                $stream
            );
        }

        $kids = implode(' ', array_map(fn (int $id) => $id . ' 0 R', $pageObjectIds));
        $objects[2] = sprintf('<< /Type /Pages /Kids [%s] /Count %d >>', $kids, count($pageObjectIds));

        ksort($objects);

        $pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $offsets = [0 => 0];

        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= $id . " 0 obj\n" . $body . "\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $count = count($objects) + 1;
        $pdf .= "xref\n0 {$count}\n";
        $pdf .= "0000000000 65535 f \n";

        for ($i = 1; $i < $count; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }

        $pdf .= "trailer\n<< /Size {$count} /Root 1 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF";

        return $pdf;
    }
}
