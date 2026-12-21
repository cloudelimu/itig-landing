<?php

namespace Tests\Feature;

use App\Models\HeroSlide;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminHeroSlideSequenceTest extends TestCase
{
    use RefreshDatabase;

    public function test_reorder_persists_a_complete_permutation_of_all_slides(): void
    {
        $this->actingAs($this->createAdmin());
        $first = $this->createSlide('Première', 1);
        $second = $this->createSlide('Deuxième', 2);
        $third = $this->createSlide('Troisième', 3);

        $this->patchJson(route('admin.hero-slides.reorder'), [
            'ids' => [$third->id, $first->id, $second->id],
        ])->assertOk();

        $this->assertSame(
            [$third->id, $first->id, $second->id],
            HeroSlide::query()->ordered()->pluck('id')->map(fn ($id) => (int) $id)->all(),
        );
    }

    public function test_reorder_rejects_partial_or_duplicate_slide_lists(): void
    {
        $this->actingAs($this->createAdmin());
        $first = $this->createSlide('Première', 1);
        $second = $this->createSlide('Deuxième', 2);
        $third = $this->createSlide('Troisième', 3);

        $this->patchJson(route('admin.hero-slides.reorder'), [
            'ids' => [$second->id, $first->id],
        ])->assertUnprocessable()->assertJsonValidationErrors('ids');

        $this->patchJson(route('admin.hero-slides.reorder'), [
            'ids' => [$second->id, $second->id, $third->id],
        ])->assertUnprocessable()->assertJsonValidationErrors('ids.0');

        $this->assertSame(
            [$first->id, $second->id, $third->id],
            HeroSlide::query()->ordered()->pluck('id')->map(fn ($id) => (int) $id)->all(),
        );
    }

    public function test_activation_is_rejected_when_five_slides_are_already_active(): void
    {
        $this->actingAs($this->createAdmin());
        foreach (range(1, HeroSlide::MAX_ACTIVE_SLIDES) as $position) {
            $this->createSlide("Active {$position}", $position, true);
        }
        $inactive = $this->createSlide('À activer', 6);

        $this->patch(route('admin.hero-slides.toggle', $inactive))
            ->assertRedirect(route('admin.hero-slides.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas(HeroSlide::class, [
            'id' => $inactive->id,
            'is_active' => false,
        ]);
    }

    public function test_homepage_renders_all_slides_without_server_side_inert_state(): void
    {
        $this->createSlide('Première', 1, true);
        $this->createSlide('Deuxième', 2, true);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('data-hero-slide', false);
        $response->assertDontSee(' inert', false);
    }

    private function createAdmin(): User
    {
        return User::create([
            'name' => 'Slide Admin',
            'email' => 'slides@example.com',
            'password' => Hash::make('Secret1234!'),
            'role' => 'super_admin',
            'is_active' => true,
        ]);
    }

    private function createSlide(string $title, int $position, bool $isActive = false): HeroSlide
    {
        return HeroSlide::create([
            'title' => $title,
            'image_alt' => $title,
            'position' => $position,
            'is_active' => $isActive,
        ]);
    }
}
