<?php

namespace App\Http;

use DOMDocument;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use PharData;
use UnexpectedValueException;

class GuestImport
{
    /** @return list<array{name:string,phone:?string,group:?string,pax:?int,notes:?string}> */
    public function read(?UploadedFile $file, ?string $text): array
    {
        $excel = $file && strtolower($file->getClientOriginalExtension()) === 'xlsx';
        $rows = $excel ? $this->workbook($file) : $this->delimited($file ? $file->get() : (string) $text);
        $guests = [];
        $first = true;
        foreach ($rows as $number => $values) {
            $values = array_map('trim', $values);
            if (implode('', $values) === '') {
                continue;
            }
            if ($first) {
                $first = false;
                $headers = str_replace('_', ' ', array_map('strtolower', $values));
                if ($excel && $headers !== ['nama tamu', 'nomor whatsapp', 'kategori', 'jumlah pax', 'catatan']) {
                    $this->invalid('Gunakan judul kolom sesuai template Excel di baris pertama.');
                }
                if (in_array($headers[0], ['nama', 'nama tamu', 'name', 'guest name'], true)) {
                    continue;
                }
            }
            [$name, $phone, $group, $pax, $notes] = array_pad($values, 5, '');
            if ($name === '' || mb_strlen($name) > 255) {
                $this->invalid("Baris {$number} perlu nama tamu sepanjang 1–255 karakter.");
            }
            if ($pax !== '' && ! preg_match('/^(?:[1-9]|10)$/D', $pax)) {
                $this->invalid("Jumlah Pax di baris {$number} harus berupa angka 1 sampai 10.");
            }
            if (mb_strlen($phone) > 30 || mb_strlen($group) > 50 || mb_strlen($notes) > 500 || count($values) > 5) {
                $this->invalid("Periksa baris {$number}. Maksimal 5 kolom, 30 karakter untuk WhatsApp, 50 untuk kategori dan 500 untuk catatan.");
            }
            $guests[] = ['name' => $name, 'phone' => $phone ?: null, 'group' => $group ?: null, 'pax' => $pax === '' ? null : (int) $pax, 'notes' => $notes === '' ? null : $notes];
        }
        if (! $guests) {
            $this->invalid($excel ? 'Isi lembar Daftar Tamu mulai baris 2. Lembar Contoh tidak diimpor.' : 'Daftar tamu masih kosong.');
        }

        return $guests;
    }

    /** @return iterable<int,list<string>> */
    private function delimited(string $text): iterable
    {
        if (str_contains($text, "\0") || ! mb_check_encoding($text, 'UTF-8')) {
            $this->invalid('Gunakan file Excel .xlsx atau CSV/TXT berformat UTF-8.');
        }
        $text = preg_replace('/^\xEF\xBB\xBF/', '', str_replace(["\r\n", "\r"], "\n", $text));
        $first = explode("\n", ltrim($text), 2)[0];
        $delimiter = str_contains($first, "\t") ? "\t" : (str_contains($first, ';') ? ';' : ',');
        $stream = fopen('php://temp', 'w+');
        fwrite($stream, $text);
        rewind($stream);
        $number = 0;
        while (($row = fgetcsv($stream, separator: $delimiter, escape: '')) !== false) {
            yield ++$number => $row;
        }
        fclose($stream);
    }

    /** @return iterable<int,list<string>> */
    private function workbook(UploadedFile $file): iterable
    {
        $path = sys_get_temp_dir().'/'.bin2hex(random_bytes(16)).'.zip';
        try {
            if (file_get_contents($file->getPathname(), false, null, 0, 4) !== "PK\x03\x04") {
                throw new UnexpectedValueException;
            }
            copy($file->getPathname(), $path);
            $zip = new PharData($path);
            $sheet = $this->xml($zip, 'xl/workbook.xml');
            $id = null;
            foreach ($sheet->getElementsByTagNameNS('*', 'sheet') as $tab) {
                if ($tab->getAttribute('name') === 'Daftar Tamu') {
                    $id = $tab->getAttributeNS('http://schemas.openxmlformats.org/officeDocument/2006/relationships', 'id');
                }
            }
            $target = '';
            foreach ($this->xml($zip, 'xl/_rels/workbook.xml.rels')->getElementsByTagNameNS('*', 'Relationship') as $rel) {
                if ($rel->getAttribute('Id') === $id) {
                    $target = $rel->getAttribute('Target');
                }
            }
            if (! preg_match('~^(?:/xl/)?worksheets/(sheet\d+\.xml)$~D', $target, $match)) {
                $this->invalid('Lembar Daftar Tamu tidak ditemukan. Gunakan template Excel dari generator.');
            }
            $shared = [];
            if (isset($zip['xl/sharedStrings.xml'])) {
                foreach ($this->xml($zip, 'xl/sharedStrings.xml')->getElementsByTagNameNS('*', 'si') as $item) {
                    $shared[] = $item->textContent;
                }
            }
            $data = $this->xml($zip, 'xl/worksheets/'.$match[1]);
            foreach ($data->getElementsByTagNameNS('*', 'row') as $row) {
                $number = (int) $row->getAttribute('r');
                $values = array_fill(0, 5, '');
                foreach ($row->getElementsByTagNameNS('*', 'c') as $cell) {
                    if (! preg_match('/^([A-E])\d+$/', $cell->getAttribute('r'), $column)) {
                        continue;
                    }
                    $type = $cell->getAttribute('t');
                    if ($type === 'e' || $cell->getElementsByTagNameNS('*', 'f')->length) {
                        $this->invalid("Periksa baris {$number}. Gunakan nilai langsung tanpa rumus Excel.");
                    }
                    $value = $cell->getElementsByTagNameNS('*', 'v')->item(0)?->textContent ?? '';
                    $values[ord($column[1]) - 65] = match ($type) {
                        's' => $shared[$value] ?? throw new UnexpectedValueException,
                        'inlineStr' => $cell->getElementsByTagNameNS('*', 'is')->item(0)?->textContent ?? '',
                        default => $value,
                    };
                }
                yield $number => $values;
            }
        } catch (\RuntimeException|\BadMethodCallException|\ErrorException $exception) {
            $this->invalid('File Excel tidak dapat dibaca. Simpan ulang template sebagai .xlsx tanpa kata sandi.');
        } finally {
            unset($zip);
            if (is_file($path)) {
                unlink($path);
            }
        }
    }

    private function xml(PharData $zip, string $path): DOMDocument
    {
        if (! isset($zip[$path]) || $zip[$path]->getSize() > 8 * 1024 * 1024) {
            throw new UnexpectedValueException;
        }
        $content = $zip[$path]->getContent();
        $xml = new DOMDocument;
        if ($content === '' || str_contains($content, "\0") || stripos($content, '<!DOCTYPE') !== false ||
            ! $xml->loadXML($content, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_COMPACT)) {
            throw new UnexpectedValueException;
        }

        return $xml;
    }

    private function invalid(string $message): never
    {
        throw ValidationException::withMessages(['batch_file' => $message]);
    }
}
