@extends('layouts.admin')

@section('title', 'Edit Acara Klien - ' . $event->client_name)
@section('page-title', 'Edit Acara Klien')

@section('content')
<div class="panel" style="max-width: 800px; margin: 0 auto;">
    <div class="panel-header">
        <div>
            <h2 style="font-size: 1.1rem; font-weight: 700; color: #1e293b;">Edit Data Acara: {{ $event->client_name }}</h2>
            <span style="font-size: 0.8rem; color: #64748b;">Kode Klien: {{ $event->client_code ?? ('CL-' . $event->id) }}</span>
        </div>
        <div style="display: flex; gap: 0.5rem;">
            <a href="{{ route('admin.generator.index', $event->slug) }}" target="_blank" class="btn btn-secondary btn-sm">
                <span>✨</span> Buka Studio Generator
            </a>
            <a href="{{ route('admin.events.index') }}" class="btn btn-secondary btn-sm">
                Kembali
            </a>
        </div>
    </div>

    <form action="{{ route('admin.events.update', $event) }}" method="POST" style="padding: 1.5rem;">
        @csrf
        @method('PUT')

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1rem; margin-bottom: 1.25rem;">
            <div>
                <label class="form-label">Nama Acara / Label Klien *</label>
                <input type="text" name="client_name" value="{{ old('client_name', $event->client_name) }}" required class="form-control">
                @error('client_name') <small style="color: #ef4444;">{{ $message }}</small> @enderror
            </div>

            <div>
                <label class="form-label">Status Acara</label>
                <select name="is_active" class="form-control">
                    <option value="1" {{ $event->is_active ? 'selected' : '' }}>🟢 Aktif</option>
                    <option value="0" {{ !$event->is_active ? 'selected' : '' }}>🔴 Non-Aktif</option>
                </select>
            </div>
        </div>

        <div style="margin-bottom: 1.25rem;">
            <label class="form-label">Slug URL Khusus *</label>
            <input type="text" name="slug" value="{{ old('slug', $event->slug) }}" required class="form-control" onkeyup="this.value = this.value.toLowerCase().replace(/[^a-z0-9-_]/g, '-')">
            <small style="color: #64748b; font-size: 0.75rem;">URL Undangan: <code>{{ url('/') }}/<strong>{{ $event->slug }}</strong></code></small>
            @error('slug') <small style="color: #ef4444; display: block;">{{ $message }}</small> @enderror
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.25rem;">
            <div>
                <label class="form-label">Nama Mempelai Pria *</label>
                <input type="text" name="groom_name" value="{{ old('groom_name', $event->groom_name) }}" required class="form-control">
            </div>
            <div>
                <label class="form-label">Panggilan Pria *</label>
                <input type="text" name="groom_nickname" value="{{ old('groom_nickname', $event->groom_nickname) }}" required class="form-control">
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.25rem;">
            <div>
                <label class="form-label">Nama Mempelai Wanita *</label>
                <input type="text" name="bride_name" value="{{ old('bride_name', $event->bride_name) }}" required class="form-control">
            </div>
            <div>
                <label class="form-label">Panggilan Wanita *</label>
                <input type="text" name="bride_nickname" value="{{ old('bride_nickname', $event->bride_nickname) }}" required class="form-control">
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
            <div>
                <label class="form-label">Tanggal Pernikahan *</label>
                <input type="date" name="wedding_date" value="{{ old('wedding_date', $event->wedding_date) }}" required class="form-control">
            </div>
            <div>
                <label class="form-label">🎨 Tema Visual Undangan *</label>
                <select name="theme" class="form-control" required>
                    @php
                        $selectedTheme = \App\Models\EventSetting::normalizeTheme(old('theme', $event->theme ?? 'gold'));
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
            </div>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 0.75rem; border-top: 1px solid #e2e8f0; padding-top: 1.25rem;">
            <a href="{{ route('admin.events.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">
                <span>💾</span> Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
