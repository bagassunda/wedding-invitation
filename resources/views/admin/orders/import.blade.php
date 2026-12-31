@extends('layouts.admin')

@section('title', 'Impor Pesanan')
@section('page-title', 'Impor Pesanan')

@push('styles')
<style>
    .import-page { display:grid; gap:20px; font-size:14px; color:#17263b; }
    .import-page h2 { font-size:19px; margin:0; letter-spacing:-.025em; }
    .import-page p, .import-page small { color:#52647b; line-height:1.65; font-size:13px; }
    .import-page p { margin:5px 0; }
    .import-page .line { display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; }
    .import-box { min-width:0; padding:22px; border:1px solid #dbe3ec; border-radius:15px; background:white; }
    .import-page .layout { display:grid; grid-template-columns:minmax(0,1.6fr) minmax(240px,1fr); gap:18px; align-items:start; }
    .import-page .review { grid-template-columns:minmax(245px, .85fr) minmax(0,1.65fr); }
    .import-page .source { position:sticky; top:90px; }
    .import-page textarea { resize:vertical; line-height:1.65; }
    .import-page #message { margin:14px 0; background:#f8fafc; height:clamp(280px,47vh,600px); }
    .import-page .hint { padding:18px; background:#eaf5f0; border-radius:14px; color:#185541; }
    .import-page .hint p { color:#335d51; margin:10px 0 16px; }
    .import-page .review-form { display:grid; gap:14px; min-width:0; }
    .import-page .field-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(min(100%,190px),1fr)); gap:14px; }
    .import-page .wide { grid-column:1/-1; }
    .import-page label { display:grid; gap:6px; font-size:13px; font-weight:600; min-width:0; }
    .import-page .form-control { min-width:0; }
    .import-page .invalid { color:#b42338; font-size:12px; }
    .import-page .notice { background:#fff7e5; color:#764812; line-height:1.6; padding:14px 18px; border-radius:12px; overflow-wrap:anywhere; }
    .import-page h3 { font-size:15px; margin:0 0 16px; }
    .import-page .btn { min-height:40px; }
    .import-page .step { display:inline-grid; place-items:center; width:25px; height:25px; background:#eeedff; color:#4338ca; border-radius:50%; margin-right:6px; }
    @media(max-width:1000px) {
        .import-page .layout { grid-template-columns:minmax(0,1fr); }
        .import-page .source { position:static; }
        .import-page .review #message { height:175px; }
        .import-box { padding:16px; }
    }
</style>
@endpush

@section('content')
@php
    $review = count($fields) > 0 || old('review');
@endphp
<div class="import-page">
    <div class="line">
        <div>
            <h2>Pesanan dari WhatsApp</h2>
            <p>Tempel pesan yang sudah diisi pelanggan. Periksa hasilnya sebelum membuat acara.</p>
        </div>
        <a href="{{ route('admin.whatsapp-template.index') }}" class="btn btn-secondary">Lihat format pesanan</a>
    </div>
    @if($errors->any())
        <div class="notice" role="alert">{{ $errors->first() }}</div>
    @endif
    <div class="layout {{ $review ? 'review' : '' }}">
        <form class="import-box source" method="POST" action="{{ route('admin.orders.preview') }}">
            @csrf
            <label for="message"><strong><span class="step">1</span> Pesan pelanggan</strong></label>
            <textarea class="form-control" rows="16" id="message" name="message" maxlength="20000" required placeholder="Tempel seluruh formulir, termasuk judul setiap bagian…">{{ old('message', $message) }}</textarea>
            <div class="line">
                <a href="{{ route('admin.orders.import') }}" class="btn btn-secondary">Mulai ulang</a>
                <button class="btn btn-primary">{{ $review ? 'Baca ulang pesan' : 'Isi otomatis' }}</button>
            </div>
            @if($review)
                <small>Membaca ulang pesan mengganti koreksi yang belum disimpan.</small>
            @endif
        </form>
        @if(!$review)
            <aside class="hint">
                <h3>Gunakan format Janjiarsa</h3>
                <p>Sertakan judul Mempelai Pria dan Mempelai Wanita agar nama tidak tertukar. Pertahankan juga judul Akad dan Resepsi.</p>
                <strong>Contoh tanggal</strong>
                <p>Sabtu, 17 Juli 2027 atau 17/07/2027</p>
                <strong>Contoh format rekening</strong>
                <p>Nama bank - Nomor rekening - Pemilik</p>
                <strong>Setelah impor</strong>
                <p>Acara disimpan nonaktif. Pembayaran dicatat terpisah di Laporan Pendapatan.</p>
            </aside>
        @else
            <form class="review-form" method="POST" action="{{ route('admin.orders.store') }}">
                @csrf
                <input type="hidden" name="review" value="1">
                <input type="hidden" name="message" value="{{ old('message', $message) }}">
                <div id="review">
                    <h2><span class="step">2</span> Periksa hasil impor</h2>
                    <p>Kolom bertanda * wajib diisi. Periksa kembali rekening dan tautan sebelum menyimpan.</p>
                </div>
                @if($warnings)
                    <div class="notice" role="status">
                        @foreach($warnings as $warning)<div>{{ $warning }}</div>@endforeach
                    </div>
                @endif
                @foreach($groups as $title => $items)
                    <section class="import-box">
                        <h3>{{ $title }}</h3>
                        <div class="field-grid">
                            @foreach($items as $key => $label)
                                @php
                                    $value = old($key, $fields[$key] ?? '');
                                    $mandatory = in_array($key, $required, true);
                                    $long = str_ends_with($key, '_address') || $key === 'quote';
                                    $type = str_ends_with($key, '_date') ? 'date' : (str_ends_with($key, '_url') || $key === 'photo_link' ? 'url' : 'text');
                                @endphp
                                <label @class(['wide' => $long || $key === 'theme'])>
                                    {{ $label }}{{ $mandatory ? ' *' : '' }}
                                    @if($key === 'theme')
                                        <select name="theme" class="form-control" required>
                                            <option value="">Pilih tema pelanggan</option>
                                            @foreach($themes as $group => $collection)
                                                <optgroup label="{{ $group }}">
                                                    @foreach($collection as $item)
                                                        <option value="{{ $item['key'] }}" @selected($value === $item['key'])>{{ $item['name'] }} · {{ ucfirst($item['tier']) }} · {{ $prices->get($item['tier'])?->formatted_promo_price ?? 'Harga belum tersedia' }}</option>
                                                    @endforeach
                                                </optgroup>
                                            @endforeach
                                        </select>
                                    @elseif($long)
                                        <textarea name="{{ $key }}" rows="2" class="form-control">{{ $value }}</textarea>
                                    @else
                                        <input class="form-control" type="{{ $type }}" name="{{ $key }}" value="{{ $value }}" @required($mandatory)>
                                    @endif
                                    @error($key)<span class="invalid">{{ $message }}</span>@enderror
                                </label>
                            @endforeach
                        </div>
                        @if($loop->first)
                            <p>Tanggal utama mengikuti akad jika tidak disebutkan. Tema otomatis mengatur tampilan dan animasi.</p>
                        @elseif(isset($items['photo_link']))
                            <p>Folder foto dan judul lagu disimpan untuk admin. Unggah foto melalui Pengaturan Acara.</p>
                        @endif
                    </section>
                @endforeach
                <div class="import-box line">
                    <small>Undangan belum aktif dan tidak ada pembayaran yang dicatat.</small>
                    <button class="btn btn-primary">Simpan sebagai draf</button>
                </div>
            </form>
        @endif
    </div>
</div>
@endsection
