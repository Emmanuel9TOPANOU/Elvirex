<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Partner;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_portfolio_displays_projects_and_categories_from_the_database(): void
    {
        Project::create([
            'title' => 'Projet base de données',
            'category' => 'Création Web',
            'image' => 'assets/images/project.jpg',
            'description' => 'Description du projet',
        ]);

        $this->get(route('portfolio'))
            ->assertOk()
            ->assertSeeText('Projet base de données')
            ->assertSee('data-filter="Création Web"', false)
            ->assertSee(route('portfolio.show', Project::first()), false)
            ->assertDontSee('project-modal');
    }

    public function test_project_detail_displays_database_features_and_metadata(): void
    {
        $project = Project::create([
            'title' => 'Site ONG',
            'category' => 'WEB',
            'image' => 'assets/images/site-ong.jpg',
            'client' => 'IDECOO Bénin',
            'description' => 'Description du projet web.',
            'features' => ['Soumission de projets', 'Espace membre sécurisé'],
            'started_at' => '2026-02-01',
            'duration' => '1 mois',
            'site_links' => ['https://example.com'],
        ]);

        $this->get(route('portfolio.show', $project))
            ->assertOk()
            ->assertSeeText('À propos du projet')
            ->assertSeeText('Fonctionnalités')
            ->assertSeeText('Soumission de projets')
            ->assertSeeText('Espace membre sécurisé')
            ->assertSeeText('IDECOO Bénin')
            ->assertSeeText('1 mois')
            ->assertSee('https://example.com', false);
    }

    public function test_admin_can_save_project_features_and_detail_fields(): void
    {
        $project = Project::create([
            'title' => 'Projet à modifier',
            'category' => 'WEB',
            'image' => 'assets/images/project.jpg',
            'description' => 'Description initiale',
        ]);

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->put(route('admin.projects.update', $project), [
                'title' => $project->title,
                'category' => $project->category,
                'description' => $project->description,
                'features' => "Réservation en ligne\nEspace client",
                'started_at' => '2026-03-10',
                'duration' => '3 semaines',
            ])
            ->assertRedirect(route('admin.projects.index'));

        $project->refresh();
        $this->assertSame(['Réservation en ligne', 'Espace client'], $project->features);
        $this->assertSame('2026-03-10', $project->started_at->format('Y-m-d'));
        $this->assertSame('3 semaines', $project->duration);
    }

    public function test_blog_displays_published_articles_and_categories_from_the_database(): void
    {
        Article::create([
            'title' => 'Article publié depuis la base',
            'slug' => 'article-publie-base',
            'category' => 'Actualités',
            'image' => 'assets/images/article.jpg',
            'excerpt' => 'Résumé de l’article',
            'content' => 'Contenu de l’article',
            'is_published' => true,
        ]);
        Article::create([
            'title' => 'Article brouillon invisible',
            'slug' => 'article-brouillon',
            'category' => 'Actualités',
            'image' => 'assets/images/draft.jpg',
            'excerpt' => 'Résumé du brouillon',
            'content' => 'Contenu du brouillon',
            'is_published' => false,
        ]);

        $this->get(route('blog'))
            ->assertOk()
            ->assertSeeText('Article publié depuis la base')
            ->assertSee('data-category="Actualités"', false)
            ->assertDontSeeText('Article brouillon invisible');
    }

    public function test_elvirex_tv_displays_emissions_and_categories_from_the_database(): void
    {
        $emission = Partner::create([
            'name' => 'Émission enregistrée',
            'slug' => 'emission-enregistree',
            'category' => 'Culture TV',
            'image' => 'assets/images/emission.jpg',
            'description' => 'Présentation de l’émission',
            'experience' => '42 minutes',
            'reach' => 'https://youtu.be/abcdefghijk',
        ]);

        $this->get(route('partners.list'))
            ->assertOk()
            ->assertSeeText($emission->name)
            ->assertSeeText($emission->experience)
            ->assertSee('data-emission-filter="Culture TV"', false)
            ->assertSee(route('partner.details', $emission->slug), false);
    }

    public function test_homepage_displays_recent_projects_and_published_articles_from_the_database(): void
    {
        Project::create([
            'title' => 'Réalisation récente',
            'category' => 'Branding',
            'image' => 'assets/images/home-project.jpg',
            'description' => 'Description du projet',
        ]);
        Article::create([
            'title' => 'Nouvelle récente',
            'slug' => 'nouvelle-recente',
            'category' => 'Actualités',
            'image' => 'assets/images/home-article.jpg',
            'excerpt' => 'Résumé de la nouvelle',
            'content' => 'Contenu de la nouvelle',
            'is_published' => true,
        ]);
        Article::create([
            'title' => 'Brouillon absent de l’accueil',
            'slug' => 'brouillon-accueil',
            'category' => 'Actualités',
            'image' => 'assets/images/home-draft.jpg',
            'excerpt' => 'Résumé du brouillon',
            'content' => 'Contenu du brouillon',
            'is_published' => false,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSeeText('Réalisation récente')
            ->assertSeeText('Nouvelle récente')
            ->assertSee(route('blog.show', 'nouvelle-recente'), false)
            ->assertDontSeeText('Brouillon absent de l’accueil');
    }
}
