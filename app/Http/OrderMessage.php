<?php

namespace App\Http;

use App\Models\EventSetting;
use Illuminate\Support\Str;

class OrderMessage
{
    /** @return array{fields: array<string,string>, warnings:list<string>} */
    public function parse(string $message): array
    {
        $fields = $warnings = [];
        $section = '';
        $previous = null;
        foreach (preg_split('/\R/u', $message) as $raw) {
            $line = trim(preg_replace('/^[^\pL\d]+(?:\s*)|\*|_+(?=\s*:)/u', '', trim($raw)));
            $line = preg_replace('/^\d+[.)]\s*/', '', $line);
            $line = preg_replace('/\(\s*contoh\s*:.*?\)/iu', '', $line);
            if ($line === '' || str_starts_with(strtolower($line), 'mohon bantu')) {
                $previous = null;

                continue;
            }
            [$label, $value] = array_pad(explode(':', $line, 2), 2, '');
            $label = Str::slug($label, ' ');
            $value = trim($value);
            $heading = match ($label) {
                'data pemesan pilihan paket', 'data pemesan', 'pemesan' => 'client',
                'data mempelai pria', 'mempelai pria', 'calon mempelai pria' => 'groom',
                'data mempelai wanita', 'mempelai wanita', 'calon mempelai wanita' => 'bride',
                'detail akad nikah', 'akad nikah', 'akad', 'detail akad' => 'akad',
                'detail resepsi pernikahan', 'resepsi pernikahan', 'detail resepsi', 'resepsi' => 'reception',
                'musik foto', 'rekening amplop digital kado opsional', 'ayat quote pilihan' => 'other',
                default => null,
            };
            if ($heading && $value === '') {
                $section = $heading;
                $previous = null;

                continue;
            }
            if (! str_contains($line, ':')) {
                if (in_array($previous, ['akad_address', 'reception_address', 'quote', 'gift_recipient_address'], true)) {
                    $fields[$previous] = trim(($fields[$previous] ?? '').' '.$line);
                }

                continue;
            }
            $key = $this->field($section, $label);
            $previous = $key;
            if ($value === '' || in_array($value, ['-', '–', '{harga}', '{nama}', '{tema}'], true)
                || str_contains(strtolower($value), 'nama bank - no. rekening')) {
                continue;
            }
            if (! $key || isset($fields[$key])) {
                $warnings[] = 'Periksa baris yang tidak dipetakan atau berulang — '.$line;

                continue;
            }
            $fields[$key] = $value;
        }

        foreach (['akad_date', 'reception_date', 'wedding_date'] as $key) {
            if (isset($fields[$key])) {
                $date = $this->date($fields[$key]);
                if (! $date) {
                    $warnings[] = 'Periksa tanggal “'.$fields[$key].'” dan isi ulang di formulir.';
                }
                $fields[$key] = $date;
            }
        }
        if (! isset($fields['wedding_date'])) {
            $fields['wedding_date'] = ($fields['akad_date'] ?? '') ?: ($fields['reception_date'] ?? '');
        }
        $names = array_filter([$fields['groom_nickname'] ?? '', $fields['bride_nickname'] ?? '']);
        $fields['client_name'] ??= implode(' & ', $names);
        $fields['slug'] = Str::slug($fields['slug'] ?? implode('-', $names));

        if (isset($fields['theme'])) {
            $requested = Str::slug($fields['theme']);
            $fields['theme'] = '';
            foreach (EventSetting::themeCatalog() as $key => $meta) {
                if ($requested === Str::slug($meta['name']) || in_array($requested, EventSetting::themeAliases()[$key] ?? [$key], true)) {
                    $fields['theme'] = $key;
                    break;
                }
            }
            if (! $fields['theme']) {
                $warnings[] = 'Tema “'.$requested.'” tidak dikenali. Pilih tema dari katalog.';
            }
        }
        foreach ([1, 2] as $index) {
            $key = 'bank'.$index;
            if (! isset($fields[$key])) {
                continue;
            }
            $parts = preg_split('/\s*(?:[|–—]|\s-\s)\s*/u', trim($fields[$key], ' []'), 3);
            if (count($parts) !== 3 && preg_match('/^(.+?)-([\d +]+)-(.+)$/', $fields[$key], $match)) {
                $parts = array_slice($match, 1);
            }
            if (count($parts) !== 3) {
                $warnings[] = 'Lengkapi rincian rekening '.$index.' dari pesan asli — '.$fields[$key];

                continue;
            }
            [$fields[$key.'_name'], $fields[$key.'_account'], $fields[$key.'_holder']] = $parts;
        }
        if (isset($fields['gift_recipient_address']) && ! isset($fields['gift_recipient_phone'])
            && preg_match('/(?:\+?62|0)8[\d .-]{7,16}\d$/', $fields['gift_recipient_address'], $phone)) {
            $fields['gift_recipient_phone'] = $phone[0];
            $fields['gift_recipient_address'] = preg_replace('/(?:[\s,\/|–-]|no\.?\s*hp|telp|wa|:)+$/iu', '', substr($fields['gift_recipient_address'], 0, -strlen($phone[0])));
        }
        if (isset($fields['song_request']) && preg_match('~https?://\S+~i', $fields['song_request'], $url)) {
            $fields['music_url'] = $url[0];
        }

        return ['fields' => $fields, 'warnings' => array_values(array_unique($warnings))];
    }

    private function field(string $section, string $label): ?string
    {
        $person = in_array($section, ['groom', 'bride'], true) ? $section : null;
        $event = in_array($section, ['akad', 'reception'], true) ? $section : null;

        return match ($label) {
            'nama pemesan', 'nama klien', 'nama customer' => 'client_name',
            'no whatsapp', 'whatsapp', 'nomor whatsapp', 'no wa', 'nomor wa', 'no hp' => 'client_phone',
            'pilihan paket', 'paket', 'nama paket' => 'package',
            'harga', 'harga paket' => 'price',
            'tema', 'nama tema', 'pilihan tema', 'tema undangan' => 'theme',
            'custom link slug yang diinginkan', 'slug', 'link undangan', 'custom link' => 'slug',
            'nama lengkap gelar','nama lengkap dan gelar','nama lengkap','nama' => $person ? $person.'_name' : null,
            'nama panggilan','panggilan' => $person ? $person.'_nickname' : null,
            'putra ke' => 'groom_child_order',
            'putri ke' => 'bride_child_order',
            'nama orang tua ayah ibu','nama orang tua','orang tua' => $person ? $person.'_parents' : null,
            'nama mempelai pria','nama lengkap pria' => 'groom_name',
            'nama mempelai wanita','nama lengkap wanita' => 'bride_name',
            'panggilan pria','nama panggilan pria' => 'groom_nickname',
            'panggilan wanita','nama panggilan wanita' => 'bride_nickname',
            'tanggal pernikahan' => 'wedding_date',
            'hari tanggal','hari dan tanggal','tanggal' => $event ? $event.'_date' : null,
            'waktu pukul','waktu','jam','pukul' => $event ? $event.'_time' : null,
            'tempat nama gedung masjid','tempat gedung','tempat','lokasi','nama gedung' => $event ? $event.'_location' : null,
            'alamat lengkap','alamat' => $event ? $event.'_address' : null,
            'link google maps lokasi','link google maps','google maps','maps','link maps' => ($event ?? 'reception').'_maps_url',
            'tanggal akad' => 'akad_date',
            'tanggal resepsi' => 'reception_date',
            'judul lagu link video youtube musik latar','musik','judul lagu','lagu','link lagu' => 'song_request',
            'link google drive foto foto sampul galeri','link google drive foto','link foto','link google drive' => 'photo_link',
            'bank 1','rekening 1' => 'bank1',
            'bank 2','rekening 2' => 'bank2',
            'alamat lengkap pengiriman kado fisik no hp penerima','alamat kado' => 'gift_recipient_address',
            'nama penerima' => 'gift_recipient_name',
            'no hp penerima' => 'gift_recipient_phone',
            'kutipan','quote','ayat' => 'quote',
            'sumber kutipan' => 'quote_source',
            default => null,
        };
    }

    private function date(string $value): string
    {
        $months = ['jan', 'feb', 'mar', 'apr', 'mei', 'jun', 'jul', 'agu', 'sep', 'okt', 'nov', 'des'];
        if (preg_match('/^(\d{4})-(\d{1,2})-(\d{1,2})$/', $value, $m)) {
            [, $year, $month, $day] = $m;
        } elseif (preg_match('/\b(\d{1,2})[\s\/.-]+([a-z]+|\d{1,2})[\s\/.-]+(\d{4})\b/i', $value, $m)) {
            [, $day, $month, $year] = $m;
            if (! is_numeric($month)) {
                $prefix = strtolower(substr($month, 0, 3));
                $number = array_search($prefix === 'ags' ? 'agu' : $prefix, $months, true);
                if ($number === false) {
                    return '';
                }
                $month = $number + 1;
            }
        } else {
            return '';
        }

        return checkdate((int) $month, (int) $day, (int) $year) ? sprintf('%04d-%02d-%02d', $year, $month, $day) : '';
    }
}
