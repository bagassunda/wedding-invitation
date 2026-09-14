@extends('layouts.admin')

@section('title', 'Manajemen Paket Harga & Web Promosi')
@section('page-title', 'Manajemen Paket Harga & Web Promosi')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h2 style="font-size: 1.25rem; font-weight: 700; color: #1e293b; margin: 0 0 0.25rem 0;">
            🏷️ Katalog Paket Harga & Halaman Promosi
        </h2>
        <p style="color: #64748b; font-size: 0.85rem; margin: 0;">
            Kelola pilihan paket undangan, harga coret & promo, nomor WhatsApp admin pemesanan, dan teks penawaran di landing page promosi.
        </p>
    </div>
    <div style="display: flex; gap: 0.75rem; align-items: center;">
        <a href="{{ route('pricing') }}" target="_blank" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 0.5rem;">
            <span>🌐</span>
            <span>Buka Web Promosi (/pricing)</span>
            <span style="font-size: 0.75rem; opacity: 0.7;">↗</span>
        </a>
        <button type="button" class="btn btn-primary" onclick="openAddPackageModal()" style="display: inline-flex; align-items: center; gap: 0.5rem;">
            <span>➕</span>
            <span>Tambah Paket Baru</span>
        </button>
    </div>
</div>

<!-- SECTION 1: PENGATURAN UMUM PROMOSI & WHATSAPP ADMIN -->
<div class="panel" style="margin-bottom: 2rem;">
    <div class="panel-header" style="display: flex; justify-content: space-between; align-items: center;">
        <div style="display: flex; align-items: center; gap: 0.75rem;">
            <span style="font-size: 1.25rem; background: #ecfdf5; color: #059669; padding: 0.35rem 0.55rem; border-radius: 8px;">
                💬
            </span>
            <div>
                <h3 class="panel-title" style="margin: 0;">Pengaturan Umum Promosi & Kontak Pemesanan</h3>
                <small style="color: #64748b;">Nomor WhatsApp tujuan order paket serta teks banner promosi di halaman depan</small>
            </div>
        </div>
    </div>
    <div class="panel-body">
        <form action="{{ route('admin.pricing.settings') }}" method="POST">
            @csrf
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.25rem; margin-bottom: 1.25rem;">
                <div class="form-group">
                    <label class="form-label">
                        <strong>Nomor WhatsApp Admin Pemesanan <span style="color:red;">*</span></strong>
                    </label>
                    <div style="position: relative;">
                        <input 
                            type="text" 
                            name="whatsapp_number" 
                            class="form-control font-mono" 
                            value="{{ old('whatsapp_number', $promoSettings->whatsapp_number) }}" 
                            required 
                            placeholder="Contoh: 081234567890 atau 6281234567890"
                        >
                    </div>
                    <small style="color: #64748b; font-size: 0.75rem;">
                        Semua tombol "Pesan Sekarang" dan floating WhatsApp button di landing page akan langsung mengarah ke nomor ini.
                    </small>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <strong>Teks Pita Promo Berjalan / Banner Headline <span style="color:red;">*</span></strong>
                    </label>
                    <input 
                        type="text" 
                        name="promo_banner_text" 
                        class="form-control" 
                        value="{{ old('promo_banner_text', $promoSettings->promo_banner_text) }}" 
                        required 
                        placeholder="PROMO SPESIAL BULAN INI — DISKON HINGGA 50%"
                    >
                    <small style="color: #64748b; font-size: 0.75rem;">
                        Teks badge yang muncul di bagian atas halaman promosi.
                    </small>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.25rem; margin-bottom: 1.25rem;">
                <div class="form-group">
                    <label class="form-label">
                        <strong>Judul Utama Hero (Hero Headline) <span style="color:red;">*</span></strong>
                    </label>
                    <input 
                        type="text" 
                        name="hero_headline" 
                        class="form-control" 
                        value="{{ old('hero_headline', $promoSettings->hero_headline) }}" 
                        required 
                        placeholder="Undangan Pernikahan Digital Mewah, Elegan & Bebas Kirim"
                    >
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <strong>Sub-Judul Hero (Deskripsi Singkat)</strong>
                    </label>
                    <textarea 
                        name="hero_subtitle" 
                        class="form-control" 
                        rows="2" 
                        placeholder="Bagikan momen sakral pernikahan Anda dengan website undangan modern..."
                    >{{ old('hero_subtitle', $promoSettings->hero_subtitle) }}</textarea>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end;">
                <button type="submit" class="btn btn-primary" style="padding: 0.6rem 1.5rem;">
                    <span>💾</span> Simpan Pengaturan Promosi
                </button>
            </div>
        </form>
    </div>
</div>

<!-- SECTION 2: DAFTAR PAKET HARGA (DATABASE-DRIVEN) -->
<div class="panel">
    <div class="panel-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;">
        <div>
            <h3 class="panel-title" style="margin: 0;">📦 Daftar Paket Harga Undangan Digital</h3>
            <small style="color: #64748b;">Semua paket di bawah ini disimpan di database dan ditampilkan secara dinamis pada halaman <code>/pricing</code></small>
        </div>
        <span class="badge badge-group" style="background: #e0e7ff; color: #4338ca;">
            Total: {{ $packages->count() }} Paket
        </span>
    </div>
    <div class="panel-body">
        @if($packages->isEmpty())
            <div style="text-align: center; padding: 3rem 1rem; color: #64748b;">
                <p style="font-size: 2rem; margin-bottom: 0.5rem;">📦</p>
                <p style="font-weight: 600; font-size: 1rem; color: #1e293b;">Belum ada paket harga di database.</p>
                <button type="button" class="btn btn-primary btn-sm" onclick="openAddPackageModal()" style="margin-top: 0.5rem;">
                    ➕ Buat Paket Pertama
                </button>
            </div>
        @else
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 1.5rem;">
                @foreach($packages as $pkg)
                    <div style="background: {{ $pkg->is_popular ? '#fffbeb' : '#ffffff' }}; border: 2px solid {{ $pkg->is_popular ? '#f59e0b' : '#e2e8f0' }}; border-radius: 16px; padding: 1.35rem; display: flex; flex-direction: column; justify-content: space-between; position: relative; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); transition: transform 0.2s, box-shadow 0.2s;">
                        
                        <!-- Header Card -->
                        <div>
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.75rem;">
                                <div>
                                    @if($pkg->category_badge)
                                        <span style="display: inline-block; font-size: 0.725rem; font-weight: 700; padding: 0.2rem 0.6rem; border-radius: 20px; background: {{ $pkg->is_popular ? '#fef3c7' : '#f1f5f9' }}; color: {{ $pkg->is_popular ? '#b45309' : '#475569' }}; margin-bottom: 0.35rem;">
                                            {{ $pkg->category_badge }}
                                        </span>
                                    @endif
                                    <h4 style="font-size: 1.15rem; font-weight: 700; color: #1e293b; margin: 0;">
                                        {{ $pkg->name }}
                                    </h4>
                                    <span style="font-size: 0.75rem; color: #94a3b8; font-family: monospace;">
                                        Kode: {{ $pkg->code }} | Urutan #{{ $pkg->order_position }}
                                    </span>
                                </div>
                                <div style="display: flex; gap: 0.35rem; align-items: center;">
                                    @if($pkg->is_active)
                                        <span style="background: #dcfce7; color: #166534; font-size: 0.7rem; font-weight: 700; padding: 0.2rem 0.5rem; border-radius: 6px;">
                                            ✓ Aktif
                                        </span>
                                    @else
                                        <span style="background: #fee2e2; color: #991b1b; font-size: 0.7rem; font-weight: 700; padding: 0.2rem 0.5rem; border-radius: 6px;">
                                            Nonaktif
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <p style="font-size: 0.8rem; color: #64748b; margin-bottom: 1rem; line-height: 1.4;">
                                {{ $pkg->description }}
                            </p>

                            <!-- Price Box -->
                            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 0.75rem 1rem; margin-bottom: 1rem;">
                                <div style="font-size: 0.75rem; color: #94a3b8; text-decoration: line-through;">
                                    {{ $pkg->formatted_original_price }}
                                </div>
                                <div style="display: flex; align-items: baseline; justify-content: space-between;">
                                    <span style="font-size: 1.35rem; font-weight: 800; color: {{ $pkg->is_popular ? '#d97706' : '#1e293b' }};">
                                        {{ $pkg->formatted_promo_price }}
                                    </span>
                                    <span style="font-size: 0.75rem; color: #64748b; background: #e2e8f0; padding: 0.15rem 0.5rem; border-radius: 12px;">
                                        Masa Aktif: <strong>{{ $pkg->active_period_months }} Bulan</strong>
                                    </span>
                                </div>
                            </div>

                            <!-- Features List Preview -->
                            <div style="margin-bottom: 1.25rem;">
                                <div style="font-size: 0.75rem; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.5rem;">
                                    Fitur Termasuk ({{ is_array($pkg->features) ? count($pkg->features) : 0 }} Poin):
                                </div>
                                <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 0.35rem; font-size: 0.775rem;">
                                    @if(is_array($pkg->features))
                                        @foreach(array_slice($pkg->features, 0, 6) as $f)
                                            <li style="display: flex; align-items: center; gap: 0.4rem; color: {{ !empty($f['included']) ? '#334155' : '#94a3b8' }};">
                                                @if(!empty($f['included']))
                                                    <span style="color: #10b981; font-weight: bold;">✓</span>
                                                    <span>{{ $f['text'] }}</span>
                                                @else
                                                    <span style="color: #94a3b8;">✕</span>
                                                    <span style="text-decoration: line-through;">{{ $f['text'] }}</span>
                                                @endif
                                            </li>
                                        @endforeach
                                        @if(count($pkg->features) > 6)
                                            <li style="color: #6366f1; font-size: 0.725rem; font-style: italic; margin-top: 0.2rem;">
                                                + {{ count($pkg->features) - 6 }} fitur lainnya...
                                            </li>
                                        @endif
                                    @endif
                                </ul>
                            </div>
                        </div>

                        <!-- Card Action Buttons -->
                        <div style="border-top: 1px solid #f1f5f9; padding-top: 1rem; display: flex; justify-content: space-between; align-items: center; gap: 0.5rem;">
                            <button 
                                type="button" 
                                class="btn btn-secondary btn-sm" 
                                style="flex: 1; display: flex; justify-content: center; align-items: center; gap: 0.35rem;"
                                onclick="openEditPackageModal({{ json_encode($pkg) }})"
                            >
                                <span>✏️</span> Edit Paket
                            </button>

                            <a 
                                href="{{ $pkg->getWhatsAppUrl($promoSettings->whatsapp_number) }}" 
                                target="_blank" 
                                class="btn btn-secondary btn-sm" 
                                title="Test WhatsApp Order Link" 
                                style="color: #059669;"
                            >
                                <span>💬</span> Test WA
                            </a>

                            <form action="{{ route('admin.pricing.packages.destroy', $pkg->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus paket \'{{ $pkg->name }}\'?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" style="padding: 0.4rem 0.65rem;" title="Hapus Paket">
                                    🗑️
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

<!-- ================= MODAL TAMBAH PAKET BARU ================= -->
<div id="modalAddPackage" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 9999; overflow-y: auto; padding: 1.5rem 1rem;">
    <div style="background: #ffffff; border-radius: 16px; max-width: 650px; margin: 2rem auto; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25); overflow: hidden; border: 1px solid #e2e8f0;">
        <div style="padding: 1.25rem 1.5rem; background: #f8fafc; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <span style="font-size: 1.25rem;">➕</span>
                <strong style="font-size: 1.1rem; color: #1e293b;">Tambah Paket Harga Baru</strong>
            </div>
            <button type="button" onclick="closeAddPackageModal()" style="background:none; border:none; font-size: 1.5rem; color: #64748b; cursor: pointer; line-height: 1;">&times;</button>
        </div>

        <form action="{{ route('admin.pricing.packages.store') }}" method="POST" style="padding: 1.5rem;">
            @csrf
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                <div class="form-group">
                    <label class="form-label">Nama Paket <span style="color:red;">*</span></label>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Diamond Exclusive" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Kode Unik / Slug</label>
                    <input type="text" name="code" class="form-control" placeholder="diamond (opsional)">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                <div class="form-group">
                    <label class="form-label">Badge Kategori</label>
                    <input type="text" name="category_badge" class="form-control" placeholder="Contoh: Paket Sultan / Best Seller">
                </div>
                <div class="form-group">
                    <label class="form-label">Urutan Tampil (Order)</label>
                    <input type="number" name="order_position" class="form-control" value="{{ ($packages->max('order_position') ?? 0) + 1 }}" min="1">
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 1rem;">
                <label class="form-label">Deskripsi Singkat Paket</label>
                <input type="text" name="description" class="form-control" placeholder="Ringkasan paket untuk siapa...">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                <div class="form-group">
                    <label class="form-label">Harga Coret (Rp) <span style="color:red;">*</span></label>
                    <input type="number" name="original_price" class="form-control" placeholder="299000" required min="0" step="1000">
                </div>
                <div class="form-group">
                    <label class="form-label">Harga Promo (Rp) <span style="color:red;">*</span></label>
                    <input type="number" name="promo_price" class="form-control" placeholder="149000" required min="0" step="1000">
                </div>
                <div class="form-group">
                    <label class="form-label">Masa Aktif (Bulan) <span style="color:red;">*</span></label>
                    <input type="number" name="active_period_months" class="form-control" value="3" min="1" max="36" required>
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 1rem;">
                <label class="form-label">
                    Daftar Fitur Paket (Satu Fitur per Baris)
                </label>
                <textarea 
                    name="features_text" 
                    class="form-control" 
                    rows="5" 
                    placeholder="Masa Aktif 3 Bulan&#10;Bebas Pilih 17 Tema Sultan&#10;Musik YouTube & MP3&#10;Amplop Digital Multi-Rekening&#10;x Musik Latar (diawali 'x ' untuk coret/tidak termasuk)"
                ></textarea>
                <small style="color: #64748b; font-size: 0.75rem;">
                    💡 <em>Awali baris dengan <strong>x </strong> atau <strong>- </strong> jika fitur tersebut dicoret (tidak termasuk).</em>
                </small>
            </div>

            <div class="form-group" style="margin-bottom: 1.25rem;">
                <label class="form-label">Template Pesan WhatsApp Saat Tombol Pesan Diklik</label>
                <input type="text" name="whatsapp_message_template" class="form-control" placeholder="Halo Admin, saya tertarik untuk pesan *Paket {nama}*. Mohon info langkah selanjutnya ya!">
            </div>

            <div style="display: flex; gap: 1.5rem; margin-bottom: 1.5rem; padding: 0.75rem; background: #f8fafc; border-radius: 8px; border: 1px solid #e2e8f0;">
                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; font-size: 0.85rem; font-weight: 600; color: #1e293b;">
                    <input type="checkbox" name="is_popular" value="1">
                    <span>⭐ Tandai Sebagai Paling Populer (Best Seller)</span>
                </label>
                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; font-size: 0.85rem; font-weight: 600; color: #1e293b;">
                    <input type="checkbox" name="is_active" value="1" checked>
                    <span>✓ Tampilkan di Halaman Promosi (Aktif)</span>
                </label>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 0.75rem;">
                <button type="button" class="btn btn-secondary" onclick="closeAddPackageModal()">Batal</button>
                <button type="submit" class="btn btn-primary">➕ Simpan Paket Baru</button>
            </div>
        </form>
    </div>
</div>

<!-- ================= MODAL EDIT PAKET ================= -->
<div id="modalEditPackage" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 9999; overflow-y: auto; padding: 1.5rem 1rem;">
    <div style="background: #ffffff; border-radius: 16px; max-width: 650px; margin: 2rem auto; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25); overflow: hidden; border: 1px solid #e2e8f0;">
        <div style="padding: 1.25rem 1.5rem; background: #f8fafc; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <span style="font-size: 1.25rem;">✏️</span>
                <strong style="font-size: 1.1rem; color: #1e293b;">Edit Paket: <span id="editPackageTitle" style="color: #4f46e5;"></span></strong>
            </div>
            <button type="button" onclick="closeEditPackageModal()" style="background:none; border:none; font-size: 1.5rem; color: #64748b; cursor: pointer; line-height: 1;">&times;</button>
        </div>

        <form id="formEditPackage" method="POST" style="padding: 1.5rem;">
            @csrf
            @method('PUT')
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                <div class="form-group">
                    <label class="form-label">Nama Paket <span style="color:red;">*</span></label>
                    <input type="text" name="name" id="edit_name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Badge Kategori</label>
                    <input type="text" name="category_badge" id="edit_category_badge" class="form-control" placeholder="Contoh: Paket Sultan / Best Seller">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                <div class="form-group">
                    <label class="form-label">Urutan Tampil (Order)</label>
                    <input type="number" name="order_position" id="edit_order_position" class="form-control" min="1">
                </div>
                <div class="form-group">
                    <label class="form-label">Masa Aktif (Bulan) <span style="color:red;">*</span></label>
                    <input type="number" name="active_period_months" id="edit_active_period_months" class="form-control" min="1" max="36" required>
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 1rem;">
                <label class="form-label">Deskripsi Singkat Paket</label>
                <input type="text" name="description" id="edit_description" class="form-control">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                <div class="form-group">
                    <label class="form-label">Harga Coret (Rp) <span style="color:red;">*</span></label>
                    <input type="number" name="original_price" id="edit_original_price" class="form-control" required min="0" step="1000">
                </div>
                <div class="form-group">
                    <label class="form-label">Harga Promo (Rp) <span style="color:red;">*</span></label>
                    <input type="number" name="promo_price" id="edit_promo_price" class="form-control" required min="0" step="1000">
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 1rem;">
                <label class="form-label">
                    Daftar Fitur Paket (Satu Fitur per Baris)
                </label>
                <textarea 
                    name="features_text" 
                    id="edit_features_text" 
                    class="form-control" 
                    rows="5"
                ></textarea>
                <small style="color: #64748b; font-size: 0.75rem;">
                    💡 <em>Awali baris dengan <strong>x </strong> atau <strong>- </strong> jika fitur tersebut dicoret (tidak termasuk).</em>
                </small>
            </div>

            <div class="form-group" style="margin-bottom: 1.25rem;">
                <label class="form-label">Template Pesan WhatsApp Saat Tombol Pesan Diklik</label>
                <input type="text" name="whatsapp_message_template" id="edit_whatsapp_message_template" class="form-control">
            </div>

            <div style="display: flex; gap: 1.5rem; margin-bottom: 1.5rem; padding: 0.75rem; background: #f8fafc; border-radius: 8px; border: 1px solid #e2e8f0;">
                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; font-size: 0.85rem; font-weight: 600; color: #1e293b;">
                    <input type="checkbox" name="is_popular" id="edit_is_popular" value="1">
                    <span>⭐ Tandai Sebagai Paling Populer (Best Seller)</span>
                </label>
                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; font-size: 0.85rem; font-weight: 600; color: #1e293b;">
                    <input type="checkbox" name="is_active" id="edit_is_active" value="1">
                    <span>✓ Tampilkan di Halaman Promosi (Aktif)</span>
                </label>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 0.75rem;">
                <button type="button" class="btn btn-secondary" onclick="closeEditPackageModal()">Batal</button>
                <button type="submit" class="btn btn-primary">💾 Simpan Perubahan Paket</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openAddPackageModal() {
        document.getElementById('modalAddPackage').style.display = 'block';
    }

    function closeAddPackageModal() {
        document.getElementById('modalAddPackage').style.display = 'none';
    }

    function openEditPackageModal(pkg) {
        document.getElementById('editPackageTitle').innerText = pkg.name;
        document.getElementById('formEditPackage').action = "{{ url('/admin/pricing/packages') }}/" + pkg.id;

        document.getElementById('edit_name').value = pkg.name || '';
        document.getElementById('edit_category_badge').value = pkg.category_badge || '';
        document.getElementById('edit_description').value = pkg.description || '';
        document.getElementById('edit_order_position').value = pkg.order_position || 1;
        document.getElementById('edit_active_period_months').value = pkg.active_period_months || 3;
        document.getElementById('edit_original_price').value = pkg.original_price || 0;
        document.getElementById('edit_promo_price').value = pkg.promo_price || 0;
        document.getElementById('edit_whatsapp_message_template').value = pkg.whatsapp_message_template || '';
        document.getElementById('edit_is_popular').checked = !!pkg.is_popular;
        document.getElementById('edit_is_active').checked = !!pkg.is_active;

        // Convert features array to newline text
        let featuresText = '';
        if (Array.isArray(pkg.features)) {
            featuresText = pkg.features.map(f => {
                if (typeof f === 'string') return f;
                return f.included ? f.text : ('x ' + f.text);
            }).join('\n');
        }
        document.getElementById('edit_features_text').value = featuresText;

        document.getElementById('modalEditPackage').style.display = 'block';
    }

    function closeEditPackageModal() {
        document.getElementById('modalEditPackage').style.display = 'none';
    }

    // Close modal on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeAddPackageModal();
            closeEditPackageModal();
        }
    });
</script>
@endpush
