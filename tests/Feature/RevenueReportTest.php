<?php

namespace Tests\Feature;

use App\Models\EventSetting;
use App\Models\Payment;
use App\Models\PricingPackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class RevenueReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_full_payment_opens_public_links_and_voiding_it_closes_them(): void
    {
        PricingPackage::seedDefaultPackages();
        $event = EventSetting::getSettings();
        $event->update(['slug' => 'bagas-mega', 'theme' => 'pendopo', 'is_active' => false,
            'auto_delete_mode' => 'delete', 'expires_at' => now()->addMonth()]);
        $this->actingAs(User::factory()->create());
        $data = ['event_id' => $event->id, 'paid_on' => '2025-02-10', 'submission_id' => (string) Str::uuid()];
        $this->post(route('admin.reports.store'), $data + ['amount' => 100000])->assertSessionHasErrors('amount');
        $this->assertFalse($event->refresh()->is_active);
        $this->assertSame(249000, $event->order_total);
        $event->update(['theme' => 'jeruk']);
        $this->assertSame(99000, $event->order_total);
        $event->update(['theme' => 'pendopo']);
        $this->assertSame(249000, $event->order_total);
        $this->get('/bagas-mega?to=Rian')->assertNotFound();
        $this->get('/undangan?event=bagas-mega')->assertNotFound();
        $this->get('/tidak-terdaftar')->assertNotFound();
        $this->postJson('/bagas-mega/wish', ['guest_name' => 'Rian', 'message' => 'Selamat', 'rsvp_status' => 'attending'])->assertNotFound();
        EventSetting::checkAndPurgeExpiredEvents();
        $this->assertModelExists($event);
        PricingPackage::collectionPrices()->get('gold')->update(['promo_price' => 999000]);
        $this->get(route('admin.reports.index'))->assertOk()->assertSee('Rp 249.000')
            ->assertDontSee('name="amount"', false)->assertDontSeeText('Isi sisa tagihan');
        $this->post(route('admin.reports.store'), $data)->assertSessionHasNoErrors();
        $this->assertTrue($event->refresh()->is_active);
        $this->assertSame(249000, (int) Payment::sole()->amount);
        $this->post(route('admin.reports.store'), array_replace($data, ['submission_id' => (string) Str::uuid()]))->assertSessionHasErrors('event_id');
        $this->get('/bagas-mega?to=Rian')->assertOk();
        $this->delete(route('admin.reports.destroy', Payment::where('submission_id', $data['submission_id'])->firstOrFail()))->assertRedirect();
        $this->assertFalse($event->refresh()->is_active);
        $this->get('/bagas-mega')->assertNotFound();
        $this->get(route('admin.events.index'))->assertOk()->assertSeeText('Pelunasan dibatalkan');
        $this->get(route('admin.reports.index'))->assertOk()->assertSeeText('Pelunasan dibatalkan')->assertSeeText('Rp 0');
        $event->updateWithActivation(['is_active' => '1']);
        $this->get('/bagas-mega')->assertNotFound();
        $event->updateWithActivation(['is_active' => '0']);
        $data['submission_id'] = (string) Str::uuid();
        $this->post(route('admin.reports.store'), $data)->assertSessionHasNoErrors();
        $this->get('/bagas-mega')->assertNotFound();
        $event->refresh()->updateWithActivation(['is_active' => 'auto']);
        $this->get('/bagas-mega')->assertOk();
        $event->updateWithActivation(['expires_at' => now()->subDay(), 'is_active' => 'auto']);
        $this->assertFalse($event->refresh()->is_active);
    }

    public function test_legacy_paid_invitation_stays_closed_until_admin_selects_automatic_activation(): void
    {
        PricingPackage::seedDefaultPackages();
        $event = EventSetting::getSettings();
        $event->update(['slug' => 'legacy-client', 'theme' => 'jeruk', 'is_active' => false, 'auto_delete_mode' => 'disabled']);
        $event->update(['order_total' => null]);
        Payment::factory()->create(['event_id' => $event->id, 'amount' => 99000]);
        $this->actingAs(User::factory()->create());
        $this->get(route('admin.events.index'))->assertOk()->assertDontSeeText('Lunas')->assertDontSeeText('Sisa Rp');
        $this->get(route('admin.events.edit', $event))->assertOk()->assertSeeText('tanpa transaksi baru');
        $data = $event->only(['slug', 'theme', 'client_name', 'groom_name', 'bride_name', 'groom_nickname', 'bride_nickname']);
        $data['wedding_date'] = '2027-05-12';
        foreach (['keep', 'auto'] as $mode) {
            $this->put(route('admin.events.update', $event), $data + ['is_active' => $mode])->assertSessionHasNoErrors();
            $this->get('/legacy-client')->assertStatus($mode === 'auto' ? 200 : 404);
        }
        $this->assertDatabaseCount('payments', 1);
    }

    public function test_reports_and_payment_actions_require_admin_login(): void
    {
        $payment = Payment::factory()->create();
        $this->get(route('admin.reports.index'))->assertRedirect();
        $this->get(route('admin.reports.download'))->assertRedirect();
        $this->post(route('admin.reports.store'))->assertRedirect();
        $this->delete(route('admin.reports.destroy', $payment))->assertRedirect();
        $this->assertNotSoftDeleted($payment);
    }

    public function test_recorded_payments_count_once_per_event_and_survive_price_changes_and_event_removal(): void
    {
        $this->actingAs(User::factory()->create());
        $event = EventSetting::getSettings();
        $data = ['event_id' => $event->id, 'paid_on' => '2025-02-10', 'submission_id' => (string) Str::uuid()];
        $this->get(route('admin.reports.index'))->assertOk()->assertDontSeeText($event->client_name);
        $this->post(route('admin.reports.store'), $data)->assertSessionHasErrors('event_id');
        $event->update(['slug' => 'client-one', 'client_name' => 'Ayu dan Bagas', 'theme' => 'pendopo']);
        PricingPackage::seedDefaultPackages();
        $package = PricingPackage::collectionPrices()->get('gold');
        $this->assertNotNull($package);
        $this->get(route('admin.reports.index'))->assertOk()->assertSeeText('Ayu dan Bagas')->assertSee($package->formatted_promo_price);
        foreach (range(1, 2) as $attempt) {
            $this->post(route('admin.reports.store'), $data)->assertSessionHasNoErrors()->assertRedirect(route('admin.reports.index'));
        }
        $this->assertDatabaseCount('payments', 1);
        $package->update(['promo_price' => 999000, 'name' => 'Nama terbaru']);
        $event->delete();
        $this->get(route('admin.reports.index'))->assertOk()->assertSeeText('Ayu dan Bagas')
            ->assertSeeText('Pendopo Biru')->assertDontSeeText('Nama terbaru')->assertSeeText('Rp 249.000')
            ->assertViewHas('summary', fn (Payment $summary): bool => $summary->customers === 1 && $summary->transactions === 1);
        $this->delete(route('admin.reports.destroy', Payment::first()))->assertRedirect();
        $this->get(route('admin.reports.index'))->assertOk()->assertSeeText('Rp 0')->assertSeeText('Pelunasan dibatalkan');
    }

    public function test_filtered_download_and_report_include_the_same_dates_and_ignore_cancelled_payments(): void
    {
        $this->actingAs(User::factory()->create());
        Payment::factory()->create(['paid_on' => '2025-01-31', 'client_name' => 'Di luar periode']);
        Payment::factory()->create(['paid_on' => '2025-02-01', 'amount' => 1000, 'client_name' => '=A1', 'note' => '+SUM(A1)']);
        Payment::factory()->create(['paid_on' => '2025-02-28', 'amount' => 3000, 'client_name' => 'Pelanggan kedua']);
        Payment::factory()->create(['paid_on' => '2025-02-19', 'client_name' => 'Batal'])->delete();
        $filters = ['from' => '2025-02-01', 'to' => '2025-02-28'];
        $this->get(route('admin.reports.index', $filters))->assertOk()->assertSeeText('Rp 4.000')
            ->assertSee(route('admin.reports.download', $filters))->assertDontSeeText('Di luar periode');
        $csv = $this->get(route('admin.reports.download', $filters))->assertDownload('pendapatan-2025-02-01-2025-02-28.csv')->streamedContent();
        $this->assertStringContainsString('"Pelanggan membayar",2', $csv);
        $this->assertStringContainsString('"Pendapatan (Rp)",4000', $csv);
        $this->assertStringContainsString("'=A1", $csv);
        $this->assertStringContainsString("'+SUM(A1)", $csv);
        $this->assertStringContainsString('Pelanggan kedua', $csv);
        $this->assertStringNotContainsString('Di luar periode', $csv);
        $this->assertStringContainsString('Pelunasan dibatalkan', $csv);
    }

    public function test_invalid_dates_and_amounts_are_rejected(): void
    {
        $this->actingAs(User::factory()->create());
        $this->get(route('admin.reports.download', ['from' => '2025-02-03', 'to' => '2025-02-01']))->assertSessionHasErrors('to');
        $this->post(route('admin.reports.store'), ['amount' => 0, 'paid_on' => '2099-01-01'])->assertSessionHasErrors(['amount', 'paid_on']);
        $this->assertDatabaseCount('payments', 0);
    }
}
