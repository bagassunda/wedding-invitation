@extends('layouts.admin')

@section('title', 'Daftar Tamu Undangan')
@section('page-title', 'Manajemen Tamu Undangan')

@section('content')
<div class="panel">
    <div class="panel-header" style="flex-wrap: wrap; gap: 1rem; justify-content: space-between;">
        <form method="GET" action="{{ route('admin.guests.index') }}" class="filter-bar" style="flex-wrap: wrap;">
            <!-- Event Selector -->
            <select name="event_id" class="form-control" style="width: 220px; font-weight: 600; border-color: #4f46e5;" onchange="this.form.submit()">
                <option value="all" {{ !$selectedEventId || $selectedEventId === 'all' ? 'selected' : '' }}>🌐 Semua Klien Acara</option>
                @foreach($events as $ev)
                    <option value="{{ $ev->id }}" {{ $selectedEventId == $ev->id ? 'selected' : '' }}>
                        [{{ $ev->client_code ?? ('CL-' . $ev->id) }}] {{ $ev->client_name }}
                    </option>
                @endforeach
            </select>

            <input type="text" name="search" data-table-search="#guestsTable" value="{{ request('search') }}" placeholder="Cari nama / WhatsApp..." class="form-control" style="width: 180px;">
            
            <select name="group" class="form-control" style="width: 140px;" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                @foreach($groups as $group)
                    <option value="{{ $group }}" {{ request('group') == $group ? 'selected' : '' }}>{{ $group }}</option>
                @endforeach
            </select>

            <select name="status" class="form-control" style="width: 150px;" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu</option>
                <option value="attending" {{ request('status') == 'attending' ? 'selected' : '' }}>Hadir</option>
                <option value="declined" {{ request('status') == 'declined' ? 'selected' : '' }}>Tidak Hadir</option>
            </select>

            @if(request()->hasAny(['search', 'group', 'status', 'event_id']))
                <a href="{{ route('admin.guests.index') }}" class="btn btn-secondary btn-sm">Reset</a>
            @endif
        </form>

        <div style="display: flex; gap: 0.5rem; align-items: center;">
            <button type="button" onclick="exportTableToCSV('#guestsTable', 'daftar-tamu-{{ date('Ymd') }}.csv')" class="btn btn-secondary" title="Export tabel ke file CSV / Excel">
                <span>📥</span> Export CSV
            </button>
            <a href="{{ route('admin.guests.create', $selectedEventId && $selectedEventId !== 'all' ? ['event_id' => $selectedEventId] : []) }}" class="btn btn-primary">
                <span>➕</span> Tambah Tamu Baru
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table id="guestsTable" class="table">
            <thead>
                <tr>
                    <th style="width: 40px; text-align: center;">
                        <input type="checkbox" class="select-all-rows" title="Pilih Semua Baris" style="cursor: pointer;">
                    </th>
                    <th class="sortable">Nama Tamu</th>
                    @if(!$selectedEventId || $selectedEventId === 'all')
                        <th class="sortable">Klien / Acara</th>
                    @endif
                    <th class="sortable">Kategori</th>
                    <th class="sortable">WhatsApp</th>
                    <th class="sortable">Pax</th>
                    <th class="sortable">Status RSVP</th>
                    <th>Link Undangan</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($guests as $index => $guest)
                    <tr>
                        <td style="text-align: center;">
                            <input type="checkbox" class="row-checkbox" value="{{ $guest->id }}" data-link="{{ $guest->invitation_url }}" style="cursor: pointer;">
                        </td>
                        <td>
                            <div style="font-weight: 600; color: #1e293b;">{{ $guest->name }}</div>
                            @if($guest->notes)
                                <small style="color: #64748b; font-style: italic;">"{{ $guest->notes }}"</small>
                            @endif
                        </td>
                        @if(!$selectedEventId || $selectedEventId === 'all')
                            <td>
                                <span style="background: #eef2ff; color: #4f46e5; padding: 0.2rem 0.5rem; border-radius: 4px; font-size: 0.75rem; font-weight: 600; display: inline-block;">
                                    {{ $guest->event->client_name ?? ('CL-' . $guest->event_id) }}
                                </span>
                            </td>
                        @endif
                        <td>
                            @if($guest->group === 'VIP')
                                <span class="badge badge-vip">⭐ {{ $guest->group }}</span>
                            @else
                                <span class="badge badge-group">{{ $guest->group }}</span>
                            @endif
                        </td>
                        <td>{{ $guest->phone ?? '-' }}</td>
                        <td><strong>{{ $guest->pax }}</strong> org</td>
                        <td>
                            <form action="{{ route('admin.guests.status', $guest) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()" style="font-size: 0.8rem; font-weight: 600; border-radius: 6px; padding: 0.25rem 0.5rem; border: 1px solid #cbd5e1; cursor: pointer; {{ $guest->status === 'attending' ? 'background: #ecfdf5; color: #065f46;' : ($guest->status === 'declined' ? 'background: #fef2f2; color: #991b1b;' : 'background: #fffbeb; color: #92400e;') }}">
                                    <option value="pending" {{ $guest->status === 'pending' ? 'selected' : '' }}>⏳ Menunggu</option>
                                    <option value="attending" {{ $guest->status === 'attending' ? 'selected' : '' }}>✅ Hadir</option>
                                    <option value="declined" {{ $guest->status === 'declined' ? 'selected' : '' }}>❌ Tidak Hadir</option>
                                </select>
                            </form>
                        </td>
                        <td>
                            <div style="display: flex; gap: 0.35rem;">
                                <button type="button" onclick="copyToClipboard('{{ $guest->invitation_url }}')" class="btn btn-secondary btn-sm" title="Salin Link URL">
                                    📋 Link
                                </button>
                                <button type="button" onclick="shareToWhatsApp('{{ $guest->phone }}', `{{ $guest->whatsapp_share_text }}`)" class="btn btn-success btn-sm" title="Kirim via WhatsApp">
                                    💬 WA
                                </button>
                            </div>
                        </td>
                        <td style="text-align: right;">
                            <div style="display: flex; gap: 0.35rem; justify-content: flex-end;">
                                <a href="{{ route('admin.guests.edit', $guest) }}" class="btn btn-secondary btn-sm" title="Edit">
                                    ✏️
                                </a>
                                <form action="{{ route('admin.guests.destroy', $guest) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data tamu ini?')" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                        🗑️
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ (!$selectedEventId || $selectedEventId === 'all') ? 9 : 8 }}" style="text-align: center; padding: 3rem; color: #94a3b8;">
                            <p style="font-size: 1.1rem; margin-bottom: 0.5rem;">Tidak ada data tamu yang ditemukan.</p>
                            <a href="{{ route('admin.guests.create', $selectedEventId && $selectedEventId !== 'all' ? ['event_id' => $selectedEventId] : []) }}" class="btn btn-primary btn-sm">Tambah Tamu Pertama</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($guests->hasPages())
        <div style="padding: 1.25rem 1.5rem; border-top: 1px solid #e2e8f0;">
            {{ $guests->links() }}
        </div>
    @endif
</div>
@endsection

