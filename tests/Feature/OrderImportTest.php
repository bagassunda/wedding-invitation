<?php

namespace Tests\Feature;

use App\Models\EventSetting;
use App\Models\PricingPackage;
use App\Models\PromoSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_import_and_public_users_cannot_import(): void
    {
        $this->get(route('admin.orders.import'))->assertRedirect();
        $this->post(route('admin.orders.preview'))->assertRedirect();
        $this->post(route('admin.orders.store'))->assertRedirect();
        $this->actingAs(User::factory()->create())->get(route('admin.orders.import'))
            ->assertOk()->assertSeeText('Isi otomatis')->assertDontSeeText('Simpan sebagai draf');
    }

    public function test_invalid_or_unknown_values_are_flagged_for_review(): void
    {
        $this->actingAs(User::factory()->create());
        $this->post(route('admin.orders.preview'), ['message' => "Tema: Belum ada\nAkad Nikah:\nHari & Tanggal: 31/02/2027\nBank 1: tidak lengkap"])
            ->assertOk()->assertSeeText('tidak dikenali')->assertSeeText('Periksa tanggal')->assertSeeText('Lengkapi rincian rekening');
        $this->post(route('admin.orders.store'), ['theme' => 'missing', 'bank1_name' => 'BRI', 'photo_link' => 'not-a-link'])
            ->assertSessionHasErrors(['theme', 'bank1_account', 'photo_link']);
        $this->assertDatabaseCount('event_settings', 0);
    }

    public function test_draft_has_no_sample_bank_account_and_public_url_is_closed_even_for_admin(): void
    {
        $this->actingAs(User::factory()->create());
        $this->post(route('admin.orders.store'), [
            'client_name' => 'Dita', 'slug' => 'rian-dita', 'theme' => 'melati', 'client_phone' => '081200001111',
            'groom_name' => 'Rian', 'groom_nickname' => 'Rian', 'bride_name' => 'Dita', 'bride_nickname' => 'Dita',
            'akad_date' => '2027-02-28', 'reception_date' => '2027-02-28', 'wedding_date' => '2027-02-28',
        ])->assertSessionHasNoErrors();
        $event = EventSetting::sole();
        $this->assertSame([], $event->bank_accounts_list);
        $this->get(route('admin.settings.index', ['event_id' => $event->id]))->assertOk()->assertSeeText('081200001111');
        $this->get('/rian-dita')->assertNotFound();
        $this->get('/undangan/rian-dita?to=Tamu')->assertNotFound();
        $this->get('/demo?event=rian-dita')->assertNotFound();
        auth()->logout();
        $this->get('/rian-dita')->assertNotFound();
        $this->get('/demo?event=rian-dita')->assertNotFound();
    }

    public function test_complete_form_can_be_reviewed_corrected_and_saved_as_an_inactive_event(): void
    {
        $this->actingAs(User::factory()->create());
        PricingPackage::seedDefaultPackages();
        $message = PricingPackage::collectionPrices()->get('gold')->renderTemplate(PromoSetting::getDefaultOrderTemplate(), 'Pendopo Biru');
        $message = strtr($message, [
            'Nama Pemesan: ' => 'Nama Pemesan: Nisa',
            'No. WhatsApp: ' => 'No. WhatsApp: 081200000001',
            'Link Google Maps Lokasi: ' => 'Link Google Maps Lokasi: https://maps.app.goo.gl/abc',
            'Link Google Drive Foto (Foto Sampul & Galeri): ' => 'Link Google Drive Foto (Foto Sampul & Galeri): https://drive.google.com/drive/folders/private',
            'Bank 1: [ Nama Bank - No. Rekening - Atas Nama ]' => 'Bank 1: BNI - 001234 - Nisa',
            'Penerima: ' => 'Penerima: Jl. Mawar 1, 081234567890',
            'Kutipan (contoh: QS. Ar-Rum: 21 atau custom quote): ' => 'Kutipan (contoh: QS. Ar-Rum: 21 atau custom quote): Untuk hari ini',
        ]);
        foreach (['Nama Lengkap & Gelar' => ['Andi Putra', 'Nisa Putri'], 'Nama Panggilan' => ['Andi', 'Nisa'], 'Hari & Tanggal' => ['Sabtu, 17 Juli 2027', '18/07/2027']] as $label => $values) {
            foreach ($values as $value) {
                $message = preg_replace('/'.preg_quote($label, '/').': (?=\n)/', $label.': '.$value, $message, 1);
            }
        }
        $preview = $this->post(route('admin.orders.preview'), ['message' => $message])->assertOk()->assertSeeText('Simpan sebagai draf');
        $this->assertDatabaseCount('event_settings', 0);
        $data = $preview->viewData('fields');
        $this->assertSame([], $preview->viewData('warnings'));
        $this->assertSame('pendopo', $data['theme']);
        $this->assertSame('andi-nisa', $data['slug']);
        $this->assertSame('2027-07-17', $data['akad_date']);
        $this->assertSame('2027-07-18', $data['reception_date']);
        $this->assertSame('081234567890', $data['gift_recipient_phone']);
        $this->assertSame('Untuk hari ini', $data['quote']);
        $data['akad_location'] = 'Masjid Melati';
        $this->post(route('admin.orders.store'), $data)->assertSessionHasNoErrors()->assertRedirect();
        $event = EventSetting::sole();
        $this->assertFalse($event->is_active);
        $this->assertSame('fireflies', $event->animation_effect);
        $this->assertSame('Masjid Melati', $event->akad_location);
        $this->assertSame('001234', $event->bank_accounts_list[0]['bank_account']);
        $this->assertSame('081200000001', $event->order_details['client_phone']);
        $this->assertArrayNotHasKey('order_details', $event->toArray());
        $this->assertDatabaseCount('payments', 0);
        $this->post(route('admin.orders.store'), $data)->assertSessionHasErrors('slug');
        $this->assertDatabaseCount('event_settings', 1);
    }
}
