<fieldset style="border:1px solid #cbd5e1; border-radius:8px; margin:0 0 1rem; padding:1rem">
    <legend class="form-label">Koleksi tema dalam paket</legend>
    <input type="hidden" name="configure_tiers" value="1">
    <div style="display:flex; flex-wrap:wrap; gap:1rem">
        @foreach($tiers as $key => $tier)
            <label>
                <input type="radio" name="theme_tiers[]" value="{{ $key }}" data-count="{{ $tierCounts[$key] ?? 0 }}">
                {{ $tier['label'] }} ({{ $tierCounts[$key] ?? 0 }})
            </label>
        @endforeach
    </div>
    <output style="display:block; margin-top:0.5rem; font-size:0.85rem">Tanpa koleksi khusus</output>
    <small>Satu koleksi hanya bisa memakai satu paket aktif. Semua desain di dalamnya mengikuti harga promo paket ini. Masa aktif diatur per undangan.</small>
</fieldset>
