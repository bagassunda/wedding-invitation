<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\OrderMessage;
use App\Models\EventSetting;
use App\Models\PricingPackage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderImportController extends Controller
{
    private const GROUPS = [
        'Pemesan dan desain' => ['client_name' => 'Nama pemesan', 'client_phone' => 'WhatsApp pemesan', 'package' => 'Paket dalam pesan', 'price' => 'Harga dalam pesan', 'theme' => 'Tema pilihan', 'slug' => 'Slug undangan', 'wedding_date' => 'Tanggal utama undangan'],
        'Mempelai pria' => ['groom_name' => 'Nama lengkap dan gelar', 'groom_nickname' => 'Nama panggilan', 'groom_child_order' => 'Putra ke', 'groom_parents' => 'Nama orang tua'],
        'Mempelai wanita' => ['bride_name' => 'Nama lengkap dan gelar', 'bride_nickname' => 'Nama panggilan', 'bride_child_order' => 'Putri ke', 'bride_parents' => 'Nama orang tua'],
        'Akad' => ['akad_date' => 'Tanggal akad', 'akad_time' => 'Waktu akad', 'akad_location' => 'Nama tempat', 'akad_address' => 'Alamat akad', 'akad_maps_url' => 'Google Maps akad'],
        'Resepsi' => ['reception_date' => 'Tanggal resepsi', 'reception_time' => 'Waktu resepsi', 'reception_location' => 'Nama tempat', 'reception_address' => 'Alamat resepsi', 'reception_maps_url' => 'Google Maps resepsi'],
        'Musik dan foto' => ['song_request' => 'Permintaan lagu', 'music_url' => 'Tautan musik', 'photo_link' => 'Folder foto untuk admin'],
        'Rekening dan kado' => ['bank1_name' => 'Bank 1', 'bank1_account' => 'Nomor rekening 1', 'bank1_holder' => 'Pemilik rekening 1', 'bank2_name' => 'Bank 2', 'bank2_account' => 'Nomor rekening 2', 'bank2_holder' => 'Pemilik rekening 2', 'gift_recipient_name' => 'Nama penerima kado', 'gift_recipient_phone' => 'Nomor HP penerima', 'gift_recipient_address' => 'Alamat pengiriman kado'],
        'Kutipan' => ['quote' => 'Kutipan atau ayat', 'quote_source' => 'Sumber kutipan'],
    ];

    private const REQUIRED = ['client_name', 'slug', 'theme', 'wedding_date', 'groom_name', 'groom_nickname', 'bride_name', 'bride_nickname', 'akad_date', 'reception_date'];

    private const PRIVATE_FIELDS = ['client_phone', 'package', 'price', 'song_request', 'photo_link'];

    public function index(): View
    {
        return $this->page();
    }

    public function preview(Request $request, OrderMessage $parser): View
    {
        $input = $request->validate(['message' => 'required|string|max:20000']);
        $parsed = $parser->parse($input['message']);
        $fields = $parsed['fields'];
        $warnings = $parsed['warnings'];
        if (empty(array_filter($fields))) {
            $warnings[] = 'Belum ada isian yang dikenali. Periksa format pesan atau lengkapi formulir di bawah.';
        }
        if ($fields['slug'] && EventSetting::where('slug', $fields['slug'])->exists()) {
            $warnings[] = 'Slug sudah digunakan. Periksa daftar klien untuk menghindari pesanan ganda.';
        }
        if (! empty($fields['theme'])) {
            $tier = EventSetting::themeCatalog()[$fields['theme']]['tier'];
            $package = PricingPackage::collectionPrices()->get($tier);
            if (! $package || (! empty($fields['package']) && ! in_array(Str::slug($fields['package']), [$tier, Str::slug($package->name)], true))
                || (! empty($fields['price']) && (int) preg_replace('/\D/', '', $fields['price']) !== (int) $package->promo_price)) {
                $warnings[] = 'Periksa kembali paket dan harga pesanan dengan katalog saat ini.';
            }
        }

        return $this->page($input['message'], $fields, $warnings);
    }

    /** @param array<string,string> $fields
     * @param  list<string>  $warnings
     */
    private function page(string $message = '', array $fields = [], array $warnings = []): View
    {
        return view('admin.orders.import', [
            'message' => $message, 'fields' => $fields, 'warnings' => $warnings, 'groups' => self::GROUPS,
            'required' => self::REQUIRED, 'themes' => EventSetting::groupedThemeCatalog(), 'prices' => PricingPackage::collectionPrices(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $labels = array_merge(...array_values(self::GROUPS));
        $rules = [];
        foreach ($labels as $key => $label) {
            $rules[$key] = [in_array($key, self::REQUIRED, true) ? 'required' : 'nullable', 'string', 'max:255'];
        }
        $rules['theme'] = ['required', 'string', Rule::in(array_keys(EventSetting::themeCatalog()))];
        $rules['slug'] = ['required', 'string', Rule::notIn([config('app.admin_path')]), 'max:100', 'regex:/^[a-z0-9]+(?:[-_][a-z0-9]+)*$/', 'not_regex:/^(admin|generator|login|logout|pricing|harga|promo|paket|demo|undangan|api)/', 'unique:event_settings,slug'];
        foreach (['wedding_date', 'akad_date', 'reception_date'] as $key) {
            $rules[$key] = 'required|date_format:Y-m-d';
        }
        foreach (['akad_maps_url', 'reception_maps_url', 'music_url', 'photo_link'] as $key) {
            $rules[$key] = 'nullable|string|url:http,https|max:1000';
        }
        foreach (['akad_address', 'reception_address', 'gift_recipient_address'] as $key) {
            $rules[$key] = 'nullable|string|max:500';
        }
        foreach ([1, 2] as $i) {
            $rules["bank{$i}_name"] = "nullable|required_with:bank{$i}_account,bank{$i}_holder|string|max:100";
            $rules["bank{$i}_account"] = "nullable|required_with:bank{$i}_name,bank{$i}_holder|string|max:100";
            $rules["bank{$i}_holder"] = "nullable|required_with:bank{$i}_name,bank{$i}_account|string|max:255";
        }
        $data = $request->validate($rules, [
            'required' => ':attribute wajib diisi.', 'required_with' => 'Lengkapi :attribute atau kosongkan seluruh baris rekening.',
            'slug.unique' => 'Slug sudah digunakan. Data pelanggan lama tidak diubah.',
            'slug.regex' => 'Gunakan huruf kecil, angka, tanda hubung atau garis bawah.',
            'slug.not_regex' => 'Awalan slug sudah dipakai oleh halaman sistem.',
            'url' => ':attribute harus berupa tautan lengkap http atau https.',
        ], $labels);
        $accounts = [];
        foreach ([1, 2] as $i) {
            if (! empty($data["bank{$i}_account"])) {
                $accounts[] = ['bank_name' => $data["bank{$i}_name"], 'bank_account' => $data["bank{$i}_account"], 'bank_holder' => $data["bank{$i}_holder"]];
            }
        }
        $attributes = Arr::except($data, [...self::PRIVATE_FIELDS, ...array_keys(self::GROUPS['Rekening dan kado'])]);
        $attributes += Arr::only($data, ['gift_recipient_name', 'gift_recipient_phone', 'gift_recipient_address']);
        foreach (['groom_child_order', 'groom_parents', 'bride_child_order', 'bride_parents', 'akad_time', 'akad_location', 'akad_address', 'reception_time', 'reception_location', 'reception_address'] as $key) {
            $attributes[$key] ??= '';
        }
        $event = EventSetting::create([
            ...$attributes,
            ...EventSetting::themePreset($data['theme']),
            'client_code' => 'CL-'.Str::upper(Str::random(8)),
            'order_details' => Arr::only($data, self::PRIVATE_FIELDS),
            'bank_accounts' => $accounts,
            'bank_name' => $accounts[0]['bank_name'] ?? '',
            'bank_account' => $accounts[0]['bank_account'] ?? '',
            'bank_holder' => $accounts[0]['bank_holder'] ?? '',
            'cover_photo_url' => '', 'gallery_photos' => [], 'maps_url' => null,
            'quote' => $data['quote'] ?? null, 'quote_source' => $data['quote_source'] ?? null,
            'is_active' => false,
            'order_total' => EventSetting::priceForTheme($data['theme']),
        ]);

        return redirect()->route('admin.settings.index', ['event_id' => $event->id])
            ->with('success', 'Pesanan disimpan sebagai acara nonaktif. Periksa data dan foto sebelum mencatat pelunasan di Laporan Pendapatan.');
    }
}
