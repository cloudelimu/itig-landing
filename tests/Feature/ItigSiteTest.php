<?php

namespace Tests\Feature;

use App\Models\Admission;
use App\Models\ContactMessage;
use App\Models\Program;
use App\Models\User;
use Database\Seeders\ItigInitialSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ItigSiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ItigInitialSeeder::class);
    }

    public function test_front_office_pages_render_without_secret_slug(): void
    {
        $adminSlug = config('app.admin_slug');

        $response = $this->get('/');
        $response->assertOk();
        $response->assertSee('Intègre • Travailleur • Instruit • Généreux');
        $response->assertSee('Mécanique générale');
        $response->assertSee('Construction');
        $response->assertSee('Prochainement');
        $response->assertDontSee($adminSlug);

        $this->get('/ecole')->assertOk()->assertSee('Système Préventif');
        $this->get('/filieres')->assertOk()->assertSee('Mécanique automobile');
        $this->get('/filieres/mecanique-generale')->assertOk()->assertSee('Mécanique générale');
        $this->get('/filieres/construction')->assertOk()->assertSee('Ouverture prochaine');
        $this->get('/actualites')->assertOk();
        $this->get('/admissions')->assertOk();
        $this->get('/contact')->assertOk();
        $this->get('/mentions-legales')->assertOk();
        $this->get('/politique-de-confidentialite')->assertOk();
        $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $this->get('/robots.txt')->assertOk()->assertSee('Sitemap:');
    }

    public function test_draft_program_is_not_accessible_on_front_office(): void
    {
        Program::create([
            'slug' => 'filiere-brouillon',
            'name' => 'Filière Brouillon',
            'status' => Program::STATUS_DRAFT,
        ]);

        $this->get('/filieres/filiere-brouillon')->assertNotFound();
    }

    public function test_admissions_and_contact_forms_persist_submissions(): void
    {
        $program = Program::where('slug', 'electricite')->firstOrFail();

        $this->post('/admissions', [
            'program_id' => $program->id,
            'full_name' => 'Jean-Baptiste Kambale',
            'phone' => '+243990000001',
            'email' => 'kambale@example.com',
        ])->assertRedirect('/admissions');

        $this->assertDatabaseHas(Admission::class, [
            'full_name' => 'Jean-Baptiste Kambale',
            'program_id' => $program->id,
            'status' => Admission::STATUS_PENDING,
        ]);

        $this->post('/contact', [
            'full_name' => 'Marie Kavira',
            'email' => 'marie@example.com',
            'subject' => 'Renseignement atelier',
            'message' => 'Bonjour, quels sont les horaires du secrétariat ?',
        ])->assertRedirect('/contact');

        $this->assertDatabaseHas(ContactMessage::class, [
            'full_name' => 'Marie Kavira',
            'subject' => 'Renseignement atelier',
            'status' => ContactMessage::STATUS_UNREAD,
        ]);
    }

    public function test_generic_admin_routes_return_404_and_secret_slug_works(): void
    {
        $adminSlug = config('app.admin_slug');

        $this->get('/admin')->assertNotFound();
        $this->get('/login')->assertNotFound();

        $this->get("/{$adminSlug}")->assertRedirect("/{$adminSlug}/connexion");
        $this->get("/{$adminSlug}/connexion")->assertOk();

        $adminEmail = env('ADMIN_INITIAL_EMAIL', 'direction@itig-goma.cd');
        $adminPass = env('ADMIN_INITIAL_PASSWORD', 'ChangeMe@ITIG1981!');

        $this->post("/{$adminSlug}/connexion", [
            'email' => $adminEmail,
            'password' => $adminPass,
        ])->assertRedirect("/{$adminSlug}");

        $this->get("/{$adminSlug}")->assertOk()->assertSee('Tableau de bord');
        $this->get("/{$adminSlug}/equipe")->assertOk();
    }

    public function test_editor_cannot_access_super_admin_user_management(): void
    {
        $adminSlug = config('app.admin_slug');

        $editor = User::create([
            'name' => 'Éditeur Test',
            'email' => 'editor@itig-goma.cd',
            'password' => Hash::make('Secret1234!'),
            'role' => 'editor',
            'is_active' => true,
        ]);

        $this->actingAs($editor)
            ->get("/{$adminSlug}/equipe")
            ->assertForbidden();

        $this->actingAs($editor)
            ->get("/{$adminSlug}/filieres")
            ->assertOk();
    }
}
