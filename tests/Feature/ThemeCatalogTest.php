<?php

namespace Tests\Feature;

use App\Models\EventSetting;
use App\Models\Payment;
use App\Models\PricingPackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class ThemeCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_displays_all_curated_themes_without_ai_names(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSeeText('Classic Ivory');
        $response->assertSeeText('Sogan Keraton');
        $response->assertSeeText('Royal Maroon');
        $response->assertSeeText('White Pearl');
        $response->assertSeeText('Navy Ballroom');
        $response->assertSeeText('Grand Emerald');
        $response->assertSeeText('Garden Sage');
        $response->assertSeeText('Dusty Rose');
        $response->assertSeeText('Rustic Terracotta');
        $response->assertSeeText('French Lavender');
        $response->assertSeeText('Coastal Blue');
        $response->assertSeeText('Modern Monochrome');
        $response->assertSeeText('Peach Blossom');
        $response->assertSeeText('Mocha Latte');
        $response->assertSeeText('Black Onyx');
        $response->assertSeeText('Senja');
        $response->assertSeeText('Pendopo Biru');
        $response->assertSeeText('Tenun Sumba');
        $response->assertSeeText('Melati');
        $response->assertSeeText('Kebun Jeruk');
        $response->assertSeeText('Ombak');
        $response->assertSeeText('Purnama');
        $response->assertSeeText('Surat Cinta');
        $response->assertSeeText('Koran Minggu');
        $response->assertSeeText('Bingkai Film');
        $response->assertSeeText('Pita Merah');
        $response->assertSeeText('62 tema dalam 6 gaya');

        $response->assertSeeText('Koleksi Bronze');
        $response->assertSeeText('Koleksi Silver');
        $response->assertSeeText('Koleksi Gold');

        $response->assertDontSeeText('Obsidian Gold');
        $response->assertDontSeeText('Platinum Diamond');
        $response->assertDontSeeText('Ruby Velvet');
        $response->assertDontSeeText('Sapphire Starlight');
        $response->assertDontSeeText('Amethyst VIP');
        $response->assertDontSeeText('Emas Klasik');
        $response->assertDontSeeText('Biru Malam');
    }

    public function test_every_theme_carries_a_valid_quality_tier(): void
    {
        $catalog = EventSetting::themeCatalog();

        $this->assertCount(62, $catalog);

        $tierCounts = ['bronze' => 0, 'silver' => 0, 'gold' => 0];
        foreach ($catalog as $theme) {
            $this->assertContains($theme['tier'], ['bronze', 'silver', 'gold'], "Theme {$theme['key']} has no valid tier.");
            $tierCounts[$theme['tier']]++;
        }

        $this->assertSame(['bronze' => 19, 'silver' => 19, 'gold' => 24], $tierCounts);
    }

    public function test_only_gold_designs_show_animated_motifs_in_cards_covers_and_opening_sections(): void
    {
        EventSetting::getSettings();
        $catalog = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('img/joglo-biru.svg', $catalog);
        $this->assertFileExists(public_path('img/joglo-biru.svg'));
        foreach (EventSetting::themeCatalog() as $key => $theme) {
            $isGold = $theme['tier'] === 'gold';
            $marker = 'data-motif="'.$key.'"';
            $this->assertSame($isGold ? 1 : 0, substr_count($catalog, $marker), $key);
            $demo = $this->get('/demo?theme='.$key)->assertOk()->getContent();
            $this->assertStringContainsString('data-theme="'.$key.'"', $demo);
            $this->assertContains($key, EventSetting::validThemeKeys());
            $this->assertSame($isGold ? 2 : 0, substr_count($demo, $marker), $key);
            $this->assertSame($isGold, str_contains($demo, 'css/gold-motion.css'), $key);
            if ($key === 'pendopo') {
                $this->assertStringContainsString('img/joglo-biru.svg', $demo);
            } else {
                $emblem = 'data-emblem="'.$key.'"';
                $this->assertSame($isGold ? 1 : 0, substr_count($catalog, $emblem), $key);
                $this->assertSame($isGold ? 2 : 0, substr_count($demo, $emblem), $key);
            }
        }
    }

    public function test_every_theme_keeps_map_urls_out_of_the_visible_event_details(): void
    {
        EventSetting::getSettings()->update([
            'akad_location' => 'https://share.google/akad',
            'akad_address' => 'Jl. Melati 12',
            'akad_maps_url' => 'https://maps.google.com',
            'reception_location' => 'Balai Anggrek',
            'reception_address' => 'Jl. Mawar 3 - https://maps.app.goo.gl/resepsi',
            'reception_maps_url' => 'https://maps.app.goo.gl/pilihan',
        ]);

        foreach (EventSetting::themeCatalog() as $theme => $details) {
            $html = $this->get('/demo?theme='.$theme)->assertOk()->getContent();
            $section = explode('</section>', explode('id="sec-acara">', $html, 2)[1], 2)[0];
            $text = strip_tags($section);
            $this->assertStringNotContainsString('https://', $text, $theme);
            $this->assertStringContainsString('Jl. Melati 12', $text);
            $this->assertStringContainsString('Balai Anggrek', $text);
            $this->assertStringContainsString('Jl. Mawar 3', $text);
            $this->assertSame(2, substr_count($text, 'Lihat Lokasi'), $theme);
            $this->assertStringContainsString('href="https://share.google/akad"', $section);
            $this->assertStringContainsString('href="https://maps.app.goo.gl/pilihan"', $section);
        }
    }

    public function test_homepage_has_one_whatsapp_link_and_one_general_demo_link(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $html = $response->getContent();
        $this->assertSame(1, substr_count($html, 'href="https://wa.me/'));
        $this->assertSame(1, substr_count($html, 'href="'.route('invitation.demo').'"'));
        $this->assertSame(62, substr_count($html, 'class="theme-card"'));
    }

    public function test_portrait_demos_and_customer_covers_support_photos_and_initials(): void
    {
        $event = EventSetting::getSettings();
        $themes = array_filter(EventSetting::themeCatalog(), static fn (array $theme): bool => ($theme['cover'] ?? null) === 'portrait');
        $this->assertCount(5, $themes);
        foreach ($themes as $key => $theme) {
            $this->assertSame('gold', $theme['tier']);
            $this->get('/demo?theme='.$key)->assertOk()->assertSee($theme['preview_photo'])->assertSee('portrait-picture');
            $this->get('/demo?theme='.$key.'&foto=0')->assertOk()->assertSee('portrait-initials')
                ->assertDontSee('portrait-picture')->assertDontSee('id="gallery-grid"', false);
        }
        $event->update(['theme' => 'nila', 'cover_photo_url' => '', 'slug' => 'cek-nila']);
        $this->get('/cek-nila')->assertOk()->assertSee('portrait-initials');
        $event->update(['cover_photo_url' => '/uploads/covers/test.jpg']);
        $this->get('/cek-nila')->assertOk()->assertSee('/uploads/covers/test.jpg')->assertDontSee('portrait-initials');
    }

    #[TestWith(['pendopo', 'pendopo'])]
    #[TestWith(['tenun', 'tenun'])]
    #[TestWith(['melati', 'melati'])]
    #[TestWith(['wisteria', 'lavender'])]
    #[TestWith(['wisteria-lengkung', 'wisteria-lengkung'])]
    #[TestWith(['zaitun', 'zaitun'])]
    #[TestWith(['jeruk', 'jeruk'])]
    #[TestWith(['ombak', 'ombak'])]
    #[TestWith(['purnama', 'purnama'])]
    #[TestWith(['surat', 'surat'])]
    #[TestWith(['koran', 'koran'])]
    #[TestWith(['film', 'film'])]
    #[TestWith(['pita', 'pita'])]
    #[TestWith(['gold', 'gold'])]
    #[TestWith(['sogan', 'sogan'])]
    #[TestWith(['burgundy', 'burgundy'])]
    #[TestWith(['ivory-pearl', 'ivory-pearl'])]
    #[TestWith(['lavender', 'lavender'])]
    #[TestWith(['botanical-sage', 'botanical-sage'])]
    #[TestWith(['peach', 'peach'])]
    #[TestWith(['mocha', 'mocha'])]
    #[TestWith(['senja', 'senja'])]
    #[TestWith(['onyx', 'onyx'])]
    #[TestWith(['ruby-velvet', 'burgundy'])]
    #[TestWith(['amethyst-vip', 'lavender'])]
    #[TestWith(['sage', 'botanical-sage'])]
    #[TestWith(['rose', 'rose-blush'])]
    #[TestWith(['mocha-latte', 'mocha'])]
    public function test_demo_invitation_renders_expected_data_theme_attribute(string $requestedTheme, string $expectedDataTheme): void
    {
        EventSetting::getSettings();

        $response = $this->get('/demo?theme='.$requestedTheme);

        $response->assertOk();
        $response->assertSee('data-theme="'.$expectedDataTheme.'"', false);
    }

    public function test_client_generator_page_displays_selling_theme_badge(): void
    {
        $event = EventSetting::getSettings();
        $event->update([
            'slug' => 'adi-ratna',
            'theme' => 'sogan',
            'is_active' => true,
        ]);

        $response = $this->get('/generator/adi-ratna');

        $response->assertOk();
        $response->assertSeeText('Tema: Sogan Keraton');
    }

    public function test_admin_pages_display_all_selling_theme_names(): void
    {
        $admin = User::factory()->create();
        $event = EventSetting::getSettings();
        $event->update(['theme' => 'burgundy']);

        $dashboardResponse = $this->actingAs($admin)->get(route('admin.dashboard'));
        $settingsResponse = $this->actingAs($admin)->get(route('admin.settings.index'));
        $eventsIndexResponse = $this->actingAs($admin)->get(route('admin.events.index'));
        $eventsCreateResponse = $this->actingAs($admin)->get(route('admin.events.create'));
        $eventsEditResponse = $this->actingAs($admin)->get(route('admin.events.edit', $event));

        $dashboardResponse->assertOk();
        $dashboardResponse->assertSeeText('Royal Maroon');

        $settingsResponse->assertOk();
        $settingsResponse->assertSeeText('Katalog 62 Tema Undangan');
        foreach (EventSetting::themeCatalog() as $theme) {
            $settingsResponse->assertSeeText($theme['name']);
            $eventsCreateResponse->assertSeeText($theme['name']);
            $eventsEditResponse->assertSeeText($theme['name']);
        }
        $settingsResponse->assertSeeText('Sogan Keraton');
        $settingsResponse->assertSeeText('White Pearl');
        $settingsResponse->assertSeeText('French Lavender');
        $settingsResponse->assertSeeText('Black Onyx');
        $settingsResponse->assertSeeText('Senja');

        $eventsIndexResponse->assertOk();
        $eventsIndexResponse->assertSeeText('Royal Maroon');
        $eventsIndexResponse->assertSeeText('Garden Sage');

        $eventsCreateResponse->assertOk();
        $eventsCreateResponse->assertSee('optgroup label="Adat Nusantara"', false);
        $eventsCreateResponse->assertSeeText('Pendopo Biru');
        $eventsCreateResponse->assertSeeText('Sogan Keraton');
        $eventsCreateResponse->assertSeeText('Coastal Blue');

        $eventsEditResponse->assertOk();
        $eventsEditResponse->assertSeeText('Royal Maroon');
        $eventsEditResponse->assertSeeText('Modern Monochrome');
    }

    #[TestWith(['perangko'])]
    #[TestWith(['wisteria-lengkung'])]
    #[TestWith(['bianglala'])]
    #[TestWith(['sogan'])]
    #[TestWith(['burgundy'])]
    #[TestWith(['ivory-pearl'])]
    #[TestWith(['lavender'])]
    #[TestWith(['botanical-sage'])]
    #[TestWith(['rose-blush'])]
    #[TestWith(['pendopo'])]
    #[TestWith(['tenun'])]
    #[TestWith(['melati'])]
    #[TestWith(['jeruk'])]
    #[TestWith(['ombak'])]
    #[TestWith(['purnama'])]
    #[TestWith(['surat'])]
    #[TestWith(['koran'])]
    #[TestWith(['film'])]
    #[TestWith(['pita'])]
    #[TestWith(['senja'])]
    #[TestWith(['ocean'])]
    #[TestWith(['monochrome'])]
    #[TestWith(['nila'])]
    public function test_admin_can_save_new_and_updated_themes_in_studio_settings(string $themeKey): void
    {
        $admin = User::factory()->create();
        $event = EventSetting::getSettings();

        PricingPackage::seedDefaultPackages();
        $event->update(['order_total' => EventSetting::priceForTheme($themeKey)]);
        Payment::factory()->create(['event_id' => $event->id, 'amount' => $event->order_total]);

        $response = $this->actingAs($admin)->post(route('admin.settings.update'), [
            'event_id' => $event->id,
            'client_name' => 'Bima & Laras',
            'slug' => 'bima-laras',
            'groom_name' => 'Bima Pratama',
            'groom_nickname' => 'Bima',
            'groom_parents' => 'Bpk. Hendra & Ibu Sari',
            'bride_name' => 'Larasati Putri',
            'bride_nickname' => 'Laras',
            'bride_parents' => 'Bpk. Wibowo & Ibu Ratna',
            'wedding_date' => '2027-05-15',
            'akad_title' => 'Akad Nikah',
            'akad_date' => '2027-05-15',
            'akad_time' => '08.00 - 10.00 WIB',
            'akad_location' => 'Masjid Agung',
            'akad_address' => 'Jl. Merdeka No. 1',
            'reception_title' => 'Resepsi Pernikahan',
            'reception_date' => '2027-05-15',
            'reception_time' => '11.00 - 14.00 WIB',
            'reception_location' => 'Pendopo Agung',
            'reception_address' => 'Jl. Merdeka No. 1',
            'auto_delete_mode' => 'deactivate',
            'active_period_months' => 3,
            'is_active' => 1,
            'theme' => $themeKey,
            'background_type' => 'preset',
            'custom_bg_style' => 'repeat',
            'custom_bg_opacity' => 15,
            'animation_effect' => 'petals',
            'particle_density' => 35,
            'cover_overlay' => 50,
            ...($themeKey === 'nila' ? ['cover_photo_url' => ''] : []),
        ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();
        if ($themeKey === 'nila') {
            $this->get('/bima-laras')->assertOk()->assertSee('portrait-initials')->assertSee('id="gallery-grid"', false);
        }
        $this->assertDatabaseHas('event_settings', [
            'id' => $event->id,
            'theme' => $themeKey,
        ]);
    }

    public function test_admin_can_apply_each_complete_theme_without_overwriting_client_content(): void
    {
        $event = EventSetting::getSettings();
        $event->update(['background_type' => 'custom', 'custom_bg_url' => '/uploads/custom.jpg', 'music_url' => '/uploads/client.mp3']);
        $url = route('admin.settings.theme', $event);
        $this->postJson($url, ['theme' => 'pendopo'])->assertUnauthorized();
        $this->actingAs(User::factory()->create());
        $this->postJson($url, ['theme' => 'unknown'])->assertUnprocessable();
        $this->get(route('admin.events.index'))->assertOk()->assertSee(route('admin.settings.index', ['event_id' => $event->id]).'#tema');
        $this->get(route('admin.settings.index'))->assertOk()->assertSeeText('Terapkan tema');
        $this->get('/demo?theme=pendopo')->assertOk()->assertSee('const animEffect = "fireflies"', false);
        $this->assertSame('custom', $event->fresh()->background_type);
        $original = $event->fresh()->getAttributes();
        foreach (array_keys(EventSetting::themeCatalog()) as $key) {
            $this->postJson($url, ['theme' => $key, 'client_name' => 'Changed', 'music_url' => null])->assertOk();
            $preset = EventSetting::themePreset($key);
            $this->assertDatabaseHas('event_settings', ['id' => $event->id] + $preset);
            $this->assertSame(array_diff_key($original, $preset, ['updated_at' => true]),
                array_diff_key($event->fresh()->getAttributes(), $preset, ['updated_at' => true]));
        }
    }

    public function test_admin_can_create_and_update_client_event_with_new_theme(): void
    {
        $admin = User::factory()->create();

        $storeResponse = $this->actingAs($admin)->post(route('admin.events.store'), [
            'client_name' => 'Rangga & Cinta',
            'slug' => 'rangga-cinta',
            'theme' => 'ivory-pearl',
            'groom_name' => 'Rangga Saputra',
            'groom_nickname' => 'Rangga',
            'bride_name' => 'Cinta Maharani',
            'bride_nickname' => 'Cinta',
            'wedding_date' => '2027-08-21',
        ]);

        $storeResponse->assertRedirect(route('admin.events.index'));
        $this->assertDatabaseHas('event_settings', [
            'slug' => 'rangga-cinta',
            'theme' => 'ivory-pearl',
            'animation_effect' => 'bubbles',
        ]);

        $createdEvent = EventSetting::where('slug', 'rangga-cinta')->firstOrFail();

        $updateResponse = $this->actingAs($admin)->put(route('admin.events.update', $createdEvent), [
            'client_name' => 'Rangga & Cinta',
            'slug' => 'rangga-cinta',
            'theme' => 'lavender',
            'groom_name' => 'Rangga Saputra',
            'groom_nickname' => 'Rangga',
            'bride_name' => 'Cinta Maharani',
            'bride_nickname' => 'Cinta',
            'wedding_date' => '2027-08-21',
            'is_active' => 1,
        ]);

        $updateResponse->assertRedirect(route('admin.events.index'));
        $this->assertSame('lavender', $createdEvent->fresh()->theme);
        $this->assertSame('petals', $createdEvent->fresh()->animation_effect);
        $this->assertSame('French Lavender', $createdEvent->fresh()->theme_label);
    }

    public function test_admin_settings_rejects_unknown_theme_slug(): void
    {
        $admin = User::factory()->create();
        $event = EventSetting::getSettings();

        $response = $this->actingAs($admin)->post(route('admin.settings.update'), [
            'event_id' => $event->id,
            'client_name' => 'Test Client',
            'slug' => $event->slug,
            'theme' => 'cyberpunk-neon-ai',
        ]);

        $response->assertSessionHasErrors(['theme']);
        $this->assertSame('gold', $event->fresh()->theme);
    }
}
