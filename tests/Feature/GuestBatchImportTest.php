<?php

namespace Tests\Feature;

use App\Models\EventSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use PharData;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class GuestBatchImportTest extends TestCase
{
    use RefreshDatabase;

    #[TestWith(['xlsx'])]
    #[TestWith(['csv'])]
    public function test_importing_the_same_file_for_two_events_keeps_the_guests_separate(string $format): void
    {
        $first = EventSetting::getSettings();
        $second = $first->replicate();
        $second->fill(['slug' => 'tari-bayu', 'client_code' => 'TB123'])->save();
        $contents = $format === 'xlsx'
            ? $this->filledTemplate(3)->get()
            : $this->get(route('generator.template', ['slug' => $first->slug, 'format' => 'csv']))->assertOk()->streamedContent();
        $count = $format === 'xlsx' ? 2 : 5;
        foreach ([$first, $second] as $event) {
            $this->postJson(route('generator.batch', $event->slug), [
                'batch_file' => UploadedFile::fake()->createWithContent("tamu.{$format}", $contents),
            ])->assertOk()->assertJsonPath('created_count', $count)->assertJsonPath('updated_count', 0)
                ->assertJsonPath('guests.0.event_id', $event->id);
        }
        $this->assertDatabaseCount('guests', $count * 2);
    }

    public function test_template_is_downloadable_and_examples_are_never_imported(): void
    {
        $event = EventSetting::getSettings();
        $url = route('generator.template', ['slug' => $event->slug, 'format' => 'xlsx']);
        $this->get(route('generator.index', $event->slug))->assertOk()->assertSee($url)->assertSeeText('Download Template Excel');
        $response = $this->get($url)->assertDownload("template_tamu_{$event->slug}.xlsx");
        $this->postJson(route('generator.batch', $event->slug), [
            'batch_file' => UploadedFile::fake()->createWithContent('template.xlsx', file_get_contents($response->baseResponse->getFile()->getPathname())),
        ])->assertUnprocessable()->assertJsonValidationErrors('batch_file')->assertJsonPath('message', 'Isi lembar Daftar Tamu mulai baris 2. Lembar Contoh tidak diimpor.');
        $this->assertDatabaseCount('guests', 0);
    }

    public function test_excel_import_preserves_phones_and_sparse_columns_and_updates_existing_guests(): void
    {
        $event = EventSetting::getSettings();
        $url = route('generator.batch', $event->slug);
        $this->postJson($url, ['raw_batch_text' => 'Ayu,081200001111,VIP,2'])->assertOk();
        $this->postJson($url, ['event_id' => $event->id, 'batch_file' => $this->filledTemplate(3)])
            ->assertOk()->assertJsonPath('created_count', 1)->assertJsonPath('updated_count', 1)->assertJsonCount(2, 'guests');
        $this->assertDatabaseHas('guests', ['event_id' => $event->id, 'name' => 'Ayu', 'group' => 'VIP', 'phone' => '081200001111', 'pax' => 3]);
        $this->assertDatabaseHas('guests', ['event_id' => $event->id, 'name' => 'Budi & Ibu', 'phone' => '081234560000', 'group' => 'Umum', 'pax' => 1]);
        $this->assertDatabaseCount('guests', 2);
        $this->get(route('generator.index', $event->slug))->assertOk()->assertSeeText('Budi & Ibu');
    }

    public function test_invalid_row_or_corrupt_workbook_saves_nothing(): void
    {
        $url = route('generator.batch', EventSetting::getSettings()->slug);
        $this->postJson($url, ['batch_file' => $this->filledTemplate(11)])->assertUnprocessable()->assertJsonFragment(['message' => 'Jumlah Pax di baris 4 harus berupa angka 1 sampai 10.']);
        $this->postJson($url, ['batch_file' => UploadedFile::fake()->createWithContent('file.xlsx', "PK\x03\x04broken")])->assertUnprocessable();
        $this->assertDatabaseCount('guests', 0);
    }

    public function test_csv_with_bom_and_quoted_values_still_works(): void
    {
        $url = route('generator.batch', EventSetting::getSettings()->slug);
        $csv = "\xEF\xBB\xBFNama_Tamu;Nomor_WhatsApp;Kategori;Jumlah_Pax;Catatan\nDini;08123;VIP;2;\"a;b\"";
        $this->postJson($url, ['batch_file' => UploadedFile::fake()->createWithContent('tamu.csv', $csv)])->assertOk()->assertJsonPath('created_count', 1);
        $this->assertDatabaseHas('guests', ['name' => 'Dini', 'notes' => 'a;b']);
    }

    private function filledTemplate(int $pax): UploadedFile
    {
        $path = sys_get_temp_dir().'/'.bin2hex(random_bytes(10)).'.zip';
        copy(resource_path('template-tamu.xlsx'), $path);
        try {
            $zip = new PharData($path);
            $sheet = 'xl/worksheets/sheet2.xml';
            $xml = $zip[$sheet]->getContent();
            $rows = '<x:row r="2"><x:c r="A2" t="s"><x:v>0</x:v></x:c><x:c r="B2" t="inlineStr"><x:is><x:t>081234560000</x:t></x:is></x:c></x:row>'
                .'<x:row r="4"><x:c r="A4" t="inlineStr"><x:is><x:t>Ayu</x:t></x:is></x:c><x:c r="D4"><x:v>'.$pax.'</x:v></x:c></x:row>';
            $zip[$sheet] = preg_replace('~<x:row r="2".*?</x:sheetData>~s', $rows.'</x:sheetData>', $xml);
            $zip['xl/sharedStrings.xml'] = '<sst xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><si><t>Budi &amp; Ibu</t></si></sst>';

            return UploadedFile::fake()->createWithContent('tamu.xlsx', file_get_contents($path));
        } finally {
            unset($zip);
            unlink($path);
        }
    }
}
