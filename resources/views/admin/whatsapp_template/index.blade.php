@extends('layouts.admin')

@section('title', 'Template Pesan WhatsApp Pemesanan')
@section('page-title', 'Template Pesan WhatsApp Pemesanan')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h2 style="font-size: 1.25rem; font-weight: 700; color: #1e293b; margin: 0 0 0.25rem 0;">
            📋 Template Formulir Pemesanan WhatsApp (Khusus Admin)
        </h2>
        <p style="color: #64748b; font-size: 0.85rem; margin: 0;">
            Format formulir isian data calon pengantin yang siap dikirimkan ke calon klien via WhatsApp saat order atau di-copy untuk input data acara di Admin Panel.
        </p>
    </div>
    <div style="display: flex; gap: 0.75rem; align-items: center;">
        <button type="button" class="btn btn-primary" onclick="copyTemplateToClipboard()" style="display: inline-flex; align-items: center; gap: 0.5rem; background: #059669; border-color: #059669;">
            <span id="copyIcon">📋</span>
            <span id="copyText">Salin Template Mentah</span>
        </button>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1.2fr 1fr; gap: 1.5rem; align-items: start;">
    <!-- LEFT PANEL: EDITOR -->
    <div class="panel">
        <div class="panel-header" style="display: flex; justify-content: space-between; align-items: center;">
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <span>✏️</span>
                <h3 class="panel-title" style="margin: 0; font-size: 1rem; font-weight: 700;">Edit & Kustomisasi Template Pesan</h3>
            </div>
            <form action="{{ route('admin.whatsapp-template.reset') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mengembalikan template ke format standar sistem?')" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-secondary btn-sm" style="font-size: 0.75rem; color: #b45309;">
                    🔄 Reset ke Standar
                </button>
            </form>
        </div>
        <div class="panel-body">
            <form action="{{ route('admin.whatsapp-template.update') }}" method="POST">
                @csrf
                <div class="form-group" style="margin-bottom: 1rem;">
                    <label class="form-label" style="font-weight: 600; color: #334155; margin-bottom: 0.5rem; display: flex; justify-content: space-between;">
                        <span>Isi Format Pesan Formulir Data Undangan:</span>
                        <span style="font-size: 0.75rem; color: #64748b; font-weight: normal;">Sesuai dengan Form Event Builder Admin</span>
                    </label>
                    <textarea 
                        id="templateTextarea" 
                        name="whatsapp_order_template" 
                        rows="22" 
                        class="form-control font-mono" 
                        style="font-size: 0.82rem; line-height: 1.5; background: #fafafa; border: 1px solid #cbd5e1; border-radius: 8px; resize: vertical;"
                        maxlength="5000"
                        oninput="updatePreview()"
                    >{{ old('whatsapp_order_template', $template) }}</textarea>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                    <span style="font-size: 0.75rem; color: #64748b;">
                        Gunakan <code>{nama}</code>, <code>{harga}</code> dan <code>{tema}</code> untuk mengisi detail sesuai paket yang dipilih.
                    </span>
                    <button type="submit" class="btn btn-primary" style="padding: 0.6rem 1.5rem; font-weight: 600;">
                        💾 Simpan Perubahan Template
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- RIGHT PANEL: LIVE WHATSAPP CHAT PREVIEW -->
    <div class="panel" style="border: 1px solid #cbd5e1; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05);">
        <div class="panel-header" style="background: #075e54; color: white; border-radius: 8px 8px 0 0; padding: 0.85rem 1.25rem; display: flex; align-items: center; gap: 0.75rem;">
            <div style="width: 36px; height: 36px; border-radius: 50%; background: #25d366; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                📱
            </div>
            <div>
                <strong style="color: white; font-size: 0.95rem; display: block;">Pratinjau Pesan WhatsApp</strong>
                <small style="color: #a7f3d0; font-size: 0.75rem;">Tampilan yang akan dilihat calon klien</small>
            </div>
        </div>
        <div style="padding: 1rem;">
            <label for="previewPackage">Desain untuk pratinjau</label>
            <select id="previewPackage" class="form-control" onchange="updatePreview()" @disabled($packages->isEmpty())>
                @forelse ($packages as $package)
                    <optgroup label="{{ $package->name }} · {{ $package->formatted_promo_price }}">
                        @foreach($package->themeNames() as $themeName)
                            <option data-values="{{ json_encode(array_replace($package->templateValues(), ['{tema}' => $themeName])) }}">{{ $package->name }} · {{ $themeName }}</option>
                        @endforeach
                    </optgroup>
                @empty
                    <option>Belum ada paket aktif</option>
                @endforelse
            </select>
        </div>
        <div class="panel-body" style="background: #efeae2; min-height: 480px; padding: 1.25rem; position: relative;">
            <!-- Chat Bubble -->
            <div style="background: #ffffff; border-radius: 12px 12px 12px 2px; padding: 1rem 1.15rem; box-shadow: 0 1px 3px rgba(0,0,0,0.12); position: relative; max-width: 100%;">
                <div id="bubbleContent" style="white-space: pre-wrap; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; font-size: 0.82rem; line-height: 1.55; color: #111827; word-break: break-word;">{{ $template }}</div>
                <div style="text-align: right; font-size: 0.65rem; color: #8696a0; margin-top: 0.5rem;">
                    {{ date('H:i') }} ✓✓
                </div>
            </div>

            <!-- Quick Action Bar -->
            <div style="margin-top: 1.25rem; text-align: center;">
                <button type="button" class="btn" onclick="copyTemplateToClipboard(true)" @disabled($packages->isEmpty()) style="background: #25d366; color: white; font-weight: 600; width: 100%; box-shadow: 0 4px 6px -1px rgba(37, 211, 102, 0.3); border: none; padding: 0.65rem 1rem;">
                    <span id="previewCopyIcon">📋</span> <span id="previewCopyText">Salin Pesan Sesuai Paket</span>
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function updatePreview() {
        const option = document.getElementById('previewPackage').selectedOptions[0];
        const values = JSON.parse(option?.dataset.values || '{}');
        let template = document.getElementById('templateTextarea').value;
        for (const [token, label] of Object.entries({'{tema}':'Tema', '{nama}':'Paket', '{harga}':'Harga'})) {
            if (values[token] && !template.includes(token)) template += '\n' + label + ': ' + token;
        }
        document.getElementById('bubbleContent').textContent = template.replace(/\{(?:nama|harga|bulan|tema)\}/g, key => values[key] ?? key);
    }
    updatePreview();

    function copyTemplateToClipboard(preview = false) {
        const text = preview ? document.getElementById('bubbleContent').textContent : document.getElementById('templateTextarea').value;
        navigator.clipboard.writeText(text).then(() => {
            const copyIcon = document.getElementById(preview ? 'previewCopyIcon' : 'copyIcon');
            const copyText = document.getElementById(preview ? 'previewCopyText' : 'copyText');
            
            const originalIcon = copyIcon.textContent;
            const originalText = copyText.textContent;
            
            copyIcon.textContent = '✅';
            copyText.textContent = 'Berhasil Disalin!';
            
            setTimeout(() => {
                copyIcon.textContent = originalIcon;
                copyText.textContent = originalText;
            }, 2500);
        }).catch(err => {
            alert('Gagal menyalin teks. Silakan salin manual dari kotak teks.');
        });
    }
</script>
@endpush
