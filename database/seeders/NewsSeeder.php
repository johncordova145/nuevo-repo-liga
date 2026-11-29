<?php

namespace Database\Seeders;

use App\Models\News;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::first() ?? User::create([
            'name'     => 'Comisión de Prensa F.D.P.B.',
            'email'    => 'prensa@ligabasketabancay.pe',
            'password' => bcrypt('password123'),
        ]);

        Storage::disk('public')->makeDirectory('news');

        $articles = [
            [
                'slug'         => 'inauguracion-campeonato-distrital-abancay-2026',
                'title'        => 'Inauguración Oficial del Campeonato Distrital de Basketball Abancay 2026',
                'excerpt'      => 'Con la participación de los principales clubes de la ciudad, se dio inicio al torneo oficial en el Coliseo Cerrado de Abancay bajo reglamento FIBA.',
                'content'      => "La Liga Distrital de Basketball de Abancay, afiliada a la Federación Deportiva Peruana de Basketball (F.D.P.B.), inauguró oficialmente la temporada 2026 en el Coliseo Cerrado de Abancay.\n\nDurante la jornada inaugural se realizaron los actos protocolares con las delegaciones de las categorías Mayores y Sub-17, destacando el compromiso de dirigentes, árbitros oficiales y deportistas por elevar el nivel competitivo de la región Apurímac.\n\nTodos los encuentros de la fase regular se disputarán bajo el sistema de puntuación oficial FIBA (2 puntos por victoria, 1 punto por derrota y 0 por walkover), clasificando los cuatro mejores ubicados a la ronda de Playoffs.",
                'banner_title' => 'CAMPEONATO DISTRITAL 2026',
                'banner_sub'   => 'COLISEO CERRADO DE ABANCAY • REGLAMENTO FIBA',
                'published_at' => now()->subDays(6),
            ],
            [
                'slug'         => 'cierre-inscripciones-padron-jugadores-csv',
                'title'        => 'Culminó el Registro Oficial y Habilitación de Jugadores por Club',
                'excerpt'      => 'Los delegados completaron la carga masiva de planteles verificando dorsales únicos y posiciones oficiales antes del inicio de la rueda regular.',
                'content'      => "La Comisión Técnica de la Liga Distrital confirmó el cierre satisfactorio del padrón oficial de deportistas habilitados para el presente campeonato.\n\nGracias a la plataforma digital de gestión de la liga, cada club validó el número de camiseta único (0 al 99), categoría y posición de juego (Base, Escolta, Alero, Ala-Pívot y Pívot) de sus integrantes, garantizando transparencia en las planillas de mesa de control.",
                'banner_title' => 'PADRÓN OFICIAL DE JUGADORES',
                'banner_sub'   => 'PLANTELES HABILITADOS • TEMPORADA 2026',
                'published_at' => now()->subDays(4),
            ],
            [
                'slug'         => 'recta-final-fase-regular-tabla-fiba',
                'title'        => 'Intensa Disputa en la Tabla de Posiciones FIBA por los Cuatro Cupos a Playoffs',
                'excerpt'      => 'La diferencia de puntos anotados y recibidos mantiene al rojo vivo la clasificación rumbo a las semifinales distritales.',
                'content'      => "A falta de las últimas jornadas de la fase regular, cuatro instituciones encabezan la tabla de posiciones oficial bajo los criterios de desempate FIBA.\n\nLos aficionados pueden seguir en tiempo real los marcadores actualizados, el detalle de anotaciones por encuentro y el diferencial de puntos en la sección de Clasificación del portal oficial.",
                'banner_title' => 'TABLA DE POSICIONES FIBA',
                'banner_sub'   => 'RUMBO A LAS SEMIFINALES DISTRITALES',
                'published_at' => now()->subDays(2),
            ],
            [
                'slug'         => 'definicion-playoffs-cupos-torneo-macrorregional',
                'title'        => 'Playoffs Distritales Definirán a los Dos Representantes al Torneo Macrorregional',
                'excerpt'      => 'El Campeón y Subcampeón de Abancay obtendrán el pase directo para representar a la provincia en la Etapa Macrorregional Sur.',
                'content'      => "La Junta Directiva de la Liga Distrital de Basketball Abancay recuerda a los clubes clasificados que la fase de Playoffs se jugará a eliminación directa con cruces 1° vs 4° y 2° vs 3°.\n\nDe acuerdo con las bases aprobadas, en los encuentros eliminatorios no existen empates, disputándose tiempos suplementarios de 5 minutos hasta definir un ganador. Los dos equipos que accedan a la Gran Final obtendrán automáticamente los cupos oficiales al Campeonato Macrorregional.",
                'banner_title' => 'PLAYOFFS Y MACRORREGIONAL',
                'banner_sub'   => 'CAMPEÓN Y SUBCAMPEÓN CLASIFICAN AL SUR',
                'published_at' => now()->subHours(5),
            ],
        ];

        foreach ($articles as $idx => $item) {
            $filename = 'news/banner-hu03-' . ($idx + 1) . '.svg';
            $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="1200" height="630" viewBox="0 0 1200 630">
  <defs>
    <linearGradient id="bg{$idx}" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#0f172a"/>
      <stop offset="100%" stop-color="#1e293b"/>
    </linearGradient>
  </defs>
  <rect width="1200" height="630" fill="url(#bg{$idx})"/>
  <circle cx="1050" cy="140" r="220" fill="#eab308" fill-opacity="0.12"/>
  <rect x="70" y="90" width="1060" height="450" rx="24" fill="none" stroke="#eab308" stroke-opacity="0.45" stroke-width="3"/>
  <text x="110" y="185" fill="#facc15" font-family="Arial, sans-serif" font-size="24" font-weight="bold" letter-spacing="4">LIGA DISTRITAL DE BASKETBALL ABANCAY • F.D.P.B.</text>
  <text x="110" y="315" fill="#ffffff" font-family="Arial, sans-serif" font-size="52" font-weight="bold">{$item['banner_title']}</text>
  <text x="110" y="385" fill="#cbd5e1" font-family="Arial, sans-serif" font-size="26">{$item['banner_sub']}</text>
  <rect x="110" y="445" width="240" height="8" rx="4" fill="#eab308"/>
</svg>
SVG;
            Storage::disk('public')->put($filename, $svg);

            News::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'user_id'      => $author->id,
                    'title'        => $item['title'],
                    'excerpt'      => $item['excerpt'],
                    'content'      => $item['content'],
                    'image'        => $filename,
                    'published_at' => $item['published_at'],
                ]
            );
        }
    }
}
