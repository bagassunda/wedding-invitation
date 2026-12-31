<?php

namespace Tests\Feature;

use App\Models\EventSetting;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPromotionTest extends TestCase
{
    use RefreshDatabase;

    public function test_empty_promotion_does_not_create_demo_reviews_or_orders(): void
    {
        $response = $this->get('/');

        $response->assertOk()->assertSeeText('Belum ada ulasan')->assertDontSeeText('4.98');
        $this->assertDatabaseCount('testimonials', 0);
        $this->assertDatabaseCount('event_settings', 0);
    }

    public function test_rating_uses_approved_reviews_and_updates_after_moderation(): void
    {
        $admin = User::factory()->create();
        foreach ([5, 5, 3, 1] as $index => $rating) {
            $this->postJson(route('pricing.testimonial'), [
                'names' => 'Pasangan '.$index,
                'rating' => $rating,
                'message' => 'Pesan pasangan '.$index,
            ], ['X-Requested-With' => 'XMLHttpRequest'])->assertOk()->assertJsonPath('success', true);
        }
        $this->assertSame(4, Testimonial::where('is_approved', false)->count());
        $this->get('/')->assertOk()->assertSeeText('Belum ada ulasan');
        $reviews = Testimonial::orderBy('id')->get();
        foreach ($reviews->take(3) as $review) {
            $this->actingAs($admin)->patch(route('admin.testimonials.toggle_approval', $review))->assertRedirect();
        }

        $this->get('/')->assertOk()->assertSeeText('4,33 / 5')->assertSeeText('3 ulasan')
            ->assertSeeText('Pesan pasangan 2')->assertDontSeeText('Pesan pasangan 3');

        $this->patch(route('admin.testimonials.toggle_approval', $reviews[2]))->assertRedirect();
        $this->get('/')->assertOk()->assertSeeText('5,00 / 5')->assertSeeText('2 ulasan');
    }

    public function test_promotion_excludes_demo_and_shows_registered_couple_without_inflation(): void
    {
        $event = EventSetting::getSettings();
        $this->get('/')->assertOk()->assertDontSeeText('1 pasangan');

        $event->update(['slug' => 'adi-ratna', 'client_name' => 'Adi & Ratna']);

        $this->get('/')->assertOk()->assertSeeText('1 pasangan')->assertDontSeeText('501+');
    }

    public function test_only_the_authenticated_admin_studio_lists_other_events(): void
    {
        $event = EventSetting::getSettings();
        $other = $event->replicate();
        $other->fill(['slug' => 'tari-bayu', 'client_name' => 'Tari dan Bayu', 'client_code' => 'TB123', 'is_active' => true])->save();
        $client = route('generator.index', $event->slug);
        $studio = route('admin.generator.index', $event->slug);

        $this->get($client)->assertOk()->assertDontSee('event-switcher')->assertDontSee('tari-bayu')
            ->assertDontSee('Nama+Tamu')->assertDontSee('Tari dan Bayu');
        $this->get(route('generator.index', 'acara-tidak-ada'))->assertNotFound();
        $this->get($studio)->assertRedirect();
        $this->actingAs(User::factory()->create());
        $this->get($client)->assertOk()->assertDontSee('event-switcher')->assertDontSee('Tari dan Bayu');
        $this->get($studio)->assertOk()->assertSee('event-switcher')->assertSeeText('Tari dan Bayu')
            ->assertSee(route('admin.generator.index', $other->slug));
    }

    public function test_public_pages_omit_admin_links_and_only_promotion_has_display_switch(): void
    {
        $event = EventSetting::getSettings();
        $home = $this->get('/');
        $generator = $this->get(route('generator.index', $event->slug));
        $demo = $this->get(route('invitation.demo'));

        foreach ([$home, $generator] as $page) {
            $page->assertOk()->assertDontSee('href="'.route('admin.dashboard').'"', false)
                ->assertDontSee('href="'.route('login').'"', false)->assertDontSeeText('Dashboard Admin');
        }
        $home->assertSee('id="display-mode"', false);
        $generator->assertDontSee('id="display-mode"', false);
        $demo->assertOk()->assertDontSee('id="display-mode"', false);
    }
}
