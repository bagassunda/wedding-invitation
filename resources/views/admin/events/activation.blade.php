@php
    $bill = $client->billing($client->order_total ?? \App\Models\EventSetting::priceForTheme($client->theme));
    $mode = $client->activation_override === null
        ? ($client->order_total === null && ($client->is_active || $bill['paid'] > 0) ? 'keep' : 'auto')
        : ($client->activation_override ? 'auto' : '0');
@endphp
<select name="is_active" class="form-control">
    @if($mode === 'keep')
        <option value="keep" @selected(old('is_active', $mode) === 'keep')>Pertahankan status lama ({{ $client->is_active ? 'aktif' : 'nonaktif' }})</option>
    @endif
    <option value="auto" @selected(old('is_active', $mode) === 'auto')>Aktif setelah pelunasan</option>
    <option value="0" @selected(old('is_active', $mode) === '0')>Nonaktif manual</option>
</select>
<small style="display:block;margin-top:.5rem;color:#475569">
    {{ $client->is_active && !$client->isExpired() ? 'Aktif' : 'Nonaktif' }}
    @if(!$bill['paid'] && $client->payments()->onlyTrashed()->exists())
        · Pelunasan dibatalkan
    @endif
    @if($mode === 'keep' && !$client->is_active && $bill['remaining'] === 0)
        <br>Pilih “Aktif setelah pelunasan” lalu simpan untuk membuka tautan tanpa transaksi baru.
    @endif
</small>
