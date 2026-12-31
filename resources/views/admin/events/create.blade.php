@extends('layouts.admin')

@section('title', 'Tambah Acara / Klien Baru')
@section('page-title', 'Tambah Acara Pernikahan Klien')

@section('content')
<div class="panel" style="max-width: 800px; margin: 0 auto;">
    <div class="panel-header">
        <h2 style="font-size: 1.1rem; font-weight: 700; color: #1e293b;">Formulir Pasangan Pengantin / Klien Baru</h2>
        <a href="{{ route('admin.events.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    <form action="{{ route('admin.events.store') }}" method="POST" style="padding: 1.5rem;">
        @csrf

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.25rem;">
            <div>
                <label class="form-label">Nama Acara / Label Klien *</label>
                <input type="text" name="client_name" value="{{ old('client_name') }}" required placeholder="Contoh: Pernikahan Budi & Ani" class="form-control">
                @error('client_name') <small style="color: #ef4444;">{{ $message }}</small> @enderror
            </div>

            <div>
                <label class="form-label">Slug URL Khusus *</label>
                <input type="text" name="slug" value="{{ old('slug') }}" required placeholder="Contoh: budi-ani" class="form-control" onkeyup="this.value = this.value.toLowerCase().replace(/[^a-z0-9-_]/g, '-')">
                <small style="color: #64748b; font-size: 0.75rem;">URL Undangan: <code>domain.com/<strong>budi-ani</strong></code></small>
                @error('slug') <small style="color: #ef4444; display: block;">{{ $message }}</small> @enderror
            </div>
        </div>

        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 1.25rem; margin-bottom: 1.25rem;">
            <h3 style="font-size: 0.95rem; font-weight: 700; color: #334155; margin-bottom: 1rem;">🤵 Data Mempelai Pria</h3>
            
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                <div>
                    <label class="form-label">Nama Lengkap & Gelar Pria *</label>
                    <input type="text" name="groom_name" value="{{ old('groom_name') }}" required placeholder="Budi Santoso, S.T." class="form-control">
                </div>
                <div>
                    <label class="form-label">Nama Panggilan *</label>
                    <input type="text" name="groom_nickname" value="{{ old('groom_nickname') }}" required placeholder="Budi" class="form-control">
                </div>
            </div>

            <div>
                <label class="form-label">Nama Orang Tua Mempelai Pria</label>
                <input type="text" name="groom_parents" value="{{ old('groom_parents') }}" placeholder="Bpk. Joko & Ibu Sri" class="form-control">
            </div>
        </div>

        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 1.25rem; margin-bottom: 1.25rem;">
            <h3 style="font-size: 0.95rem; font-weight: 700; color: #334155; margin-bottom: 1rem;">👰 Data Mempelai Wanita</h3>
            
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                <div>
                    <label class="form-label">Nama Lengkap & Gelar Wanita *</label>
                    <input type="text" name="bride_name" value="{{ old('bride_name') }}" required placeholder="Ani Rahmawati, S.Ked" class="form-control">
                </div>
                <div>
                    <label class="form-label">Nama Panggilan *</label>
                    <input type="text" name="bride_nickname" value="{{ old('bride_nickname') }}" required placeholder="Ani" class="form-control">
                </div>
            </div>

            <div>
                <label class="form-label">Nama Orang Tua Mempelai Wanita</label>
                <input type="text" name="bride_parents" value="{{ old('bride_parents') }}" placeholder="Bpk. Suryo & Ibu Endang" class="form-control">
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.25rem;">
            <div>
                <label class="form-label">Tanggal Pernikahan *</label>
                <input type="date" name="wedding_date" value="{{ old('wedding_date', date('Y-m-d', strtotime('+3 months'))) }}" required class="form-control">
            </div>
            <div>
                <label class="form-label">Lokasi / Gedung Resepsi</label>
                <input type="text" name="reception_location" value="{{ old('reception_location') }}" placeholder="Grand Ballroom Hotel Aston" class="form-control">
            </div>
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label class="form-label">🎨 Tema Visual Undangan *</label>
            <select name="theme" class="form-control" required>
                @php
                    $selectedTheme = \App\Models\EventSetting::normalizeTheme(old('theme', 'gold'));
                @endphp
                @php($collectionPrices = \App\Models\PricingPackage::collectionPrices())
                @foreach($themeOptions as $groupName => $themes)
                    <optgroup label="{{ $groupName }}">
                        @foreach($themes as $themeMeta)
                            <option value="{{ $themeMeta['key'] }}" {{ $selectedTheme === $themeMeta['key'] ? 'selected' : '' }}>
                                {{ $themeMeta['name'] }} — {{ ucfirst($themeMeta['tier']) }} · {{ $collectionPrices->get($themeMeta['tier'])?->formatted_promo_price ?? 'Belum dijual' }}
                            </option>
                        @endforeach
                    </optgroup>
                @endforeach
            </select>
            <small style="color: #64748b; font-size: 0.75rem;">Tema dapat diganti kembali kapan saja melalui menu Desain &amp; Pengaturan.</small>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 0.75rem; border-top: 1px solid #e2e8f0; padding-top: 1.25rem;">
            <a href="{{ route('admin.events.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">
                <span>💾</span> Simpan &amp; Buat Acara Klien
            </button>
        </div>
    </form>
</div>
@endsection
