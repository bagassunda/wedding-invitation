@extends('layouts.admin')

@section('title', 'Edit Tamu Undangan')
@section('page-title', 'Edit Data Tamu: ' . $guest->name)

@section('content')
<div class="panel" style="max-width: 750px;">
    <div class="panel-header">
        <h3 class="panel-title">Edit Tamu Undangan</h3>
        <a href="{{ route('admin.guests.index') }}" class="btn btn-secondary btn-sm">&larr; Kembali</a>
    </div>
    
    <div class="panel-body">
        <form action="{{ route('admin.guests.update', $guest) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label" for="event_id">Klien / Acara Pernikahan <span style="color:red;">*</span></label>
                <select name="event_id" id="event_id" class="form-control" required style="font-weight: 600; border-color: #4f46e5;">
                    @foreach($events as $ev)
                        <option value="{{ $ev->id }}" {{ old('event_id', $guest->event_id) == $ev->id ? 'selected' : '' }}>
                            [{{ $ev->client_code ?? ('CL-' . $ev->id) }}] {{ $ev->client_name }} ({{ $ev->groom_nickname }} & {{ $ev->bride_nickname }})
                        </option>
                    @endforeach
                </select>
                @error('event_id') <span class="form-text" style="color:red;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="name">Nama Tamu Undangan <span style="color:red;">*</span></label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $guest->name) }}" required>
                @error('name') <span class="form-text" style="color:red;">{{ $message }}</span> @enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="group">Kategori Tamu <span style="color:red;">*</span></label>
                    <select name="group" id="group" class="form-control" required>
                        @foreach($groups as $group)
                            <option value="{{ $group }}" {{ old('group', $guest->group) == $group ? 'selected' : '' }}>{{ $group }}</option>
                        @endforeach
                    </select>
                    @error('group') <span class="form-text" style="color:red;">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="pax">Jumlah Kuota / Pax <span style="color:red;">*</span></label>
                    <input type="number" name="pax" id="pax" class="form-control" value="{{ old('pax', $guest->pax) }}" min="1" max="10" required>
                    @error('pax') <span class="form-text" style="color:red;">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="phone">No. WhatsApp</label>
                    <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone', $guest->phone) }}" placeholder="Contoh: 081234567890">
                    @error('phone') <span class="form-text" style="color:red;">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="status">Status RSVP <span style="color:red;">*</span></label>
                    <select name="status" id="status" class="form-control" required>
                        <option value="pending" {{ old('status', $guest->status) == 'pending' ? 'selected' : '' }}>⏳ Menunggu Konfirmasi</option>
                        <option value="attending" {{ old('status', $guest->status) == 'attending' ? 'selected' : '' }}>✅ Hadir</option>
                        <option value="declined" {{ old('status', $guest->status) == 'declined' ? 'selected' : '' }}>❌ Tidak Hadir</option>
                    </select>
                    @error('status') <span class="form-text" style="color:red;">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="notes">Catatan</label>
                <textarea name="notes" id="notes" class="form-control" rows="3">{{ old('notes', $guest->notes) }}</textarea>
                @error('notes') <span class="form-text" style="color:red;">{{ $message }}</span> @enderror
            </div>

            <div style="display: flex; gap: 0.75rem; margin-top: 1.5rem;">
                <button type="submit" class="btn btn-primary">💾 Perbarui Data Tamu</button>
                <a href="{{ route('admin.guests.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
