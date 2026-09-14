@extends('layouts.admin')

@section('title', 'Tambah Tamu Undangan')
@section('page-title', 'Tambah Tamu Baru')

@section('content')
<div class="panel" style="max-width: 750px;">
    <div class="panel-header">
        <h3 class="panel-title">Formulir Tamu Undangan</h3>
        <a href="{{ route('admin.guests.index') }}" class="btn btn-secondary btn-sm">&larr; Kembali</a>
    </div>
    
    <div class="panel-body">
        <form action="{{ route('admin.guests.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label class="form-label" for="event_id">Pilih Klien / Acara Pernikahan <span style="color:red;">*</span></label>
                <select name="event_id" id="event_id" class="form-control" required style="font-weight: 600; border-color: #4f46e5;">
                    @foreach($events as $ev)
                        <option value="{{ $ev->id }}" {{ old('event_id', $selectedEventId) == $ev->id ? 'selected' : '' }}>
                            [{{ $ev->client_code ?? ('CL-' . $ev->id) }}] {{ $ev->client_name }} ({{ $ev->groom_nickname }} & {{ $ev->bride_nickname }})
                        </option>
                    @endforeach
                </select>
                @error('event_id') <span class="form-text" style="color:red;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="name">Nama Tamu Undangan <span style="color:red;">*</span></label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" placeholder="Contoh: Bpk. Bambang & Pasangan" required autofocus>
                @error('name') <span class="form-text" style="color:red;">{{ $message }}</span> @enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="group">Kategori Tamu <span style="color:red;">*</span></label>
                    <select name="group" id="group" class="form-control" required>
                        @foreach($groups as $group)
                            <option value="{{ $group }}" {{ old('group', 'Umum') == $group ? 'selected' : '' }}>{{ $group }}</option>
                        @endforeach
                    </select>
                    @error('group') <span class="form-text" style="color:red;">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="pax">Jumlah Kuota / Pax <span style="color:red;">*</span></label>
                    <input type="number" name="pax" id="pax" class="form-control" value="{{ old('pax', 1) }}" min="1" max="10" required>
                    @error('pax') <span class="form-text" style="color:red;">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="phone">No. WhatsApp (Opsional)</label>
                    <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone') }}" placeholder="Contoh: 081234567890">
                    <span class="form-text">Digunakan untuk kemudahan kirim undangan langsung via WhatsApp.</span>
                    @error('phone') <span class="form-text" style="color:red;">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="status">Status Awal RSVP <span style="color:red;">*</span></label>
                    <select name="status" id="status" class="form-control" required>
                        <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>⏳ Menunggu Konfirmasi</option>
                        <option value="attending" {{ old('status') == 'attending' ? 'selected' : '' }}>✅ Hadir</option>
                        <option value="declined" {{ old('status') == 'declined' ? 'selected' : '' }}>❌ Tidak Hadir</option>
                    </select>
                    @error('status') <span class="form-text" style="color:red;">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="notes">Catatan Tambahan (Opsional)</label>
                <textarea name="notes" id="notes" class="form-control" rows="3" placeholder="Contoh: Teman SMA, Keluarga Pihak Pria, dll.">{{ old('notes') }}</textarea>
                @error('notes') <span class="form-text" style="color:red;">{{ $message }}</span> @enderror
            </div>

            <div style="display: flex; gap: 0.75rem; margin-top: 1.5rem;">
                <button type="submit" class="btn btn-primary">💾 Simpan Tamu Undangan</button>
                <a href="{{ route('admin.guests.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
