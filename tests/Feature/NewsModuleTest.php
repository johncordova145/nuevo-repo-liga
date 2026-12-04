<?php

namespace Tests\Feature;

use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewsModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_news_index_and_show_only_display_published_articles(): void
    {
        $user = User::create([
            'name'     => 'Admin Liga',
            'email'    => 'admin.news@liga.pe',
            'password' => bcrypt('secret123'),
        ]);

        $published = News::create([
            'user_id'      => $user->id,
            'title'        => 'Noticia Oficial Publicada Abancay',
            'excerpt'      => 'Resumen oficial.',
            'content'      => 'Contenido completo de la noticia.',
            'published_at' => now(),
        ]);

        $draft = News::create([
            'user_id'      => $user->id,
            'title'        => 'Borrador Interno Oculto',
            'content'      => 'Este borrador no debe verse.',
            'published_at' => null,
        ]);

        $this->get(route('news.index'))
            ->assertOk()
            ->assertSee($published->title)
            ->assertDontSee($draft->title);

        $this->get(route('news.show', $published->slug))
            ->assertOk()
            ->assertSee($published->title)
            ->assertSee($published->content);
    }
}
