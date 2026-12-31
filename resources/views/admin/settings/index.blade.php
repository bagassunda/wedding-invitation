@extends('layouts.admin')

                            <small class="form-text">Untuk Rona Peoni, Gelatin Perak, Nila Porselen, Sutra Delima, dan Serambi Hijau, kosongkan foto sampul untuk memakai inisial pasangan. Galeri tetap bisa diatur terpisah.</small>
@section('title', 'Studio Desain & Pengaturan Acara')
@section('page-title', 'Studio Desain & Pengaturan Undangan')

@section('content')
<div style="background: #fff; padding: 1.1rem 1.35rem; border-radius: 12px; border: 1px solid #e2e8f0; margin-bottom: 1.5rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; box-shadow: 0 2px 4px rgba(0,0,0,0.03);">
    <div style="display: flex; align-items: center; gap: 0.85rem;">
        <span style="font-size: 1.35rem; background: #eef2ff; padding: 0.4rem 0.6rem; border-radius: 8px;">🎨</span>
        <div>
            <strong style="font-size: 1rem; color: #1e293b; display: block;">Cari & Pilih Klien Acara Pengantin:</strong>
            <small style="color: #64748b;">Ketik nama klien, kode, atau mempelai untuk mencari & berpindah pengaturan secara instan</small>
        </div>
    </div>

    <!-- Searchable Combobox / Live Search Input -->
    <div style="display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap;">
        <div class="client-combobox-wrapper" style="position: relative; width: 340px; max-width: 100%;">
            <div style="position: relative; display: flex; align-items: center;">
                <input 
                    type="text" 
                    id="clientComboboxInput" 
                    class="form-control" 
                    style="padding-right: 2.25rem; font-weight: 600; border-color: #4f46e5; background: #f8fafc; font-size: 0.875rem;"
                    placeholder="🔍 Ketik nama / kode / mempelai..."
                    value="[{{ $setting->client_code ?? ('CL-' . $setting->id) }}] {{ $setting->client_name }}"
                    autocomplete="off"
                    onfocus="openClientCombobox()"
                    oninput="filterClientCombobox(this.value)"
                    onkeydown="handleComboboxKeydown(event)"
                >
                <button type="button" onclick="toggleClientCombobox()" style="position: absolute; right: 8px; background: none; border: none; cursor: pointer; color: #64748b; font-size: 0.75rem; padding: 4px;" title="Buka Daftar">
                    ▼
                </button>
            </div>

            <!-- Dropdown Results Panel -->
            <div id="clientComboboxDropdown" style="display: none; position: absolute; top: calc(100% + 4px); left: 0; right: 0; background: #fff; border: 1px solid #cbd5e1; border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,0.15); max-height: 280px; overflow-y: auto; z-index: 1000;">
                <div id="clientComboboxList">
                    @foreach($events as $ev)
                        <div 
                            class="client-combobox-item" 
                            data-id="{{ $ev->id }}" 
                            data-url="{{ route('admin.settings.index', ['event_id' => $ev->id]) }}"
                            data-search="{{ strtolower($ev->client_code . ' ' . $ev->client_name . ' ' . $ev->groom_nickname . ' ' . $ev->bride_nickname . ' ' . $ev->slug . ' ' . $ev->theme_label) }}"
                            onclick="selectClientComboboxItem('{{ route('admin.settings.index', ['event_id' => $ev->id]) }}')"
                            style="padding: 0.65rem 0.85rem; border-bottom: 1px solid #f1f5f9; cursor: pointer; transition: background 0.15s; {{ $setting->id === $ev->id ? 'background: #eef2ff;' : '' }}"
                        >
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <span style="font-family: monospace; font-size: 0.75rem; font-weight: 700; background: #e0e7ff; color: #4f46e5; padding: 0.15rem 0.4rem; border-radius: 4px;">
                                    {{ $ev->client_code ?? ('CL-' . $ev->id) }}
                                </span>
                                @if($setting->id === $ev->id)
                                    <span style="color: #4f46e5; font-size: 0.75rem; font-weight: 700;">✓ Aktif</span>
                                @endif
                            </div>
                            <div style="font-weight: 600; color: #1e293b; font-size: 0.875rem; margin-top: 0.2rem;">
                                {{ $ev->client_name }}
                            </div>
                            <div style="font-size: 0.75rem; color: #64748b; display: flex; justify-content: space-between; margin-top: 0.1rem;">
                                <span>{{ $ev->groom_nickname }} &amp; {{ $ev->bride_nickname }} &bull; {{ $ev->theme_label }}</span>
                                <span style="color: #c59b4e;">/{{ $ev->slug }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div id="clientComboboxEmpty" style="display: none; padding: 1.25rem; text-align: center; color: #94a3b8; font-size: 0.85rem;">
                    <p style="margin: 0 0 0.5rem 0;">Tidak ditemukan klien yang cocok.</p>
                    <a href="{{ route('admin.events.create') }}" class="btn btn-primary btn-sm" style="font-size: 0.75rem;">
                        ➕ Buat Klien Baru
                    </a>
                </div>
            </div>
        </div>

        <a href="{{ route('admin.events.create') }}" class="btn btn-primary btn-sm" title="Tambah Klien Baru">
            <span>➕</span> Klien Baru
        </a>
    </div>
</div>

<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" id="form-settings">
    @csrf
    <input type="hidden" name="event_id" value="{{ $setting->id }}">

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <span style="background: #eef2ff; color: #4f46e5; padding: 0.25rem 0.6rem; border-radius: 6px; font-size: 0.8rem; font-weight: 700; font-family: monospace;">
                {{ $setting->client_code ?? ('CL-' . $setting->id) }}
            </span>
            <strong style="font-size: 1.1rem; color: #1e293b; margin-left: 0.5rem;">{{ $setting->client_name }}</strong>
            <p style="color: #64748b; font-size: 0.85rem; margin: 0.25rem 0 0 0;">
                Kelola informasi pasangan pengantin, tanggal & lokasi acara, tema warna, efek animasi, galeri foto, dan alunan musik.
            </p>
        </div>
        <div style="display: flex; gap: 0.75rem;">
            <a href="{{ url('/' . $setting->slug) }}" target="_blank" class="btn btn-secondary">
                <span>👁️</span> Lihat Live Undangan
            </a>
            <button type="submit" class="btn btn-primary" style="padding: 0.65rem 1.5rem;">
                <span>💾</span> Simpan Perubahan
            </button>
        </div>
    </div>

    <!-- Tab Bar Builder Navigation -->
    <div class="admin-tab-nav">
        <button type="button" class="tab-btn active-tab" onclick="switchSettingTab('mempelai')" id="btn-tab-mempelai">
            <span>👰</span> Mempelai & Cover
        </button>
        <button type="button" class="tab-btn" onclick="switchSettingTab('acara')" id="btn-tab-acara">
            <span>📅</span> Waktu & Tempat
        </button>
        <button type="button" class="tab-btn" onclick="switchSettingTab('galeri')" id="btn-tab-galeri">
            <span>📸</span> Galeri Foto
        </button>
        <button type="button" class="tab-btn" onclick="switchSettingTab('kutipan')" id="btn-tab-kutipan">
            <span>📖</span> Kutipan & Amplop
        </button>
        <button type="button" class="tab-btn" onclick="switchSettingTab('tema')" id="btn-tab-tema">
            <span>🎨</span> Tema, Efek & Musik
        </button>
        <button type="button" class="tab-btn" onclick="switchSettingTab('masa-aktif')" id="btn-tab-masa-aktif">
            <span>⏳</span> Masa Aktif &amp; Auto-Delete
        </button>
    </div>

    <!-- TAB 1: MEMPELAI & FOTO FULL COVER -->
    <div id="tab-sec-mempelai" class="setting-tab-content">
        <!-- Identitas Klien & Slug URL -->
        <div class="panel" style="margin-bottom: 1.5rem;">
            <div class="panel-header">
                <h3 class="panel-title">🏷️ Identitas & URL Acara Klien</h3>
                <div style="display: flex; gap: 0.5rem;">
                    <a href="{{ url('/generator/' . $setting->slug) }}" target="_blank" class="btn btn-secondary btn-sm">
                        <span>✨</span> Generator Tamu Klien
                    </a>
                </div>
            </div>
            <div class="panel-body">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.25rem;">
                    <div class="form-group">
                        <label class="form-label">Nama / Label Acara Klien <span style="color:red;">*</span></label>
                        <input type="text" name="client_name" class="form-control" value="{{ old('client_name', $setting->client_name) }}" required placeholder="Contoh: Pernikahan Rizky & Dinda">
                        @error('client_name') <small style="color: #ef4444;">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Slug URL Undangan Klien <span style="color:red;">*</span></label>
                        <input type="text" name="slug" class="form-control" value="{{ old('slug', $setting->slug) }}" required placeholder="Contoh: rizky-dinda" onkeyup="this.value = this.value.toLowerCase().replace(/[^a-z0-9-_]/g, '-')">
                        <small style="color: #64748b; font-size: 0.75rem;">URL: <code>{{ url('/') }}/<strong>{{ $setting->slug }}</strong></code></small>
                        @error('slug') <small style="color: #ef4444; display: block;">{{ $message }}</small> @enderror
                    </div>
                </div>
            </div>
        </div>

        @if($setting->order_details !== null)
            <div class="panel">
                <div class="panel-header"><h3 class="panel-title">Rincian pesanan WhatsApp · Khusus admin</h3></div>
                <div class="panel-body" style="overflow-wrap:anywhere">
                    @foreach(['client_phone'=>'WhatsApp pemesan', 'package'=>'Paket pesanan', 'price'=>'Harga dalam pesan', 'song_request'=>'Permintaan lagu', 'photo_link'=>'Folder foto'] as $field => $label)
                        @if(!empty($setting->order_details[$field]))
                            <p><strong>{{ $label }}</strong> · {{ $setting->order_details[$field] }}</p>
                        @endif
                    @endforeach
                    <small>Harga dalam pesan tidak otomatis dicatat sebagai pembayaran.</small>
                </div>
            </div>
        @endif

        <!-- Pengaturan Foto Sampul Penuh & Thumbnail Depan -->
        <div class="panel">
            <div class="panel-header">
                <div>
                    <h3 class="panel-title">🖼️ Foto Sampul Penuh & Thumbnail Depan (Cover Photo)</h3>
                    <small style="color: #64748b;">Foto utama yang tampil memenuhi layar saat tamu pertama kali membuka surat undangan</small>
                </div>
            </div>
            <div class="panel-body">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; align-items: start;">
                    
                    <!-- Form Upload & URL Input -->
                    <div>
                        <div class="form-group">
                            <label class="form-label" style="display: flex; align-items: center; gap: 6px;">
                                <span>📤</span> Unggah File Foto Sampul Baru (Thumbnail)
                            </label>
                            <input type="file" name="cover_photo_file" id="inp-cover-file" accept="image/*" class="form-control" onchange="previewCoverUpload(event)">
                            <span class="form-text">Mendukung file format: JPG, PNG, WEBP, SVG (Maks. 5MB).</span>
                        </div>

                        <div class="form-group">
                            <label class="form-label" style="display: flex; align-items: center; gap: 6px;">
                                <span>🔗</span> Atau Masukkan Link / URL Gambar Sampul
                            </label>
                            <input type="text" name="cover_photo_url" id="inp-cover-url" class="form-control" value="{{ old('cover_photo_url', $setting->cover_photo_url) }}" placeholder="http://example.com/images/cover.jpg" oninput="updateCoverPreviewFromUrl(this.value)">
                            <span class="form-text">Diawali dengan <code>http://</code> atau <code>https://</code> atau link gambar langsung.</span>
                            <div style="margin-top: 0.5rem;">
                                <button type="button" class="btn btn-secondary btn-sm" onclick="syncCoverToCustomBg()" style="font-size: 0.75rem; display: inline-flex; align-items: center; gap: 4px;">
                                    <span>🖼️</span> Gunakan Foto Ini Juga Sebagai Background Isian Undangan
                                </button>
                            </div>
                        </div>

                        <!-- Presets Pilihan Cepat Romantis -->
                        <div style="margin-top: 1rem;">
                            <label class="form-label" style="font-size: 0.8rem; color: #475569; margin-bottom: 0.4rem;">✨ Pilihan Cepat Foto Romantis (Preset Galeri):</label>
                            <div style="display: flex; flex-wrap: wrap; gap: 0.4rem;">
                                <button type="button" class="btn btn-secondary btn-sm" style="font-size: 0.725rem; padding: 0.25rem 0.6rem;" onclick="selectCoverPreset('https://images.unsplash.com/photo-1583939003579-730e3918a45a?w=600&auto=format&fit=crop&q=80', 'Sunset Silhouette')">
                                    🌅 Sunset Silhouette
                                </button>
                                <button type="button" class="btn btn-secondary btn-sm" style="font-size: 0.725rem; padding: 0.25rem 0.6rem;" onclick="selectCoverPreset('https://images.unsplash.com/photo-1519741497674-611481863552?w=600&auto=format&fit=crop&q=80', 'Ceremony Vows')">
                                    💍 Ceremony Vows
                                </button>
                                <button type="button" class="btn btn-secondary btn-sm" style="font-size: 0.725rem; padding: 0.25rem 0.6rem;" onclick="selectCoverPreset('https://images.unsplash.com/photo-1511285560929-80b456fea0bc?w=600&auto=format&fit=crop&q=80', 'Rings & Prayers')">
                                    🤲 Rings & Prayers
                                </button>
                                <button type="button" class="btn btn-secondary btn-sm" style="font-size: 0.725rem; padding: 0.25rem 0.6rem;" onclick="selectCoverPreset('https://images.unsplash.com/photo-1520854221256-17451cc331bf?w=600&auto=format&fit=crop&q=80', 'Forever Love')">
                                    👰 Forever Love
                                </button>
                            </div>
                        </div>

                        <!-- Slider Kegelapan Overlay -->
                        <div style="margin-top: 1.25rem; padding-top: 1rem; border-top: 1px solid #f1f5f9;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                                <label class="form-label" style="margin: 0; font-size: 0.85rem;">Kegelapan Bayangan Foto (Overlay Darkness):</label>
                                <span id="overlay-text-display" style="font-weight: 700; color: #4f46e5; font-size: 0.85rem;">{{ $setting->cover_overlay ?? 50 }}%</span>
                            </div>
                            <input type="range" name="cover_overlay" id="inp-cover-overlay" min="10" max="90" step="5" value="{{ old('cover_overlay', $setting->cover_overlay ?? 50) }}" style="width: 100%; cursor: pointer;" oninput="updateCoverOverlayPreview(this.value)">
                            <small style="color: #64748b; font-size: 0.725rem;">Semakin gelap overlay, semakin jelas nama mempelai dan teks undangan dapat dibaca.</small>
                        </div>
                    </div>

                    <!-- Live Mini Mockup Preview Box -->
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 16px; padding: 1rem; display: flex; flex-direction: column; align-items: center;">
                        <span style="font-size: 0.75rem; font-weight: 700; color: #64748b; margin-bottom: 0.65rem; text-transform: uppercase; letter-spacing: 0.05em;">Live Preview Tampilan Sampul Depan</span>
                        
                        <div id="cover-mockup-frame" style="width: 220px; height: 320px; border-radius: 20px; overflow: hidden; position: relative; box-shadow: 0 12px 30px -5px rgba(0,0,0,0.3); border: 2px solid #cbd5e1; display: flex; flex-direction: column; justify-content: space-between; padding: 1.25rem 0.75rem; text-align: center; color: #fff;">
                            <!-- Full Cover Photo -->
                            <img id="preview-cover-img" src="{{ !empty($setting->cover_photo_url) ? (str_starts_with($setting->cover_photo_url, 'http') ? $setting->cover_photo_url : asset($setting->cover_photo_url)) : '' }}" alt="Preview Cover" style="position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; z-index: 1;">
                            
                            <!-- Dynamic Overlay -->
                            <div id="preview-cover-overlay" style="position: absolute; inset: 0; z-index: 2; background: linear-gradient(to bottom, rgba(0,0,0,{{ (($setting->cover_overlay ?? 50)/100) * 1.25 }}) 0%, rgba(0,0,0,{{ (($setting->cover_overlay ?? 50)/100) * 0.7 }}) 50%, rgba(0,0,0,{{ (($setting->cover_overlay ?? 50)/100) * 1.35 }}) 100%); transition: all 0.2s ease;"></div>
                            
                            <!-- Sample Header Text -->
                            <div style="position: relative; z-index: 3;">
                                <span style="font-size: 0.55rem; letter-spacing: 0.2em; text-transform: uppercase; color: #fce79f;">The Wedding Of</span>
                            </div>
                            
                            <!-- Sample Couple Names -->
                            <div style="position: relative; z-index: 3;">
                                <div style="font-family: serif; font-size: 1.25rem; font-weight: bold; color: #fff; text-shadow: 0 2px 8px rgba(0,0,0,0.8); line-height: 1.1;">
                                    <span>{{ $setting->groom_nickname }}</span>
                                    <span style="font-size: 0.85rem; display: block; opacity: 0.85;">&amp;</span>
                                    <span>{{ $setting->bride_nickname }}</span>
                                </div>
                                <span style="font-size: 0.6rem; letter-spacing: 0.15em; color: #e2e8f0; text-transform: uppercase; margin-top: 0.25rem; display: block;">
                                    {{ \Carbon\Carbon::parse($setting->wedding_date)->format('d . m . Y') }}
                                </span>
                            </div>
                            
                            <!-- Sample Button -->
                            <div style="position: relative; z-index: 3;">
                                <div style="background: rgba(255,255,255,0.9); color: #1e293b; font-size: 0.65rem; font-weight: 700; padding: 0.35rem 0.75rem; border-radius: 9999px; box-shadow: 0 4px 10px rgba(0,0,0,0.3);">
                                    💌 Buka Undangan
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Data Pasangan Pengantin -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 1.5rem;">
            <!-- Mempelai Wanita -->
            <div class="panel">
                <div class="panel-header">
                    <h3 class="panel-title" style="color: #ec4899;">👰 Mempelai Wanita (Bride)</h3>
                </div>
                <div class="panel-body">
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap & Gelar</label>
                        <input type="text" name="bride_name" class="form-control" value="{{ old('bride_name', $setting->bride_name) }}" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Nama Panggilan</label>
                            <input type="text" name="bride_nickname" class="form-control" value="{{ old('bride_nickname', $setting->bride_nickname) }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Status Anak</label>
                            <input type="text" name="bride_child_order" class="form-control" value="{{ old('bride_child_order', $setting->bride_child_order ?? 'Putri pertama dari') }}" placeholder="Putri pertama dari">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nama Orang Tua (Ayah & Ibu)</label>
                        <input type="text" name="bride_parents" class="form-control" value="{{ old('bride_parents', $setting->bride_parents) }}" placeholder="Bpk. ... & Ibu ..." required>
                    </div>
                </div>
            </div>

            <!-- Mempelai Pria -->
            <div class="panel">
                <div class="panel-header">
                    <h3 class="panel-title" style="color: #4f46e5;">🤵 Mempelai Pria (Groom)</h3>
                </div>
                <div class="panel-body">
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap & Gelar</label>
                        <input type="text" name="groom_name" class="form-control" value="{{ old('groom_name', $setting->groom_name) }}" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Nama Panggilan</label>
                            <input type="text" name="groom_nickname" class="form-control" value="{{ old('groom_nickname', $setting->groom_nickname) }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Status Anak</label>
                            <input type="text" name="groom_child_order" class="form-control" value="{{ old('groom_child_order', $setting->groom_child_order ?? 'Putra kedua dari') }}" placeholder="Putra kedua dari">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nama Orang Tua (Ayah & Ibu)</label>
                        <input type="text" name="groom_parents" class="form-control" value="{{ old('groom_parents', $setting->groom_parents) }}" placeholder="Bpk. ... & Ibu ..." required>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- TAB 2: ACARA -->
    <div id="tab-sec-acara" class="setting-tab-content" style="display: none;">
        <div class="panel">
            <div class="panel-header">
                <h3 class="panel-title">📅 Tanggal Utama & Sesi Acara</h3>
            </div>
            <div class="panel-body">
                <div class="form-group" style="max-width: 320px;">
                    <label class="form-label">Tanggal Utama Pernikahan</label>
                    <input type="date" name="wedding_date" class="form-control" value="{{ old('wedding_date', $setting->wedding_date) }}" required>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 1.5rem; margin-top: 1.5rem;">
                    <!-- Sesi 1: Akad -->
                    <div style="background: #f8fafc; padding: 1.25rem; border-radius: 12px; border: 1px solid #e2e8f0;">
                        <h4 style="font-size: 0.95rem; font-weight: 700; color: #1e293b; margin-bottom: 1rem;">🕌 Sesi 1: Akad Nikah / Pemberkatan</h4>
                        <div class="form-group">
                            <label class="form-label">Judul Sesi</label>
                            <input type="text" name="akad_title" class="form-control" value="{{ old('akad_title', $setting->akad_title) }}" required>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Tanggal</label>
                                <input type="date" name="akad_date" class="form-control" value="{{ old('akad_date', $setting->akad_date) }}" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Waktu / Jam</label>
                                <input type="text" name="akad_time" class="form-control" value="{{ old('akad_time', $setting->akad_time) }}" placeholder="08:00 - 10:00 WIB" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Nama Gedung / Tempat</label>
                            <input type="text" name="akad_location" class="form-control" value="{{ old('akad_location', $setting->akad_location) }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Alamat Lengkap</label>
                            <textarea name="akad_address" class="form-control" rows="2" required>{{ old('akad_address', $setting->akad_address) }}</textarea>
                        </div>
                        <div class="form-group" style="margin-top: 0.75rem;">
                            <label class="form-label" style="display: flex; align-items: center; gap: 6px;">
                                <span>📍</span> Link Google Maps Lokasi Akad
                            </label>
                            <input type="url" name="akad_maps_url" class="form-control" value="{{ old('akad_maps_url', $setting->akad_maps_url ?? $setting->maps_url) }}" placeholder="https://maps.google.com/...">
                            <small style="color: #64748b; font-size: 0.75rem;">Tautan navigasi Google Maps khusus untuk lokasi Akad.</small>
                        </div>
                    </div>

                    <!-- Sesi 2: Resepsi -->
                    <div style="background: #f8fafc; padding: 1.25rem; border-radius: 12px; border: 1px solid #e2e8f0;">
                        <h4 style="font-size: 0.95rem; font-weight: 700; color: #1e293b; margin-bottom: 1rem;">🎉 Sesi 2: Resepsi Pernikahan</h4>
                        <div class="form-group">
                            <label class="form-label">Judul Sesi</label>
                            <input type="text" name="reception_title" class="form-control" value="{{ old('reception_title', $setting->reception_title) }}" required>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Tanggal</label>
                                <input type="date" name="reception_date" class="form-control" value="{{ old('reception_date', $setting->reception_date) }}" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Waktu / Jam</label>
                                <input type="text" name="reception_time" class="form-control" value="{{ old('reception_time', $setting->reception_time) }}" placeholder="11:00 - 14:00 WIB" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Nama Gedung / Tempat</label>
                            <input type="text" name="reception_location" class="form-control" value="{{ old('reception_location', $setting->reception_location) }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Alamat Lengkap</label>
                            <textarea name="reception_address" class="form-control" rows="2" required>{{ old('reception_address', $setting->reception_address) }}</textarea>
                        </div>
                        <div class="form-group" style="margin-top: 0.75rem;">
                            <label class="form-label" style="display: flex; align-items: center; gap: 6px;">
                                <span>📍</span> Link Google Maps Lokasi Resepsi
                            </label>
                            <input type="url" name="reception_maps_url" class="form-control" value="{{ old('reception_maps_url', $setting->reception_maps_url ?? $setting->maps_url) }}" placeholder="https://maps.google.com/...">
                            <small style="color: #64748b; font-size: 0.75rem;">Tautan navigasi Google Maps khusus untuk lokasi Resepsi (jika berbeda dari Akad).</small>
                        </div>
                    </div>
                </div>

                <!-- Fallback maps_url for legacy compatibility -->
                <input type="hidden" name="maps_url" value="{{ old('maps_url', $setting->maps_url ?? $setting->akad_maps_url) }}">
            </div>
        </div>
    </div>

    <!-- TAB 3: GALERI FOTO -->
    <div id="tab-sec-galeri" class="setting-tab-content" style="display: none;">
        <div class="panel">
            <div class="panel-header">
                <h3 class="panel-title">📸 Galeri Foto Prewedding</h3>
                <span class="badge badge-group" id="admin-gallery-count">{{ count($setting->gallery_photos ?? []) }} Foto</span>
            </div>
            <div class="panel-body">
                <p style="color: #64748b; font-size: 0.85rem; margin-bottom: 1.25rem;">
                    Foto-foto momen bahagia Anda akan tampil dalam grid interaktif lengkap dengan fitur perbesar layar (lightbox modal).
                </p>

                <div class="form-group">
                    <label class="form-label">Tambah Foto Baru (Unggah Multi-File)</label>
                    <input type="file" name="new_gallery_files[]" multiple accept="image/*" class="form-control" onchange="handleNewGalleryUpload(event)">
                    <span class="form-text">Pilih satu atau lebih file foto (JPG, PNG, WEBP).</span>
                </div>

                <!-- Hidden input for managing JSON array -->
                <input type="hidden" name="gallery_photos_json" id="inp-gallery-json" value="{{ json_encode($setting->gallery_photos ?? []) }}">

                <div style="margin-top: 1.5rem;">
                    <label class="form-label">Daftar Foto Terpasang Saat Ini:</label>
                    <div id="admin-gallery-list" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); gap: 1rem;">
                        <!-- Rendered by JS -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- TAB 4: KUTIPAN & AMPLOP -->
    <div id="tab-sec-kutipan" class="setting-tab-content" style="display: none;">
        <!-- Kutipan Suci -->
        <div class="panel">
            <div class="panel-header">
                <h3 class="panel-title">📖 Kutipan Suci / Pesan Romantis</h3>
            </div>
            <div class="panel-body">
                <div class="form-group">
                    <label class="form-label">Rujukan / Sumber Ayat</label>
                    <input type="text" name="quote_source" class="form-control" value="{{ old('quote_source', $setting->quote_source) }}" placeholder="QS. Ar-Rum: 21">
                </div>
                <div class="form-group">
                    <label class="form-label">Isi Kutipan / Ayat</label>
                    <textarea name="quote" class="form-control" rows="3">{{ old('quote', $setting->quote) }}</textarea>
                </div>
            </div>
        </div>

        <!-- Rekening Amplop Digital (Multi-Account Support) -->
        <div class="panel">
            <div class="panel-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;">
                <div>
                    <h3 class="panel-title" style="margin: 0;">💳 Tanda Kasih / Rekening Amplop Digital</h3>
                    <small style="color: #64748b;">Tambahkan 1, 2, 3, atau lebih rekening bank / e-wallet. Setiap data otomatis menjadi kartu terpisah pada undangan tamu.</small>
                </div>
                <button type="button" onclick="addAdminBankAccount()" class="btn btn-primary btn-sm" style="display: flex; align-items: center; gap: 0.35rem; font-weight: 600;">
                    <span>➕</span> Tambah Rekening / E-Wallet
                </button>
            </div>
            <div class="panel-body">
                <div id="admin-bank-accounts-container" style="display: flex; flex-direction: column; gap: 1rem;">
                    <!-- Di-render oleh JavaScript dinamis -->
                </div>
                <input type="hidden" name="bank_accounts_json" id="inp-bank-accounts-json" value="">
            </div>
        </div>

        <!-- Kirim Kado Fisik / Alamat Pengiriman Mempelai -->
        <div class="panel">
            <div class="panel-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.5rem;">
                <div>
                    <h3 class="panel-title" style="margin: 0;">🎁 Alamat Pengiriman Kado Fisik (Physical Gift)</h3>
                    <small style="color: #64748b;">Informasi alamat bagi tamu yang ingin mengirimkan kado/bingkisan fisik via kurir atau ekspedisi.</small>
                </div>
                <span style="font-size: 0.75rem; background: #fef3c7; color: #b45309; padding: 0.2rem 0.55rem; border-radius: 6px; font-weight: 600;">
                    Opsional
                </span>
            </div>
            <div class="panel-body">
                <p style="font-size: 0.8rem; color: #64748b; margin-top: 0; margin-bottom: 1rem; background: #fffbeb; padding: 0.65rem 0.85rem; border-radius: 8px; border: 1px solid #fde68a;">
                    💡 <strong>Tips:</strong> Jika bagian ini diisi, kartu <strong>🎁 Kirim Kado Fisik</strong> otomatis muncul di undangan tamu lengkap dengan tombol <em>Salin Alamat</em> dan <em>Konfirmasi via WhatsApp</em>. Jika dikosongkan, kartu kado fisik tidak akan ditampilkan.
                </p>
                <div class="form-row" style="margin-bottom: 1rem;">
                    <div class="form-group">
                        <label class="form-label">Nama Penerima Kado</label>
                        <input type="text" name="gift_recipient_name" class="form-control" value="{{ old('gift_recipient_name', $setting->gift_recipient_name ?? ($setting->bride_nickname . ' / ' . $setting->groom_nickname)) }}" placeholder="Contoh: Adinda Larasati / Rizky Pratama">
                    </div>
                    <div class="form-group">
                        <label class="form-label">No. Telepon / WhatsApp Penerima (Untuk Kurir)</label>
                        <input type="text" name="gift_recipient_phone" class="form-control font-mono" value="{{ old('gift_recipient_phone', $setting->gift_recipient_phone) }}" placeholder="Contoh: 081234567890">
                    </div>
                </div>
                <div class="form-group" style="margin-bottom: 1rem;">
                    <label class="form-label">Alamat Lengkap Pengiriman Kado</label>
                    <textarea name="gift_recipient_address" class="form-control" rows="3" placeholder="Contoh: Jl. Mawar No. 12, RT 02/RW 05, Kel. Sukajadi, Kec. Sukajadi, Kota Bandung, Jawa Barat 40162">{{ old('gift_recipient_address', $setting->gift_recipient_address) }}</textarea>
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Catatan Tambahan / Patokan Rumah (Opsional)</label>
                    <input type="text" name="gift_notes" class="form-control" value="{{ old('gift_notes', $setting->gift_notes) }}" placeholder="Contoh: Rumah pagar hitam samping Masjid Al-Ikhlas (Titip ke satpam/pos)">
                </div>
            </div>
        </div>
    </div>

    <!-- TAB 5: TEMA, EFEK & MUSIK -->
    <div id="tab-sec-tema" class="setting-tab-content" style="display: none;">
        <!-- Palet Warna & Tema Undangan -->
        <div class="panel">
            <div class="panel-header">
                <div>
                    <h3 class="panel-title">Katalog {{ count(\App\Models\EventSetting::themeCatalog()) }} Tema Undangan</h3>
                    <small style="color: #64748b;">Klik Terapkan tema untuk langsung menyimpan desain, latar, efek dan pencahayaan sampul. Data pasangan, foto dan musik tetap sama.</small>
                </div>
            </div>
            <div class="panel-body">
                @php
                    $themeCatalog = \App\Models\EventSetting::groupedThemeCatalog();
                    $collectionPrices = \App\Models\PricingPackage::collectionPrices();
                    $activeTheme = \App\Models\EventSetting::normalizeTheme(old('theme', $setting->theme ?? 'gold'));
                @endphp
                <input type="hidden" name="theme" id="inp-theme-val" value="{{ $activeTheme }}">

                @foreach($themeCatalog as $categoryTitle => $themesList)
                    <div style="margin-bottom: 1.75rem;">
                        <h4 style="font-size: 0.95rem; font-weight: 700; color: #334155; margin-bottom: 0.85rem; padding-bottom: 0.4rem; border-bottom: 1px solid #f1f5f9; display: flex; align-items: center; justify-content: space-between;">
                            <span>{{ $categoryTitle }}</span>
                            <span style="font-size: 0.725rem; font-weight: 500; color: #94a3b8;">{{ count($themesList) }} tema</span>
                        </h4>
                        
                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 1rem;">
                            @foreach($themesList as $t)
                                @php
                                    $preset = \App\Models\EventSetting::themePreset($t['key']);
                                    $accentColor = $t['colors'][0];
                                    $bgColor = $t['colors'][1];
                                    $isSelected = ($activeTheme == $t['key']);
                                @endphp
                                <div 
                                    class="theme-choice-card {{ $isSelected ? 'selected' : '' }}" 
                                    onclick="selectThemeChoice('{{ $t['key'] }}')"
                                    id="theme-choice-{{ $t['key'] }}"
                                    data-preset="{{ json_encode($preset) }}"
                                    data-is-dark="{{ $t['is_dark'] ? 'true' : 'false' }}"
                                    data-accent="{{ $accentColor }}"
                                    data-btn-color="{{ $t['btn_color'] ?? '#fff' }}"
                                    style="background-color: {{ $bgColor }}; color: {{ $t['is_dark'] ? '#f8fafc' : '#1e293b' }}; background-image: {{ $t['motif_svg'] }}; background-repeat: repeat; background-size: 42px 42px; border-radius: 14px; padding: 1rem; border: 2px solid {{ $isSelected ? $accentColor : ($t['is_dark'] ? 'rgba(255,255,255,0.12)' : 'rgba(0,0,0,0.08)') }}; box-shadow: {{ $isSelected ? '0 10px 25px -5px ' . $accentColor . '55, 0 0 0 1px ' . $accentColor : ($t['is_dark'] ? '0 4px 12px rgba(0,0,0,0.4)' : '0 4px 10px rgba(0,0,0,0.04)') }}; transition: all 0.25s ease; position: relative; cursor: pointer; overflow: hidden;"
                                >
                                    <!-- Active Selection Badge -->
                                    <div class="theme-active-badge" id="badge-theme-{{ $t['key'] }}" style="display: {{ $isSelected ? 'flex' : 'none' }}; position: absolute; top: 4px; right: 4px; background: {{ $accentColor }}; color: {{ $t['btn_color'] ?? '#fff' }}; border-radius: 9999px; width: 24px; height: 24px; align-items: center; justify-content: center; font-size: 12px; font-weight: bold; border: 2px solid #fff; box-shadow: 0 4px 10px {{ $accentColor }}66; z-index: 5;">
                                        ✓
                                    </div>

                                    <!-- Header: Color Swatches & Tag -->
                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.65rem; position: relative; z-index: 2;">
                                        <!-- Color Swatches -->
                                        <div style="display: flex; align-items: center; gap: 4px; padding: 2px 6px; border-radius: 9999px; background: {{ $t['is_dark'] ? 'rgba(0,0,0,0.5)' : 'rgba(255,255,255,0.9)' }}; border: 1px solid {{ $t['is_dark'] ? 'rgba(255,255,255,0.15)' : 'rgba(0,0,0,0.1)' }};">
                                            @foreach($t['colors'] as $c)
                                                <span style="width: 15px; height: 15px; border-radius: 50%; background: {{ $c }}; border: 1px solid rgba(0,0,0,0.25); display: inline-block;"></span>
                                            @endforeach
                                        </div>

                                        <span style="font-size: 0.7rem; font-weight: 700; padding: 0.2rem 0.55rem; border-radius: 9999px; background: {{ $accentColor }}18; color: {{ $accentColor }}; border: 1px solid {{ $accentColor }}44;">
                                            {{ $t['tag'] }}
                                        </span>
                                        @php
                                            $tierColors = ['bronze' => '#9C6B3F', 'silver' => '#64748B', 'gold' => '#8A6B1F'];
                                            $tierColor = $tierColors[$t['tier']] ?? '#64748B';
                                        @endphp
                                        <span style="font-size: 0.62rem; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; padding: 0.2rem 0.5rem; border-radius: 9999px; background: {{ $tierColor }}14; color: {{ $tierColor }}; border: 1px solid {{ $tierColor }}55;">
                                            {{ ucfirst($t['tier']) }} · {{ $collectionPrices->get($t['tier'])?->formatted_promo_price ?? 'Belum dijual' }}
                                        </span>
                                    </div>

                                    <!-- Title & Description -->
                                    <strong style="display: block; font-size: 0.95rem; margin-bottom: 0.25rem; font-weight: 800; color: {{ $accentColor }};">
                                        {{ $t['name'] }}
                                    </strong>
                                    <p style="font-size: 0.75rem; margin: 0 0 0.65rem 0; line-height: 1.35; color: {{ $t['is_dark'] ? 'rgba(241, 245, 249, 0.85)' : '#475569' }};">
                                        {{ $t['desc'] }}
                                    </p>

                                    <!-- Motif Pattern Badge -->
                                    <div style="display: flex; align-items: center; gap: 4px; margin-bottom: 0.65rem; padding: 0.25rem 0.5rem; border-radius: 6px; font-size: 0.68rem; font-weight: 600; background: {{ $t['is_dark'] ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.03)' }}; color: {{ $t['is_dark'] ? '#cbd5e1' : '#475569' }}; border: 1px solid {{ $t['is_dark'] ? 'rgba(255,255,255,0.1)' : 'rgba(0,0,0,0.06)' }};">
                                        <span>🌸</span>
                                        <span style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">Motif: <strong style="color: {{ $accentColor }};">{{ $t['motif_name'] }}</strong></span>
                                    </div>

                                    <!-- Live Button Sample Preview -->
                                    <div style="padding-top: 0.6rem; border-top: 1px dashed {{ $t['is_dark'] ? 'rgba(255,255,255,0.18)' : 'rgba(0,0,0,0.1)' }};">
                                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.35rem;">
                                            <span style="font-size: 0.68rem; font-weight: 600; color: {{ $t['is_dark'] ? '#94a3b8' : '#64748b' }};">Desain lengkap</span>
                                            <a href="{{ url('/' . $setting->slug . '?theme=' . $t['key']) }}" target="_blank" onclick="event.stopPropagation();" style="font-size: 0.68rem; font-weight: 700; color: {{ $accentColor }}; text-decoration: underline;">
                                                👁️ Pratinjau ↗
                                            </a>
                                        </div>
                                        <button type="button" class="apply-theme" onclick="event.stopPropagation(); applyTheme(this, '{{ $t['key'] }}')" style="background: {{ $t['btn_gradient'] }}; color: {{ $t['btn_color'] }}; box-shadow: {{ $t['btn_shadow'] }}; padding: 0.42rem 0.85rem; border-radius: 3px; text-align: center; font-size: 0.68rem; font-weight: 600; letter-spacing: 0.18em; text-transform: uppercase; border: none; display: flex; align-items: center; justify-content: center; gap: 0.4rem; width:100%; cursor:pointer; min-height:38px;">
                                            Terapkan tema
                                        </button>
                                        <small role="status" style="display:block;margin-top:6px"></small>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Kustomisasi Background & Motif Isian Undangan (Custom Upload / Preset Layer) -->
        <div class="panel">
            <div class="panel-header">
                <div>
                    <h3 class="panel-title">🖼️ Kustomisasi Background &amp; Motif Isian Undangan</h3>
                    <small style="color: #64748b;">Pilih antara latar bawaan tema atau unggah gambar wallpaper / pola latar kustom buatan Anda sendiri</small>
                </div>
            </div>
            <div class="panel-body">
                <input type="hidden" name="background_type" id="inp-bg-type" value="{{ old('background_type', $setting->background_type ?? 'preset') }}">
                <input type="hidden" name="custom_bg_style" id="inp-bg-style" value="{{ old('custom_bg_style', $setting->custom_bg_style ?? 'repeat') }}">

                <!-- Mode Background Selector -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;">
                    <div 
                        class="bg-mode-card {{ ($setting->background_type ?? 'preset') === 'preset' ? 'selected' : '' }}" 
                        onclick="selectBgType('preset')" 
                        id="bg-mode-preset"
                        style="border: 2px solid {{ ($setting->background_type ?? 'preset') === 'preset' ? '#4f46e5' : '#e2e8f0' }}; border-radius: 12px; padding: 1.1rem; cursor: pointer; background: {{ ($setting->background_type ?? 'preset') === 'preset' ? '#eef2ff' : '#fff' }}; transition: all 0.2s ease; position: relative;"
                    >
                        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.4rem;">
                            <span style="font-size: 1.6rem;">🌿</span>
                            <div>
                                <strong style="font-size: 0.95rem; color: #1e293b;">Latar Bawaan Tema (Kertas Bersih)</strong>
                                <span style="display: block; font-size: 0.75rem; color: #64748b;">(Rekomendasi Bawaan)</span>
                            </div>
                        </div>
                        <p style="font-size: 0.775rem; color: #64748b; margin: 0; line-height: 1.4;">
                            Menggunakan warna kertas dan tekstur halus bawaan tema yang dipilih di atas — bersih seperti kartu undangan cetak.
                        </p>
                    </div>

                    <div 
                        class="bg-mode-card {{ ($setting->background_type ?? 'preset') === 'custom' ? 'selected' : '' }}" 
                        onclick="selectBgType('custom')" 
                        id="bg-mode-custom"
                        style="border: 2px solid {{ ($setting->background_type ?? 'preset') === 'custom' ? '#4f46e5' : '#e2e8f0' }}; border-radius: 12px; padding: 1.1rem; cursor: pointer; background: {{ ($setting->background_type ?? 'preset') === 'custom' ? '#eef2ff' : '#fff' }}; transition: all 0.2s ease; position: relative;"
                    >
                        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.4rem;">
                            <span style="font-size: 1.6rem;">🖼️</span>
                            <div>
                                <strong style="font-size: 0.95rem; color: #1e293b;">Upload Wallpaper / Motif Sendiri</strong>
                                <span style="display: block; font-size: 0.75rem; color: #4f46e5; font-weight: 600;">(Kustomisasi Bebas)</span>
                            </div>
                        </div>
                        <p style="font-size: 0.775rem; color: #64748b; margin: 0; line-height: 1.4;">
                            Unggah foto wallpaper latar, tekstur kertas, kanvas, ornamen floral khusus, atau batik pilihan Anda.
                        </p>
                    </div>
                </div>

                <!-- Kontrol Pengaturan Background Kustom (Tampil jika mode 'custom') -->
                <div id="custom-bg-controls" style="display: {{ ($setting->background_type ?? 'preset') === 'custom' ? 'block' : 'none' }}; border-top: 1px dashed #cbd5e1; padding-top: 1.5rem; margin-top: 1rem;">
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 1.5rem; align-items: start;">
                        
                        <!-- Kolom Form Upload & Gaya Tampilan -->
                        <div>
                            <div class="form-group">
                                <label class="form-label" style="display: flex; align-items: center; gap: 6px;">
                                    <span>📤</span> Unggah File Background / Pola Baru
                                </label>
                                <input type="file" name="custom_bg_file" id="inp-bg-file" accept="image/*" class="form-control" onchange="previewBgUpload(event)">
                                <span class="form-text">Mendukung format gambar: JPG, PNG, WEBP, SVG (Maks. 5MB).</span>
                            </div>

                            <div class="form-group">
                                <label class="form-label" style="display: flex; align-items: center; gap: 6px;">
                                    <span>🔗</span> Atau Masukkan Link / URL Gambar Background
                                </label>
                                <input type="text" name="custom_bg_url" id="inp-bg-url" class="form-control" value="{{ old('custom_bg_url', $setting->custom_bg_url) }}" placeholder="http://example.com/images/floral-pattern.png" oninput="updateBgPreviewFromUrl(this.value)">
                                <span class="form-text">Diawali dengan <code>http://</code> atau <code>https://</code> atau link gambar langsung.</span>
                                <div style="margin-top: 0.4rem;">
                                    <button type="button" class="btn btn-secondary btn-sm" onclick="useCoverPhotoAsBg()" style="font-size: 0.75rem; display: inline-flex; align-items: center; gap: 4px;">
                                        <span>📷</span> Pasang Foto Sampul Depan Sebagai Background Isian
                                    </button>
                                </div>
                            </div>

                            <!-- Pilihan Gaya Tampilan Background -->
                            <div class="form-group">
                                <label class="form-label" style="font-size: 0.85rem;">Gaya Tampilan Background (Background Style):</label>
                                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 0.5rem;">
                                    <button 
                                        type="button" 
                                        class="btn btn-secondary btn-sm bg-style-btn {{ ($setting->custom_bg_style ?? 'repeat') === 'repeat' ? 'btn-primary' : '' }}" 
                                        onclick="selectBgStyle('repeat')" 
                                        id="bg-style-repeat"
                                        style="font-size: 0.75rem; padding: 0.5rem 0.25rem; text-align: center;"
                                    >
                                        🔁 Pola Berulang (Tiled)
                                    </button>
                                    <button 
                                        type="button" 
                                        class="btn btn-secondary btn-sm bg-style-btn {{ ($setting->custom_bg_style ?? 'repeat') === 'cover' ? 'btn-primary' : '' }}" 
                                        onclick="selectBgStyle('cover')" 
                                        id="bg-style-cover"
                                        style="font-size: 0.75rem; padding: 0.5rem 0.25rem; text-align: center;"
                                    >
                                        🖼️ Layar Penuh (Cover)
                                    </button>
                                    <button 
                                        type="button" 
                                        class="btn btn-secondary btn-sm bg-style-btn {{ ($setting->custom_bg_style ?? 'repeat') === 'contain' ? 'btn-primary' : '' }}" 
                                        onclick="selectBgStyle('contain')" 
                                        id="bg-style-contain"
                                        style="font-size: 0.75rem; padding: 0.5rem 0.25rem; text-align: center;"
                                    >
                                        📐 Proporsional (Contain)
                                    </button>
                                </div>
                                <small id="bg-style-hint" style="color: #64748b; font-size: 0.725rem; display: block; margin-top: 0.35rem;">
                                    {{ ($setting->custom_bg_style ?? 'repeat') === 'cover' ? 'Wallpaper membentang penuh layar statis menempel di latar' : (($setting->custom_bg_style ?? 'repeat') === 'contain' ? 'Gambar berada di tengah proporsional' : 'Gambar diulang-ulang menyambung sebagai pola motif latar') }}
                                </small>
                            </div>

                            <!-- Slider Opasitas / Transparansi -->
                            <div class="form-group" style="margin-top: 1rem;">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.4rem;">
                                    <label class="form-label" style="margin: 0; font-size: 0.85rem;">Tingkat Kejelasan / Opasitas Wallpaper Background:</label>
                                    <span id="bg-opacity-display" style="font-weight: 700; color: #4f46e5; font-size: 0.85rem;">{{ $setting->custom_bg_opacity ?? 60 }}%</span>
                                </div>
                                <input type="range" name="custom_bg_opacity" id="inp-bg-opacity" min="10" max="100" step="5" value="{{ old('custom_bg_opacity', ($setting->custom_bg_opacity && $setting->custom_bg_opacity > 10) ? $setting->custom_bg_opacity : 60) }}" style="width: 100%; cursor: pointer;" oninput="updateBgOpacityPreview(this.value)">
                                <small style="color: #64748b; font-size: 0.725rem;">Disarankan 50% - 80% agar gambar wallpaper terlihat jelas dan teks tetap terbaca sangat nyaman.</small>
                            </div>

                            <!-- Pilihan Cepat Wallpaper Romantis (Presets) -->
                            <div style="margin-top: 1rem;">
                                <label class="form-label" style="font-size: 0.8rem; color: #475569; margin-bottom: 0.4rem;">✨ Preset Wallpaper Romantis Siap Pakai:</label>
                                <div style="display: flex; flex-wrap: wrap; gap: 0.4rem;">
                                    <button type="button" class="btn btn-secondary btn-sm" style="font-size: 0.725rem; padding: 0.25rem 0.6rem;" onclick="selectBgPreset('https://images.unsplash.com/photo-1518895949257-7621c3c786d7?w=600&auto=format&fit=crop&q=80', 'repeat', 15)">
                                        🌸 Vintage Floral Lace
                                    </button>
                                    <button type="button" class="btn btn-secondary btn-sm" style="font-size: 0.725rem; padding: 0.25rem 0.6rem;" onclick="selectBgPreset('https://images.unsplash.com/photo-1579783900882-c0d3dad7b119?w=600&auto=format&fit=crop&q=80', 'repeat', 15)">
                                        👑 Gold Damask Brocade
                                    </button>
                                    <button type="button" class="btn btn-secondary btn-sm" style="font-size: 0.725rem; padding: 0.25rem 0.6rem;" onclick="selectBgPreset('https://images.unsplash.com/photo-1513836279014-a89f7a76ae86?w=600&auto=format&fit=crop&q=80', 'cover', 20)">
                                        🌿 Eucalyptus Forest
                                    </button>
                                    <button type="button" class="btn btn-secondary btn-sm" style="font-size: 0.725rem; padding: 0.25rem 0.6rem;" onclick="selectBgPreset('https://images.unsplash.com/photo-1586075010923-2dd4570fb338?w=600&auto=format&fit=crop&q=80', 'cover', 15)">
                                        🕊️ Ivory Canvas Paper
                                    </button>
                                    <button type="button" class="btn btn-secondary btn-sm" style="font-size: 0.725rem; padding: 0.25rem 0.6rem;" onclick="selectBgPreset('https://images.unsplash.com/photo-1526047932273-341f2a7631f9?w=600&auto=format&fit=crop&q=80', 'repeat', 15)">
                                        🌹 Rose Petal Watercolor
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Kolom Live Preview Box -->
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 16px; padding: 1rem; display: flex; flex-direction: column; align-items: center;">
                            <span style="font-size: 0.75rem; font-weight: 700; color: #64748b; margin-bottom: 0.65rem; text-transform: uppercase; letter-spacing: 0.05em;">Live Preview Latar Belakang Kartu</span>
                            
                            <div id="bg-mockup-frame" style="width: 240px; height: 320px; border-radius: 16px; overflow: hidden; position: relative; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.15); border: 2px solid #cbd5e1; background-color: #fcfcfc; background-image: {{ !empty($setting->custom_bg_url) ? 'url(\'' . (str_starts_with($setting->custom_bg_url, 'http') ? $setting->custom_bg_url : asset($setting->custom_bg_url)) . '\')' : 'none' }}; background-repeat: {{ $setting->custom_bg_style ?? 'repeat' }}; background-size: {{ ($setting->custom_bg_style ?? 'repeat') === 'cover' ? 'cover' : (($setting->custom_bg_style ?? 'repeat') === 'contain' ? 'contain' : '60px auto') }}; background-position: center; display: flex; flex-direction: column; justify-content: space-between; padding: 1.25rem 1rem; text-align: center;">
                                
                                <!-- Card Glass Overlay Simulator -->
                                <div id="bg-mockup-card" style="background: rgba(255, 255, 255, {{ 1 - (($setting->custom_bg_opacity ?? 15) / 100) }}); border: 1px solid rgba(197, 157, 63, 0.4); border-radius: 12px; padding: 1.25rem 0.75rem; box-shadow: 0 4px 12px rgba(0,0,0,0.05); margin: auto 0;">
                                    <span style="font-size: 0.6rem; letter-spacing: 0.15em; text-transform: uppercase; color: #c59d3f; font-weight: 700; display: block; margin-bottom: 0.25rem;">🌸 Walimatul 'Ursy</span>
                                    <h4 style="font-family: serif; font-size: 1.1rem; color: #1e293b; margin: 0 0 0.4rem 0;">
                                        {{ $setting->groom_nickname }} &amp; {{ $setting->bride_nickname }}
                                    </h4>
                                    <p style="font-size: 0.68rem; color: #64748b; margin: 0 0 0.6rem 0; line-height: 1.3;">
                                        Mohon doa restu atas pernikahan kami
                                    </p>
                                    <div style="display: inline-block; background: #c59d3f; color: #fff; font-size: 0.65rem; font-weight: 600; padding: 0.25rem 0.6rem; border-radius: 9999px;">
                                        📅 {{ \Carbon\Carbon::parse($setting->wedding_date)->format('d M Y') }}
                                    </div>
                                </div>
                            </div>

                            <button type="button" class="btn btn-secondary btn-sm" style="margin-top: 0.85rem; font-size: 0.75rem; color: #ef4444;" onclick="resetCustomBg()">
                                🗑️ Hapus Background Kustom &amp; Revert ke Tema
                            </button>
                        </div>

                    </div>
                </div>

            </div>
        </div>

        <!-- Efek Animasi Melayang (Canvas 2D) -->
        <div class="panel">
            <div class="panel-header">
                <h3 class="panel-title">✨ Efek Partikel Melayang (Live Animation)</h3>
            </div>
            <div class="panel-body">
                <input type="hidden" name="animation_effect" id="inp-effect-val" value="{{ old('animation_effect', $setting->animation_effect ?? 'petals') }}">
                
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 0.85rem; margin-bottom: 1.5rem;">
                    @php
                        $effects = [
                            ['key' => 'petals', 'icon' => '🌸', 'name' => 'Kelopak Sakura', 'desc' => 'Bunga gugur melayang'],
                            ['key' => 'stardust', 'icon' => '✨', 'name' => 'Debu Emas (Stardust)', 'desc' => 'Kilau gemerlap mewah'],
                            ['key' => 'fireflies', 'icon' => '💡', 'name' => 'Kunang-Kunang', 'desc' => 'Pendar cahaya malam'],
                            ['key' => 'hearts', 'icon' => '💖', 'name' => 'Hati Romantis', 'desc' => 'Love mengapung anggun'],
                            ['key' => 'bubbles', 'icon' => '🫧', 'name' => 'Gelembung Mutiara', 'desc' => 'Pearl bubble berkilau'],
                            ['key' => 'snow', 'icon' => '❄️', 'name' => 'Kristal Salju', 'desc' => 'Butiran salju sutra'],
                            ['key' => 'confetti', 'icon' => '🎊', 'name' => 'Luxury Confetti', 'desc' => 'Pita emas selebrasi'],
                            ['key' => 'none', 'icon' => '🚫', 'name' => 'Tanpa Efek', 'desc' => 'Hanya latar polos'],
                        ];
                    @endphp

                    @foreach($effects as $fx)
                        <div class="fx-choice-card {{ ($setting->animation_effect ?? 'petals') == $fx['key'] ? 'selected' : '' }}" onclick="selectEffectChoice('{{ $fx['key'] }}')" id="fx-choice-{{ $fx['key'] }}">
                            <span style="font-size: 1.5rem; margin-right: 0.75rem;">{{ $fx['icon'] }}</span>
                            <div>
                                <strong style="font-size: 0.85rem; display: block;">{{ $fx['name'] }}</strong>
                                <small style="color: #64748b; font-size: 0.75rem;">{{ $fx['desc'] }}</small>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div style="border-top: 1px solid #f1f5f9; padding-top: 1.25rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                        <label class="form-label" style="margin: 0;">Kepadatan Partikel (Particle Density):</label>
                        <span id="density-text-display" style="font-weight: 700; color: #4f46e5; font-size: 0.85rem;">{{ $setting->particle_density ?? 35 }} Partikel</span>
                    </div>
                    <input type="range" name="particle_density" id="inp-density" min="10" max="70" step="5" value="{{ old('particle_density', $setting->particle_density ?? 35) }}" style="width: 100%; cursor: pointer;" oninput="document.getElementById('density-text-display').textContent = this.value + ' Partikel'">
                </div>
            </div>
        </div>

        <!-- Musik Latar & Auto Loop (Support YouTube & MP3) -->
        <div class="panel">
            <div class="panel-header">
                <div>
                    <h3 class="panel-title">🎶 Alunan Musik Latar (YouTube &amp; MP3 Background Audio)</h3>
                    <small style="color: #64748b;">Mendukung link video <strong>YouTube</strong>, link file audio, atau unggah file MP3 sendiri</small>
                </div>
                <div>
                    <span style="background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; padding: 0.25rem 0.65rem; border-radius: 6px; font-size: 0.75rem; font-weight: 700; display: inline-flex; align-items: center; gap: 4px;">
                        <span>▶️</span> YouTube Support
                    </span>
                </div>
            </div>
            <div class="panel-body">
                <div style="background: #eef2ff; border: 1px solid #c7d2fe; border-radius: 12px; padding: 1rem 1.25rem; margin-bottom: 1.5rem;">
                    <strong style="color: #3730a3; font-size: 0.875rem; display: flex; align-items: center; gap: 6px; margin-bottom: 0.35rem;">
                        <span>💡</span> Cara Kerja Musik YouTube di Undangan Digital:
                    </strong>
                    <p style="color: #4338ca; font-size: 0.8rem; margin: 0; line-height: 1.5;">
                        Browser memblokir musik otomatis sebelum pengguna berinteraksi. Sistem kami menyinkronkan musik YouTube agar <strong>otomatis langsung berputar saat tamu menekan tombol "💌 Buka Undangan"</strong>. Tombol piringan hitam di pojok kanan atas juga tetap bisa digunakan tamu untuk menjeda (Pause) atau memutar kembali musik kapan saja.
                    </p>
                </div>

                <!-- Input Link YouTube / URL Audio -->
                <div class="form-group" style="margin-bottom: 1.25rem;">
                    <label class="form-label" style="font-weight: 700; display: flex; justify-content: space-between; align-items: center;">
                        <span>🔴 Link YouTube / URL File Audio (MP3):</span>
                        <span id="yt-detected-badge" style="display: none; font-size: 0.75rem; color: #059669; font-weight: 600; background: #ecfdf5; border: 1px solid #a7f3d0; padding: 0.15rem 0.5rem; border-radius: 4px;">
                            ✓ Video YouTube Terdeteksi
                        </span>
                    </label>
                    <div style="position: relative;">
                        <input type="text" name="music_url" id="inp-music-url" class="form-control" value="{{ old('music_url', $setting->music_url) }}" placeholder="Contoh: https://www.youtube.com/watch?v=kYV3Fw_8Q5U atau https://youtu.be/..." oninput="handleMusicUrlInput(this.value)">
                    </div>
                    <small style="color: #64748b; font-size: 0.75rem; display: block; margin-top: 0.35rem;">
                        Mendukung semua format link YouTube: <code>https://www.youtube.com/watch?v=...</code>, <code>https://youtu.be/...</code>, YouTube Shorts, atau ID video 11 karakter.
                    </small>

                    <!-- YouTube Live Mini Preview Box -->
                    <div id="yt-preview-card" style="display: none; margin-top: 0.85rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 0.85rem; display: none; align-items: center; gap: 1rem;">
                        <img id="yt-preview-thumb" src="" alt="Thumbnail YouTube" style="width: 80px; height: 50px; object-fit: cover; border-radius: 6px; border: 1px solid #cbd5e1;">
                        <div style="flex: 1; min-width: 0;">
                            <div style="font-size: 0.8rem; font-weight: 700; color: #1e293b;" id="yt-preview-id-text">YouTube Video ID: -</div>
                            <small style="color: #64748b; font-size: 0.725rem;">Musik akan diputar di latar belakang saat tamu membuka surat undangan.</small>
                        </div>
                        <button type="button" class="btn btn-secondary btn-sm" onclick="clearMusicUrl()" style="font-size: 0.725rem; color: #ef4444;">
                            🗑️ Hapus
                        </button>
                    </div>
                </div>

                <!-- Pilihan Cepat Preset Musik Pernikahan Populer -->
                <div style="margin-bottom: 1.5rem; border-top: 1px solid #f1f5f9; padding-top: 1.25rem;">
                    <label class="form-label" style="font-size: 0.825rem; color: #475569; font-weight: 600; margin-bottom: 0.5rem;">
                        ✨ Pilihan Cepat Lagu Pernikahan Populer (1-Klik):
                    </label>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 0.6rem;">
                        <button type="button" class="btn btn-secondary btn-sm" style="text-align: left; justify-content: flex-start; padding: 0.5rem 0.75rem; font-size: 0.75rem;" onclick="setMusicPreset('https://www.youtube.com/watch?v=kYV3Fw_8Q5U', 'Janji Suci - Kahitna (Piano & Acoustic)')">
                            🎹 <strong>Janji Suci - Kahitna</strong> <span style="color: #64748b; margin-left: 4px;">(Piano Instrumental)</span>
                        </button>
                        <button type="button" class="btn btn-secondary btn-sm" style="text-align: left; justify-content: flex-start; padding: 0.5rem 0.75rem; font-size: 0.75rem;" onclick="setMusicPreset('https://www.youtube.com/watch?v=QgaTQ5-XfMM', 'A Thousand Years - Cello & Piano')">
                            🎻 <strong>A Thousand Years</strong> <span style="color: #64748b; margin-left: 4px;">(Cello &amp; Piano Cover)</span>
                        </button>
                        <button type="button" class="btn btn-secondary btn-sm" style="text-align: left; justify-content: flex-start; padding: 0.5rem 0.75rem; font-size: 0.75rem;" onclick="setMusicPreset('https://www.youtube.com/watch?v=7maJOI3QMu0', 'River Flows In You - Yiruma')">
                            🎼 <strong>River Flows In You</strong> <span style="color: #64748b; margin-left: 4px;">(Yiruma Romantic)</span>
                        </button>
                        <button type="button" class="btn btn-secondary btn-sm" style="text-align: left; justify-content: flex-start; padding: 0.5rem 0.75rem; font-size: 0.75rem;" onclick="setMusicPreset('https://www.youtube.com/watch?v=Ptk_1Dc2iPY', 'Canon in D - Pachelbel')">
                            👰 <strong>Canon in D</strong> <span style="color: #64748b; margin-left: 4px;">(Classic Royal Wedding)</span>
                        </button>
                        <button type="button" class="btn btn-secondary btn-sm" style="text-align: left; justify-content: flex-start; padding: 0.5rem 0.75rem; font-size: 0.75rem;" onclick="setMusicPreset('https://www.youtube.com/watch?v=k1tP_5H_fJ4', 'Akad - Payung Teduh (Jazz Acoustic)')">
                            🎷 <strong>Akad - Payung Teduh</strong> <span style="color: #64748b; margin-left: 4px;">(Jazz Acoustic Cover)</span>
                        </button>
                        <button type="button" class="btn btn-secondary btn-sm" style="text-align: left; justify-content: flex-start; padding: 0.5rem 0.75rem; font-size: 0.75rem;" onclick="setMusicPreset('https://www.youtube.com/watch?v=y83x7MgzWOA', 'Perfect - Ed Sheeran (Violin Cover)')">
                            🌿 <strong>Perfect - Ed Sheeran</strong> <span style="color: #64748b; margin-left: 4px;">(Violin &amp; Piano Cover)</span>
                        </button>
                    </div>
                </div>

                <!-- Unggah File Audio Sendiri (MP3) -->
                <div style="border-top: 1px solid #f1f5f9; padding-top: 1.25rem;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label" style="display: flex; align-items: center; gap: 6px;">
                            <span>📤</span> Atau Unggah File Audio Sendiri (MP3 / WAV / M4A):
                        </label>
                        <input type="file" name="music_file" accept="audio/*" class="form-control" onchange="previewAudioUpload(event)">
                        <span class="form-text">File yang diunggah akan otomatis disimpan ke server dan menggantikan link audio sebelumnya.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- TAB 6: MASA AKTIF & AUTO-DELETE -->
    <div id="tab-sec-masa-aktif" class="setting-tab-content" style="display: none;">
        
        <!-- Status Overview Card -->
        <div class="panel" style="margin-bottom: 1.5rem; border-left: 5px solid {{ $setting->isExpired() ? '#ef4444' : (!$setting->is_active ? '#f59e0b' : '#10b981') }};">
            <div class="panel-header">
                <div>
                    <h3 class="panel-title">⏳ Status Masa Aktif Undangan Klien</h3>
                    <small style="color: #64748b;">Pantau status live tayang dan sisa waktu aktif undangan digital ini</small>
                </div>
                <div>
                    @if($setting->isExpired())
                        <span style="background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; padding: 0.35rem 0.85rem; border-radius: 9999px; font-weight: 700; font-size: 0.825rem; display: inline-flex; align-items: center; gap: 6px;">
                            <span style="width: 8px; height: 8px; border-radius: 50%; background: #dc2626;"></span>
                            ⛔ KEDALUWARSA (EXPIRED)
                        </span>
                    @elseif(!$setting->is_active)
                        <span style="background: #fffbeb; color: #d97706; border: 1px solid #fde68a; padding: 0.35rem 0.85rem; border-radius: 9999px; font-weight: 700; font-size: 0.825rem; display: inline-flex; align-items: center; gap: 6px;">
                            <span style="width: 8px; height: 8px; border-radius: 50%; background: #d97706;"></span>
                            ⏸️ NONAKTIF (OFFLINE)
                        </span>
                    @else
                        <span style="background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; padding: 0.35rem 0.85rem; border-radius: 9999px; font-weight: 700; font-size: 0.825rem; display: inline-flex; align-items: center; gap: 6px;">
                            <span style="width: 8px; height: 8px; border-radius: 50%; background: #059669;"></span>
                            ✅ AKTIF (ONLINE) — {{ $setting->days_remaining }} Hari Lagi
                        </span>
                    @endif
                </div>
            </div>
            <div class="panel-body">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.25rem; background: #f8fafc; border-radius: 12px; padding: 1.25rem; border: 1px solid #e2e8f0;">
                    <div>
                        <span style="font-size: 0.75rem; color: #64748b; text-transform: uppercase; font-weight: 600;">Tanggal Acara Pernikahan:</span>
                        <div style="font-size: 1rem; font-weight: 700; color: #1e293b; margin-top: 0.2rem;">
                            📅 {{ \Carbon\Carbon::parse($setting->wedding_date)->translatedFormat('d F Y') }}
                        </div>
                    </div>
                    <div>
                        <span style="font-size: 0.75rem; color: #64748b; text-transform: uppercase; font-weight: 600;">Batas Masa Tayang (Expiry Date):</span>
                        <div style="font-size: 1rem; font-weight: 700; color: {{ $setting->isExpired() ? '#dc2626' : '#1e293b' }}; margin-top: 0.2rem;" id="display-expiry-date">
                            ⏰ {{ $setting->expires_at ? \Carbon\Carbon::parse($setting->expires_at)->translatedFormat('d F Y') : 'Tidak dibatasi' }}
                        </div>
                    </div>
                    <div>
                        <span style="font-size: 0.75rem; color: #64748b; text-transform: uppercase; font-weight: 600;">Mode Tindakan Kadaluwarsa:</span>
                        <div style="font-size: 1rem; font-weight: 700; color: #4f46e5; margin-top: 0.2rem;">
                            @if(($setting->auto_delete_mode ?? 'deactivate') === 'delete')
                                🗑️ Hapus Permanen (Auto-Delete)
                            @elseif(($setting->auto_delete_mode ?? 'deactivate') === 'deactivate')
                                🔒 Tutup Undangan (Halaman Expired)
                            @else
                                ♾️ Aktif Selamanya
                            @endif
                        </div>
                    </div>
                    <div>
                        <span style="font-size: 0.75rem; color: #64748b; text-transform: uppercase; font-weight: 600;">Akses Link Publik:</span>
                        <div style="margin-top: 0.2rem;">
                            <a href="{{ url('/' . $setting->slug) }}" target="_blank" style="font-size: 0.85rem; color: #4f46e5; font-weight: 600; text-decoration: underline; word-break: break-all;">
                                /{{ $setting->slug }} ↗
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Konfigurasi Masa Aktif & Auto-Delete -->
        <div class="panel" style="margin-bottom: 1.5rem;">
            <div class="panel-header">
                <div>
                    <h3 class="panel-title">⚙️ Konfigurasi Kebijakan Masa Aktif & Auto-Delete</h3>
                    <small style="color: #64748b;">Tentukan apa yang terjadi setelah masa aktif undangan berakhir (tersimpan permanen di database)</small>
                </div>
            </div>
            <div class="panel-body">
                <!-- Mode Pilihan Tindakan -->
                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label class="form-label" style="font-weight: 700; font-size: 0.95rem; margin-bottom: 0.75rem;">
                        Pilih Tindakan Saat Masa Aktif Berakhir: <span style="color:red;">*</span>
                    </label>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1rem;">
                        <!-- Opsi 1: Nonaktifkan / Tampilkan Halaman Expired -->
                        <label style="border: 2px solid {{ ($setting->auto_delete_mode ?? 'deactivate') === 'deactivate' ? '#4f46e5' : '#e2e8f0' }}; border-radius: 12px; padding: 1.1rem; cursor: pointer; background: {{ ($setting->auto_delete_mode ?? 'deactivate') === 'deactivate' ? '#f5f3ff' : '#fff' }}; transition: all 0.2s;" id="label-mode-deactivate">
                            <div style="display: flex; align-items: start; gap: 0.75rem;">
                                <input type="radio" name="auto_delete_mode" value="deactivate" {{ ($setting->auto_delete_mode ?? 'deactivate') === 'deactivate' ? 'checked' : '' }} onchange="updateModeSelection('deactivate')" style="margin-top: 3px;">
                                <div>
                                    <div style="font-weight: 700; color: #1e293b; font-size: 0.95rem;">
                                        🔒 Nonaktifkan Undangan (Direkomendasikan)
                                    </div>
                                    <p style="font-size: 0.8rem; color: #64748b; margin: 0.35rem 0 0 0; line-height: 1.4;">
                                        Link undangan tamu akan menampilkan <strong>halaman pesan kedaluwarsa yang elegan</strong>. Data ucapan dan tamu tetap tersimpan aman di database admin sebagai arsip.
                                    </p>
                                </div>
                            </div>
                        </label>

                        <!-- Opsi 2: Auto-Delete Permanen -->
                        <label style="border: 2px solid {{ ($setting->auto_delete_mode ?? 'deactivate') === 'delete' ? '#ef4444' : '#e2e8f0' }}; border-radius: 12px; padding: 1.1rem; cursor: pointer; background: {{ ($setting->auto_delete_mode ?? 'deactivate') === 'delete' ? '#fef2f2' : '#fff' }}; transition: all 0.2s;" id="label-mode-delete">
                            <div style="display: flex; align-items: start; gap: 0.75rem;">
                                <input type="radio" name="auto_delete_mode" value="delete" {{ ($setting->auto_delete_mode ?? 'deactivate') === 'delete' ? 'checked' : '' }} onchange="updateModeSelection('delete')" style="margin-top: 3px;">
                                <div>
                                    <div style="font-weight: 700; color: #991b1b; font-size: 0.95rem;">
                                        🗑️ Hapus Permanen (Auto-Delete Total)
                                    </div>
                                    <p style="font-size: 0.8rem; color: #64748b; margin: 0.35rem 0 0 0; line-height: 1.4;">
                                        Data acara klien, daftar tamu, ucapan, dan galeri akan <strong>dihapus permanen</strong> dari database secara otomatis ketika link diakses atau jadwal pembersihan dijalankan.
                                    </p>
                                </div>
                            </div>
                        </label>

                        <!-- Opsi 3: Tanpa Kedaluwarsa -->
                        <label style="border: 2px solid {{ ($setting->auto_delete_mode ?? 'deactivate') === 'disabled' ? '#059669' : '#e2e8f0' }}; border-radius: 12px; padding: 1.1rem; cursor: pointer; background: {{ ($setting->auto_delete_mode ?? 'deactivate') === 'disabled' ? '#f0fdf4' : '#fff' }}; transition: all 0.2s;" id="label-mode-disabled">
                            <div style="display: flex; align-items: start; gap: 0.75rem;">
                                <input type="radio" name="auto_delete_mode" value="disabled" {{ ($setting->auto_delete_mode ?? 'deactivate') === 'disabled' ? 'checked' : '' }} onchange="updateModeSelection('disabled')" style="margin-top: 3px;">
                                <div>
                                    <div style="font-weight: 700; color: #065f46; font-size: 0.95rem;">
                                        ♾️ Aktif Selamanya (Tanpa Batas Waktu)
                                    </div>
                                    <p style="font-size: 0.8rem; color: #64748b; margin: 0.35rem 0 0 0; line-height: 1.4;">
                                        Undangan tidak akan pernah kedaluwarsa dan akan tetap bisa dibuka kapan saja selamanya.
                                    </p>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Durasi & Tanggal Expiry -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem; border-top: 1px solid #f1f5f9; padding-top: 1.25rem;">
                    <div class="form-group">
                        <label class="form-label" style="font-weight: 600;">
                            Durasi Masa Aktif (Bulan setelah Acara): <span style="color:red;">*</span>
                        </label>
                        <div style="display: flex; gap: 0.5rem; margin-bottom: 0.5rem; flex-wrap: wrap;">
                            <button type="button" class="btn btn-secondary btn-sm" onclick="setPresetDuration(1)" style="font-size: 0.75rem;">1 Bulan</button>
                            <button type="button" class="btn btn-secondary btn-sm" onclick="setPresetDuration(3)" style="font-size: 0.75rem; background: #e0e7ff; color: #4338ca; border-color: #c7d2fe; font-weight: 700;">3 Bulan (Standar)</button>
                            <button type="button" class="btn btn-secondary btn-sm" onclick="setPresetDuration(6)" style="font-size: 0.75rem;">6 Bulan</button>
                            <button type="button" class="btn btn-secondary btn-sm" onclick="setPresetDuration(12)" style="font-size: 0.75rem;">12 Bulan (1 Thn)</button>
                        </div>
                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                            <input type="number" name="active_period_months" id="inp-active-months" class="form-control" style="width: 120px;" min="1" max="36" value="{{ old('active_period_months', $setting->active_period_months ?? 3) }}" required oninput="recalcExpiryFromMonths(this.value)">
                            <span style="font-size: 0.875rem; color: #475569; font-weight: 500;">Bulan dari tanggal pernikahan</span>
                        </div>
                        <small style="color: #64748b; font-size: 0.75rem;">Contoh: Jika acara tanggal 20 Nov 2026 dan diatur 3 bulan, kedaluwarsa jatuh pada 20 Feb 2027.</small>
                    </div>

                    <div class="form-group">
                        <label class="form-label" style="font-weight: 600;">
                            Tanggal Kedaluwarsa Pasti (Expires At):
                        </label>
                        <input type="date" name="expires_at" id="inp-expires-at" class="form-control" value="{{ old('expires_at', $setting->expires_at ? $setting->expires_at->format('Y-m-d') : '') }}">
                        <small style="color: #64748b; font-size: 0.75rem;">Bisa Anda ubah bebas secara manual untuk menyesuaikan tanggal penutupan tertentu.</small>
                    </div>
                </div>

                <!-- Status Publikasi Manual -->
                <div style="border-top: 1px solid #f1f5f9; padding-top: 1.25rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                    <div>
                        <strong style="color: #1e293b; font-size: 0.9rem; display: block;">Status Tayang Undangan (Publish Status)</strong>
                        <small style="color: #64748b;">Jika dinonaktifkan secara manual, link undangan akan langsung tertutup meskipun belum melewati tanggal kedaluwarsa.</small>
                    </div>
                    <div>
                        @include('admin.events.activation', ['client' => $setting])
                    </div>
                </div>
            </div>
        </div>

        <!-- 🧪 PANEL TESTING INSTAN (LIVE TEST LAB) -->
        <div class="panel" style="background: linear-gradient(135deg, #1e1b4b 0%, #0f172a 100%); color: #fff; border: 1px solid #3730a3; border-radius: 16px; margin-bottom: 1.5rem; box-shadow: 0 10px 25px -5px rgba(30, 27, 75, 0.4);">
            <div class="panel-header" style="border-bottom: 1px solid rgba(255,255,255,0.1); background: transparent;">
                <div style="display: flex; align-items: center; gap: 0.65rem;">
                    <span style="font-size: 1.4rem;">🧪</span>
                    <div>
                        <h3 class="panel-title" style="color: #f8fafc; font-size: 1.05rem;">Pengujian Instan (Live Testing Mode)</h3>
                        <small style="color: #94a3b8;">Uji coba langsung fitur Auto-Delete dan Halaman Kedaluwarsa tanpa harus menunggu 3 bulan</small>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="padding: 1.5rem;">
                <div id="quick-action-alert" style="display: none; padding: 0.85rem 1rem; border-radius: 8px; margin-bottom: 1.25rem; font-size: 0.875rem;"></div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 1.25rem;">
                    
                    <!-- Tombol Test 1: Set Kedaluwarsa ke Kemarin -->
                    <div style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 1.25rem; display: flex; flex-direction: column; justify-content: space-between;">
                        <div>
                            <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                                <span style="background: #ef4444; color: #fff; width: 24px; height: 24px; border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: bold;">1</span>
                                <strong style="color: #fca5a5; font-size: 0.95rem;">Uji Coba Langsung Expired</strong>
                            </div>
                            <p style="font-size: 0.8rem; color: #cbd5e1; line-height: 1.4; margin-bottom: 1rem;">
                                Mengubah tanggal kedaluwarsa ke <strong>kemarin (1 hari lalu)</strong>. Setelah itu Anda bisa langsung buka link undangan untuk melihat halaman penutupan.
                            </p>
                        </div>
                        <button type="button" onclick="triggerQuickAction('set_expired')" class="btn btn-secondary" style="width: 100%; justify-content: center; background: rgba(239, 68, 68, 0.2); border-color: #ef4444; color: #fca5a5; font-weight: 600;">
                            <span>⚡</span> Set Expired (Kemarin)
                        </button>
                    </div>

                    <!-- Tombol Test 2: Reset Masa Aktif (+3 Bulan) -->
                    <div style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 1.25rem; display: flex; flex-direction: column; justify-content: space-between;">
                        <div>
                            <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                                <span style="background: #10b981; color: #fff; width: 24px; height: 24px; border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: bold;">2</span>
                                <strong style="color: #6ee7b7; font-size: 0.95rem;">Pulihkan &amp; Reset Aktif</strong>
                            </div>
                            <p style="font-size: 0.8rem; color: #cbd5e1; line-height: 1.4; margin-bottom: 1rem;">
                                Mengembalikan tanggal kedaluwarsa menjadi <strong>3 bulan dari tanggal pernikahan</strong> dan mengikuti pengaturan status tayang undangan.
                            </p>
                        </div>
                        <button type="button" onclick="triggerQuickAction('reset_3_months')" class="btn btn-secondary" style="width: 100%; justify-content: center; background: rgba(16, 185, 129, 0.2); border-color: #10b981; color: #6ee7b7; font-weight: 600;">
                            <span>🔄</span> Reset Masa Aktif (+3 Bulan)
                        </button>
                    </div>

                    <!-- Tombol Test 3: Jalankan Auto-Delete Scheduler -->
                    <div style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 1.25rem; display: flex; flex-direction: column; justify-content: space-between;">
                        <div>
                            <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                                <span style="background: #6366f1; color: #fff; width: 24px; height: 24px; border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: bold;">3</span>
                                <strong style="color: #c7d2fe; font-size: 0.95rem;">Eksekusi Scheduler Cron</strong>
                            </div>
                            <p style="font-size: 0.8rem; color: #cbd5e1; line-height: 1.4; margin-bottom: 1rem;">
                                Menjalankan proses pembersihan seluruh database untuk menghapus / menonaktifkan acara yang telah kedaluwarsa saat ini juga.
                            </p>
                        </div>
                        <button type="button" onclick="triggerQuickAction('run_cleanup')" class="btn btn-secondary" style="width: 100%; justify-content: center; background: rgba(99, 102, 241, 0.25); border-color: #818cf8; color: #c7d2fe; font-weight: 600;">
                            <span>🧹</span> Jalankan Pembersihan Sekarang
                        </button>
                    </div>

                </div>

                <!-- Petunjuk Scheduler Cron Terminal -->
                <div style="margin-top: 1.5rem; padding: 1rem; background: rgba(0,0,0,0.25); border-radius: 10px; border: 1px solid rgba(255,255,255,0.08);">
                    <strong style="font-size: 0.825rem; color: #fbbf24; display: block; margin-bottom: 0.35rem;">💡 Cara Menjalankan Otomatis via Terminal / Cron Server:</strong>
                    <div style="font-family: monospace; font-size: 0.8rem; background: #090d16; padding: 0.6rem 0.85rem; border-radius: 6px; color: #38bdf8; display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.35rem;">
                        <code>php artisan events:cleanup</code>
                        <span style="color: #94a3b8; font-size: 0.7rem;">(Bisa ditambahkan di Cron Job cPanel setiap hari)</span>
                    </div>
                    <small style="color: #94a3b8; font-size: 0.75rem;">
                        Perintah di atas akan memeriksa semua acara klien di database, lalu menghapus atau menonaktifkannya jika sudah lewat dari 3 bulan (atau durasi yang ditentukan).
                    </small>
                </div>
            </div>
        </div>

    </div>

    <!-- Floating / Sticky Save Bar -->
    <div style="margin-top: 2rem; padding: 1.25rem; background: #fff; border-radius: 12px; border: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 1rem; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
        <a href="{{ url('/' . $setting->slug) }}" target="_blank" class="btn btn-secondary">
            <span>🌐</span> Buka Halaman Undangan Tamu
        </a>
        <button type="submit" class="btn btn-primary" style="padding: 0.75rem 2.5rem; font-size: 1rem;">
            💾 Simpan Semua Perubahan
        </button>
    </div>
</form>

<script>
let galleryPhotos = @json($setting->gallery_photos ?? []);
const currentClientLabel = @json('[' . ($setting->client_code ?? ('CL-' . $setting->id)) . '] ' . $setting->client_name);

// Combobox Search & Filter Functions
function openClientCombobox() {
    const dropdown = document.getElementById('clientComboboxDropdown');
    const input = document.getElementById('clientComboboxInput');
    dropdown.style.display = 'block';
    filterClientCombobox(input.value === currentClientLabel ? '' : input.value);
}

function toggleClientCombobox() {
    const dropdown = document.getElementById('clientComboboxDropdown');
    if (dropdown.style.display === 'none' || dropdown.style.display === '') {
        openClientCombobox();
        document.getElementById('clientComboboxInput').focus();
    } else {
        dropdown.style.display = 'none';
    }
}

function filterClientCombobox(query) {
    const q = query.trim().toLowerCase();
    const items = document.querySelectorAll('.client-combobox-item');
    const emptyNotice = document.getElementById('clientComboboxEmpty');
    let visibleCount = 0;

    items.forEach(item => {
        const searchData = item.getAttribute('data-search') || '';
        if (q === '' || searchData.includes(q)) {
            item.style.display = 'block';
            visibleCount++;
        } else {
            item.style.display = 'none';
        }
    });

    emptyNotice.style.display = (visibleCount === 0) ? 'block' : 'none';
}

function selectClientComboboxItem(url) {
    window.location.href = url;
}

function handleComboboxKeydown(event) {
    const dropdown = document.getElementById('clientComboboxDropdown');
    if (event.key === 'Enter') {
        event.preventDefault();
        const visibleItem = document.querySelector('.client-combobox-item:not([style*="display: none"])');
        if (visibleItem) {
            const url = visibleItem.getAttribute('data-url');
            if (url) window.location.href = url;
        }
    } else if (event.key === 'Escape') {
        dropdown.style.display = 'none';
        document.getElementById('clientComboboxInput').value = currentClientLabel;
    }
}

document.addEventListener('click', function(e) {
    const wrapper = document.querySelector('.client-combobox-wrapper');
    const dropdown = document.getElementById('clientComboboxDropdown');
    if (wrapper && dropdown && !wrapper.contains(e.target)) {
        dropdown.style.display = 'none';
        const input = document.getElementById('clientComboboxInput');
        if (input && input.value.trim() === '') {
            input.value = currentClientLabel;
        }
    }
});

function switchSettingTab(tabName) {
    const tabs = ['mempelai', 'acara', 'galeri', 'kutipan', 'tema', 'masa-aktif'];
    if (!tabs.includes(tabName)) tabName = 'mempelai';
    tabs.forEach(t => {
        const sec = document.getElementById(`tab-sec-${t}`);
        const btn = document.getElementById(`btn-tab-${t}`);
        if (sec && btn) {
            if (t === tabName) {
                sec.style.display = 'block';
                btn.classList.add('active-tab');
                btn.classList.add('active');
            } else {
                sec.style.display = 'none';
                btn.classList.remove('active-tab');
                btn.classList.remove('active');
            }
        }
    });
    if (history.replaceState) {
        history.replaceState(null, null, '#' + tabName);
    } else {
        window.location.hash = tabName;
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const hash = (window.location.hash || '').replace('#', '');
    const validTabs = ['mempelai', 'acara', 'galeri', 'kutipan', 'tema', 'masa-aktif'];
    if (hash && validTabs.includes(hash)) {
        switchSettingTab(hash);
    }
});

let applyingTheme = false;

async function applyTheme(button, theme) {
    if (applyingTheme) return;
    applyingTheme = true;
    const form = document.getElementById('form-settings');
    const status = button.nextElementSibling;
    document.querySelectorAll('.apply-theme, #form-settings button[type="submit"]').forEach(el => el.disabled = true);
    document.querySelectorAll('.apply-theme + small').forEach(el => el.textContent = '');
    status.textContent = 'Menerapkan tema…';
    try {
        const response = await fetch(@js(route('admin.settings.theme', $setting)), {
            method: 'POST',
            headers: {'X-CSRF-TOKEN': form.elements._token.value, 'Content-Type': 'application/json', 'Accept': 'application/json'},
            body: JSON.stringify({theme})
        });
        if (!response.ok) throw new Error();
        const result = await response.json();
        selectThemeChoice(theme);
        status.textContent = result.message;
    } catch {
        status.textContent = 'Tema belum dapat dikonfirmasi. Periksa koneksi atau muat ulang halaman.';
    } finally {
        applyingTheme = false;
        document.querySelectorAll('.apply-theme, #form-settings button[type="submit"]').forEach(el => el.disabled = false);
    }
}

function selectThemeChoice(theme) {
    document.getElementById('inp-theme-val').value = theme;
    document.querySelectorAll('.theme-choice-card').forEach(c => {
        c.classList.remove('selected');
        const isDark = c.getAttribute('data-is-dark') === 'true';
        c.style.borderColor = isDark ? 'rgba(255,255,255,0.12)' : 'rgba(0,0,0,0.08)';
        c.style.boxShadow = isDark ? '0 4px 12px rgba(0,0,0,0.4)' : '0 4px 10px rgba(0,0,0,0.04)';
    });
    document.querySelectorAll('.theme-active-badge').forEach(b => {
        b.style.display = 'none';
    });
    const el = document.getElementById(`theme-choice-${theme}`);
    if (el) {
        const preset = JSON.parse(el.dataset.preset);
        selectBgType(preset.background_type);
        selectEffectChoice(preset.animation_effect);
        document.getElementById('inp-density').value = preset.particle_density;
        document.getElementById('density-text-display').textContent = preset.particle_density + ' Partikel';
        document.getElementById('inp-cover-overlay').value = preset.cover_overlay;
        updateCoverOverlayPreview(preset.cover_overlay);
        el.classList.add('selected');
        const accent = el.getAttribute('data-accent') || '#c59d3f';
        el.style.borderColor = accent;
        el.style.boxShadow = `0 10px 25px -5px ${accent}55, 0 0 0 1px ${accent}`;
    }
    const badge = document.getElementById(`badge-theme-${theme}`);
    if (badge) {
        badge.style.display = 'flex';
    }
}

function selectEffectChoice(effect) {
    document.getElementById('inp-effect-val').value = effect;
    document.querySelectorAll('.fx-choice-card').forEach(c => c.classList.remove('selected'));
    const selected = document.getElementById(`fx-choice-${effect}`);
    if (selected) selected.classList.add('selected');
}

// ================= INTERAKTIF COVER FOTO & THUMBNAIL DEPAN =================
function previewCoverUpload(event) {
    const file = event.target.files[0];
    if (file) {
        const objectUrl = URL.createObjectURL(file);
        const previewImg = document.getElementById('preview-cover-img');
        if (previewImg) previewImg.src = objectUrl;
    }
}

function formatImageUrl(url) {
    url = (url || '').trim();
    if (!url) return '';
    if (url.startsWith('http://') || url.startsWith('https://') || url.startsWith('/') || url.startsWith('data:') || url.startsWith('blob:')) {
        return url;
    }
    return 'http://' + url;
}

function updateCoverPreviewFromUrl(url) {
    const previewImg = document.getElementById('preview-cover-img');
    const formatted = formatImageUrl(url);
    if (previewImg && formatted !== '') {
        previewImg.src = formatted;
    }
}

function updateCoverOverlayPreview(val) {
    const textDisplay = document.getElementById('overlay-text-display');
    if (textDisplay) textDisplay.textContent = val + '%';

    const overlayDiv = document.getElementById('preview-cover-overlay');
    if (overlayDiv) {
        const factor = parseInt(val) / 100;
        overlayDiv.style.background = `linear-gradient(to bottom, rgba(0,0,0,${factor * 1.25}) 0%, rgba(0,0,0,${factor * 0.7}) 50%, rgba(0,0,0,${factor * 1.35}) 100%)`;
    }
}

function selectCoverPreset(url, label) {
    const urlInput = document.getElementById('inp-cover-url');
    if (urlInput) {
        urlInput.value = url;
        updateCoverPreviewFromUrl(url);
    }
    const fileInput = document.getElementById('inp-cover-file');
    if (fileInput) fileInput.value = '';
}

// ================= INTERAKTIF BACKGROUND & MOTIF ISIAN UNDANGAN =================
function selectBgType(type) {
    const typeInput = document.getElementById('inp-bg-type');
    if (typeInput) typeInput.value = type;

    const presetCard = document.getElementById('bg-mode-preset');
    const customCard = document.getElementById('bg-mode-custom');
    const controls = document.getElementById('custom-bg-controls');

    if (type === 'custom') {
        if (presetCard) {
            presetCard.style.borderColor = '#e2e8f0';
            presetCard.style.background = '#fff';
            presetCard.classList.remove('selected');
        }
        if (customCard) {
            customCard.style.borderColor = '#4f46e5';
            customCard.style.background = '#eef2ff';
            customCard.classList.add('selected');
        }
        if (controls) controls.style.display = 'block';
    } else {
        if (presetCard) {
            presetCard.style.borderColor = '#4f46e5';
            presetCard.style.background = '#eef2ff';
            presetCard.classList.add('selected');
        }
        if (customCard) {
            customCard.style.borderColor = '#e2e8f0';
            customCard.style.background = '#fff';
            customCard.classList.remove('selected');
        }
        if (controls) controls.style.display = 'none';
    }
}

function selectBgStyle(style) {
    const styleInput = document.getElementById('inp-bg-style');
    if (styleInput) styleInput.value = style;

    ['repeat', 'cover', 'contain'].forEach(s => {
        const btn = document.getElementById(`bg-style-${s}`);
        if (btn) {
            if (s === style) {
                btn.classList.add('btn-primary');
                btn.classList.remove('btn-secondary');
            } else {
                btn.classList.remove('btn-primary');
                btn.classList.add('btn-secondary');
            }
        }
    });

    const frame = document.getElementById('bg-mockup-frame');
    const hint = document.getElementById('bg-style-hint');

    if (frame) {
        if (style === 'cover') {
            frame.style.backgroundSize = 'cover';
            frame.style.backgroundRepeat = 'no-repeat';
            if (hint) hint.textContent = 'Wallpaper membentang penuh layar statis menempel di latar.';
        } else if (style === 'contain') {
            frame.style.backgroundSize = 'contain';
            frame.style.backgroundRepeat = 'no-repeat';
            if (hint) hint.textContent = 'Gambar berada di tengah proporsional.';
        } else {
            frame.style.backgroundSize = '60px auto';
            frame.style.backgroundRepeat = 'repeat';
            if (hint) hint.textContent = 'Gambar diulang-ulang menyambung sebagai pola motif latar.';
        }
    }
}

function updateBgOpacityPreview(val) {
    const textDisplay = document.getElementById('bg-opacity-display');
    if (textDisplay) textDisplay.textContent = val + '%';

    const card = document.getElementById('bg-mockup-card');
    if (card) {
        const opacity = parseInt(val) / 100;
        card.style.background = `rgba(255, 255, 255, ${Math.max(0.05, 1 - opacity)})`;
    }
}

function previewBgUpload(event) {
    const file = event.target.files[0];
    if (file) {
        const objectUrl = URL.createObjectURL(file);
        const frame = document.getElementById('bg-mockup-frame');
        if (frame) {
            frame.style.backgroundImage = `url('${objectUrl}')`;
        }
        selectBgType('custom');
    }
}

function updateBgPreviewFromUrl(url) {
    const frame = document.getElementById('bg-mockup-frame');
    if (frame) {
        const formatted = formatImageUrl(url);
        if (formatted !== '') {
            frame.style.backgroundImage = `url('${formatted}')`;
        } else {
            frame.style.backgroundImage = 'none';
        }
    }
}

function selectBgPreset(url, style, opacity) {
    const urlInput = document.getElementById('inp-bg-url');
    if (urlInput) {
        urlInput.value = url;
        updateBgPreviewFromUrl(url);
    }
    const fileInput = document.getElementById('inp-bg-file');
    if (fileInput) fileInput.value = '';

    selectBgType('custom');
    selectBgStyle(style);

    const opacityInput = document.getElementById('inp-bg-opacity');
    if (opacityInput) {
        opacityInput.value = opacity;
        updateBgOpacityPreview(opacity);
    }
}

function resetCustomBg() {
    const urlInput = document.getElementById('inp-bg-url');
    if (urlInput) urlInput.value = '';

    const fileInput = document.getElementById('inp-bg-file');
    if (fileInput) fileInput.value = '';

    const frame = document.getElementById('bg-mockup-frame');
    if (frame) frame.style.backgroundImage = 'none';

    selectBgType('preset');
}

function useCoverPhotoAsBg() {
    const coverUrlInput = document.getElementById('inp-cover-url');
    const coverUrl = coverUrlInput ? coverUrlInput.value.trim() : '';
    if (!coverUrl) {
        alert('Silakan masukkan link/URL foto sampul terlebih dahulu di Tab 1 (Foto Sampul & Thumbnail Depan).');
        return;
    }
    const bgUrlInput = document.getElementById('inp-bg-url');
    if (bgUrlInput) {
        bgUrlInput.value = coverUrl;
        updateBgPreviewFromUrl(coverUrl);
    }
    const fileInput = document.getElementById('inp-bg-file');
    if (fileInput) fileInput.value = '';

    selectBgType('custom');
    selectBgStyle('cover');
    
    const opacityInput = document.getElementById('inp-bg-opacity');
    if (opacityInput && parseInt(opacityInput.value) <= 15) {
        opacityInput.value = 60;
        updateBgOpacityPreview(60);
    }
}

function syncCoverToCustomBg() {
    useCoverPhotoAsBg();
    // Switch to Tab 5 to let user see the result
    const tab5Btn = document.querySelector('button[onclick*="tab-backgrounds"]');
    if (tab5Btn) tab5Btn.click();
}

function renderAdminGallery() {
    const container = document.getElementById('admin-gallery-list');
    const countLabel = document.getElementById('admin-gallery-count');
    const jsonInput = document.getElementById('inp-gallery-json');

    container.innerHTML = '';
    countLabel.textContent = `${galleryPhotos.length} Foto`;
    jsonInput.value = JSON.stringify(galleryPhotos);

    if (galleryPhotos.length === 0) {
        container.innerHTML = `<span style="color: #94a3b8; font-size: 0.85rem;">Belum ada foto galeri terpasang.</span>`;
        return;
    }

    galleryPhotos.forEach((item, index) => {
        const card = document.createElement('div');
        card.style.cssText = "position: relative; border-radius: 8px; overflow: hidden; aspect-ratio: 1/1; border: 1px solid #cbd5e1; box-shadow: 0 2px 4px rgba(0,0,0,0.05);";
        card.innerHTML = `
            <img src="${item.url}" style="width: 100%; height: 100%; object-fit: cover;">
            <button type="button" onclick="removeAdminGalleryPhoto(${index})" style="position: absolute; top: 4px; right: 4px; background: rgba(239, 68, 68, 0.9); color: #fff; border: none; border-radius: 50%; width: 22px; height: 22px; display: flex; align-items: center; justify-content: center; font-size: 11px; cursor: pointer;" title="Hapus Foto">
                ✕
            </button>
        `;
        container.appendChild(card);
    });
}

function removeAdminGalleryPhoto(index) {
    galleryPhotos.splice(index, 1);
    renderAdminGallery();
}

function handleNewGalleryUpload(event) {
    const files = event.target.files;
    if (!files) return;
    for (let i = 0; i < files.length; i++) {
        galleryPhotos.push({
            url: URL.createObjectURL(files[i]),
            caption: files[i].name.replace(/\.[^/.]+$/, "")
        });
    }
    renderAdminGallery();
}

// Multi-Bank Accounts Management
let bankAccountsList = @json($setting->bank_accounts_list);

function renderAdminBankAccounts() {
    const container = document.getElementById('admin-bank-accounts-container');
    const jsonInput = document.getElementById('inp-bank-accounts-json');
    if (!container) return;

    container.innerHTML = '';

    if (!bankAccountsList.length) {
        container.textContent = 'Belum ada rekening. Bagian rekening tidak akan tampil pada undangan.';
    }

    if (jsonInput) {
        jsonInput.value = JSON.stringify(bankAccountsList);
    }

    const popularBanks = ['BCA', 'Mandiri', 'BRI', 'BNI', 'BSI', 'Bank Jago', 'SeaBank', 'QRIS', 'DANA', 'GoPay', 'ShopeePay', 'OVO'];

    bankAccountsList.forEach((acc, index) => {
        const card = document.createElement('div');
        card.className = 'bank-account-item-card';
        card.style.cssText = "background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 12px; padding: 1.1rem; position: relative; box-shadow: 0 1px 3px rgba(0,0,0,0.03);";

        const chipsHtml = popularBanks.map(b => `
            <button type="button" onclick="setQuickBankName(${index}, '${b}')" style="font-size: 0.72rem; padding: 0.2rem 0.5rem; border-radius: 6px; border: 1px solid #cbd5e1; background: #fff; color: #475569; cursor: pointer; transition: all 0.15s;" onmouseover="this.style.borderColor='#6366f1'; this.style.color='#4f46e5'" onmouseout="this.style.borderColor='#cbd5e1'; this.style.color='#475569'">
                ${b}
            </button>
        `).join('');

        card.innerHTML = `
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem; border-bottom: 1px solid #e2e8f0; padding-bottom: 0.5rem;">
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <span style="background: #4f46e5; color: #fff; width: 22px; height: 22px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 700;">
                        ${index + 1}
                    </span>
                    <strong style="font-size: 0.9rem; color: #1e293b;">Rekening / E-Wallet #${index + 1}</strong>
                    ${index === 0 ? '<span style="font-size: 0.7rem; background: #e0e7ff; color: #4338ca; padding: 0.15rem 0.45rem; border-radius: 4px; font-weight: 600;">Utama</span>' : ''}
                </div>
                ${bankAccountsList.length > 0 ? `
                    <button type="button" onclick="removeAdminBankAccount(${index})" class="btn btn-secondary btn-sm" style="color: #ef4444; border-color: #fca5a5; background: #fef2f2; font-size: 0.75rem; padding: 0.25rem 0.6rem;">
                        🗑️ Hapus
                    </button>
                ` : ''}
            </div>

            <div style="margin-bottom: 0.75rem;">
                <label style="font-size: 0.72rem; color: #64748b; margin-bottom: 0.35rem; display: block;">Pilihan Cepat Bank / E-Wallet:</label>
                <div style="display: flex; flex-wrap: wrap; gap: 0.35rem;">
                    ${chipsHtml}
                </div>
            </div>

            <div class="form-row" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 0.75rem;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label" style="font-size: 0.78rem;">Nama Bank / E-Wallet <span style="color:#ef4444;">*</span></label>
                    <input type="text" name="bank_accounts[${index}][bank_name]" id="inp-bank-name-${index}" class="form-control" value="${escapeHtmlAttr(acc.bank_name || '')}" placeholder="Contoh: BCA / Mandiri / QRIS / DANA" oninput="updateBankAccountData(${index}, 'bank_name', this.value)" required>
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label" style="font-size: 0.78rem;">Nomor Rekening / No. HP E-Wallet <span style="color:#ef4444;">*</span></label>
                    <input type="text" name="bank_accounts[${index}][bank_account]" class="form-control font-mono" value="${escapeHtmlAttr(acc.bank_account || '')}" placeholder="Contoh: 8420194829" oninput="updateBankAccountData(${index}, 'bank_account', this.value)" required>
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label" style="font-size: 0.78rem;">Atas Nama Pemilik <span style="color:#ef4444;">*</span></label>
                    <input type="text" name="bank_accounts[${index}][bank_holder]" class="form-control" value="${escapeHtmlAttr(acc.bank_holder || '')}" placeholder="Contoh: Adinda Larasati" oninput="updateBankAccountData(${index}, 'bank_holder', this.value)" required>
                </div>
            </div>
        `;
        container.appendChild(card);
    });
}

function updateBankAccountData(index, field, value) {
    if (bankAccountsList[index]) {
        bankAccountsList[index][field] = value;
        const jsonInput = document.getElementById('inp-bank-accounts-json');
        if (jsonInput) {
            jsonInput.value = JSON.stringify(bankAccountsList);
        }
    }
}

function setQuickBankName(index, bankName) {
    const input = document.getElementById(`inp-bank-name-${index}`);
    if (input) {
        input.value = bankName;
        updateBankAccountData(index, 'bank_name', bankName);
    }
}

function addAdminBankAccount() {
    bankAccountsList.push({
        bank_name: 'BCA',
        bank_account: '',
        bank_holder: ''
    });
    renderAdminBankAccounts();
}

function removeAdminBankAccount(index) {
    bankAccountsList.splice(index, 1);
    renderAdminBankAccounts();
}

function escapeHtmlAttr(str) {
    return String(str || '').replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/'/g, '&#39;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
}

// Auto-Delete & Expiry Helpers
function updateModeSelection(mode) {
    const modes = ['deactivate', 'delete', 'disabled'];
    modes.forEach(m => {
        const label = document.getElementById(`label-mode-${m}`);
        if (label) {
            if (m === mode) {
                if (m === 'deactivate') {
                    label.style.borderColor = '#4f46e5';
                    label.style.background = '#f5f3ff';
                } else if (m === 'delete') {
                    label.style.borderColor = '#ef4444';
                    label.style.background = '#fef2f2';
                } else {
                    label.style.borderColor = '#059669';
                    label.style.background = '#f0fdf4';
                }
            } else {
                label.style.borderColor = '#e2e8f0';
                label.style.background = '#fff';
            }
        }
    });
}

function setPresetDuration(months) {
    const input = document.getElementById('inp-active-months');
    if (input) {
        input.value = months;
        recalcExpiryFromMonths(months);
    }
}

function recalcExpiryFromMonths(months) {
    const weddingDateInput = document.querySelector('input[name="wedding_date"]');
    const expiryInput = document.getElementById('inp-expires-at');
    if (!expiryInput) return;

    let base = new Date();
    if (weddingDateInput && weddingDateInput.value) {
        base = new Date(weddingDateInput.value);
    }
    
    const m = parseInt(months) || 3;
    base.setMonth(base.getMonth() + m);
    
    const yyyy = base.getFullYear();
    const mm = String(base.getMonth() + 1).padStart(2, '0');
    const dd = String(base.getDate()).padStart(2, '0');
    expiryInput.value = `${yyyy}-${mm}-${dd}`;
}

async function triggerQuickAction(action) {
    const eventId = document.querySelector('input[name="event_id"]').value;
    const alertBox = document.getElementById('quick-action-alert');
    if (!eventId) return;

    if (alertBox) {
        alertBox.style.display = 'block';
        alertBox.style.background = 'rgba(79, 70, 229, 0.2)';
        alertBox.style.color = '#c7d2fe';
        alertBox.style.border = '1px solid #6366f1';
        alertBox.innerHTML = '⏳ Sedang memproses pengujian...';
    }

    try {
        const csrfToken = document.querySelector('input[name="_token"]').value;
        const response = await fetch('{{ route("admin.settings.quick_expiry") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                event_id: eventId,
                action: action
            })
        });

        const data = await response.json();
        if (alertBox) {
            if (data.success) {
                alertBox.style.background = 'rgba(16, 185, 129, 0.2)';
                alertBox.style.color = '#6ee7b7';
                alertBox.style.border = '1px solid #10b981';
                alertBox.innerHTML = `
                    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.5rem;">
                        <div>
                            <strong>✓ Berhasil:</strong> ${data.message}
                        </div>
                        <a href="{{ url('/' . $setting->slug) }}" target="_blank" class="btn btn-sm btn-primary" style="font-size: 0.75rem; padding: 0.3rem 0.75rem; background: #10b981; border: none; color: #fff;">
                            👁️ Buka Undangan Klien ↗
                        </a>
                    </div>
                `;

                if (data.expires_at) {
                    const expInput = document.getElementById('inp-expires-at');
                    if (expInput) expInput.value = data.expires_at;
                }
            } else {
                alertBox.style.background = 'rgba(239, 68, 68, 0.2)';
                alertBox.style.color = '#fca5a5';
                alertBox.style.border = '1px solid #ef4444';
                alertBox.innerHTML = `⚠️ Gagal: ${data.message || 'Terjadi kesalahan'}`;
            }
        }
    } catch (err) {
        if (alertBox) {
            alertBox.style.background = 'rgba(239, 68, 68, 0.2)';
            alertBox.style.color = '#fca5a5';
            alertBox.style.border = '1px solid #ef4444';
            alertBox.innerHTML = `⚠️ Terjadi kendala saat menghubungkan ke server.`;
        }
    }
}

// YouTube Music Helpers in Admin Settings
function extractYouTubeVideoId(url) {
    if (!url) return null;
    url = url.trim();
    if (/^[a-zA-Z0-9_-]{11}$/.test(url)) return url;
    const match = url.match(/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?|shorts)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/);
    return match ? match[1] : null;
}

function handleMusicUrlInput(url) {
    const ytId = extractYouTubeVideoId(url);
    const badge = document.getElementById('yt-detected-badge');
    const card = document.getElementById('yt-preview-card');
    const thumb = document.getElementById('yt-preview-thumb');
    const idText = document.getElementById('yt-preview-id-text');

    if (ytId) {
        if (badge) badge.style.display = 'inline-block';
        if (card) {
            card.style.display = 'flex';
            if (thumb) thumb.src = `https://img.youtube.com/vi/${ytId}/mqdefault.jpg`;
            if (idText) idText.textContent = `YouTube Video ID: ${ytId}`;
        }
    } else {
        if (badge) badge.style.display = 'none';
        if (card) card.style.display = 'none';
    }
}

function setMusicPreset(url, name) {
    const input = document.getElementById('inp-music-url');
    if (input) {
        input.value = url;
        handleMusicUrlInput(url);
    }
}

function clearMusicUrl() {
    const input = document.getElementById('inp-music-url');
    if (input) {
        input.value = '';
        handleMusicUrlInput('');
    }
}

function previewAudioUpload(event) {
    const file = event.target.files[0];
    if (file) {
        const input = document.getElementById('inp-music-url');
        if (input) {
            input.value = '';
            handleMusicUrlInput('');
        }
    }
}

document.addEventListener('DOMContentLoaded', () => {
    renderAdminGallery();
    renderAdminBankAccounts();
    const currentMusic = document.getElementById('inp-music-url');
    if (currentMusic && currentMusic.value) {
        handleMusicUrlInput(currentMusic.value);
    }
});
</script>
@endsection
