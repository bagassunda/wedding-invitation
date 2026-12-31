<?php

namespace Tests\Feature;

use App\Models\PricingPackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PricingManagementTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, mixed> */
    private function packageData(): array
    {
        return [
            'name' => 'Paket Taman',
            'original_price' => 150000,
            'promo_price' => 127500,
            'theme_tiers' => ['bronze'],
            'features_text' => "Xpress\n✓ Musik\nx Video",
            'whatsapp_message_template' => 'Pesan {nama} {harga} {tema}',
            'is_active' => 1,
            'is_popular' => 0,
        ];
    }

    public function test_admin_package_drives_public_cards_order_message_and_review_choices(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('admin.pricing.packages.store'), $this->packageData())
            ->assertSessionHasNoErrors()->assertRedirect(route('admin.pricing.index'));

        $package = PricingPackage::sole();
        $this->assertFalse($package->is_popular);
        $this->assertSame('paket-taman', $package->code);
        $this->assertNull($package->features);
        $this->get('/')->assertOk()->assertSeeText('19 tema')->assertDontSeeText('Xpress')
            ->assertSeeText('Revisi bebas hingga 3x')->assertSee('Pesan+Paket+Taman+Rp+127.500+Zaitun')
            ->assertSee('<option value="Paket Taman">', false);
        $this->get(route('admin.pricing.index'))->assertOk()->assertSeeText('19 tema');
        $this->get(route('admin.testimonials.index'))->assertOk()->assertSeeText('Paket Taman');

        $this->put(route('admin.pricing.packages.update', $package), [
            ...$this->packageData(), 'name' => 'Paket Baru', 'promo_price' => 120000,
            'features_text' => '', 'theme_tiers' => ['silver'],
        ])->assertSessionHasNoErrors()->assertRedirect();
        $this->get('/')->assertOk()->assertSee('Pesan+Paket+Baru+Rp+120.000+Melati')
            ->assertSeeText('19 tema')->assertDontSeeText('Paket Taman')->assertDontSeeText('Xpress');
    }

    public function test_admin_prevents_overlapping_prices_and_previews_packages_in_public_order(): void
    {
        $this->actingAs(User::factory()->create());
        $url = route('admin.pricing.packages.store');
        $this->post($url, [...$this->packageData(), 'order_position' => 2])->assertSessionHasNoErrors();
        $package = PricingPackage::sole();
        $data = $this->packageData();
        unset($data['theme_tiers']);
        $this->put(route('admin.pricing.packages.update', $package), $data)
            ->assertSessionHasErrors('theme_tiers');
        $second = [...$this->packageData(), 'name' => 'Paket Anggrek', 'order_position' => 1];
        $this->post($url, $second)->assertSessionHasErrors('theme_tiers');
        $this->post($url, [...$second, 'theme_tiers' => ['silver', 'gold']])->assertSessionHasErrors('theme_tiers');
        $this->post($url, [...$second, 'theme_tiers' => ['gold']])->assertSessionHasNoErrors();
        $this->get(route('admin.whatsapp-template.index'))->assertOk()
            ->assertSeeTextInOrder(['Paket Anggrek', 'Paket Taman'])->assertSee('Rp 127.500');
        $this->get('/')->assertOk()->assertSeeTextInOrder(['Paket Anggrek', 'Paket Taman']);
    }

    public function test_each_design_has_one_price_and_only_the_selected_theme_in_its_order(): void
    {
        PricingPackage::seedDefaultPackages();
        $response = $this->get('/')->assertOk()->assertDontSeeText('Aktif 12 bulan');
        $html = $response->getContent();
        foreach (PricingPackage::collectionPrices() as $package) {
            $this->assertCount($package->code === 'gold' ? 24 : 19, $package->themeNames());
            foreach ($package->themeNames() as $theme) {
                $this->assertSame(1, substr_count($html, 'data-package="'.e($theme.' · '.$package->name.' · '.$package->formatted_promo_price).'"'));
                $response->assertSee('Pilihan Tema: '.$theme."\n");
            }
        }
        $this->assertSame(62, substr_count($html, 'class="design-order"'));
        $this->assertSame(3, substr_count($html, 'Revisi bebas hingga 3x</p>'));
        $response->assertSeeText('Revisi bebas hingga 3x untuk semua paket')
            ->assertDontSee('feat-list')->assertDontSeeText('Revisi Bebas Tanpa Batas');
        $this->actingAs(User::factory()->create())->get(route('admin.pricing.index'))
            ->assertOk()->assertSeeText('Revisi bebas hingga 3x')
            ->assertDontSee('name="description"', false)->assertDontSee('name="features_text"', false);
    }

    public function test_hidden_and_deleted_packages_are_not_recreated_by_page_visits(): void
    {
        $this->actingAs(User::factory()->create())->post(route('admin.pricing.packages.store'), [
            ...$this->packageData(), 'is_active' => 0,
        ])->assertSessionHasNoErrors();

        $this->get('/')->assertOk()->assertDontSeeText('Paket Taman')->assertSeeText('Belum ada paket aktif');
        $this->assertDatabaseCount('pricing_packages', 1);
        $this->get(route('admin.whatsapp-template.index'))->assertOk()->assertSeeText('Belum ada paket aktif');
        $this->get(route('admin.pricing.index'))->assertOk()->assertSeeText('Paket Taman');
        $this->delete(route('admin.pricing.packages.destroy', PricingPackage::sole()))->assertRedirect();
        $this->get(route('admin.pricing.index'))->assertOk();
        $this->get('/')->assertOk();
        $this->assertDatabaseCount('pricing_packages', 0);
    }

    public function test_admin_rejects_duplicate_generated_codes_and_unknown_collections(): void
    {
        $this->actingAs(User::factory()->create());
        $url = route('admin.pricing.packages.store');
        $this->post($url, $this->packageData())->assertSessionHasNoErrors();
        $this->post($url, [...$this->packageData(), 'theme_tiers' => ['unknown']])
            ->assertSessionHasErrors(['code', 'theme_tiers.0']);
        $this->assertDatabaseCount('pricing_packages', 1);
    }

    public function test_public_review_accepts_only_available_package_names_or_no_package(): void
    {
        $review = ['names' => 'Rio dan Lia', 'rating' => 4, 'message' => 'Bagus'];
        $this->postJson(route('pricing.testimonial'), [...$review, 'package_used' => 'Paket Lama'])
            ->assertJsonValidationErrors('package_used');
        $this->postJson(route('pricing.testimonial'), $review)->assertOk();
        $this->assertDatabaseHas('testimonials', ['package_used' => null]);
    }
}
